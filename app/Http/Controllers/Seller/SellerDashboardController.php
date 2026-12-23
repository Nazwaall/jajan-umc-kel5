<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\CancellationRequest;
use App\Models\OrderStatusHistory;
use App\Models\Refund;
use App\Models\PaymentDistribution;
use App\Models\Notification;

use Dompdf\Dompdf;
use Dompdf\Options;
use Shuchkin\SimpleXLSXGen;

class SellerDashboardController extends Controller
{
    private function getSellerUmkm()
    {
        $user = Auth::user();
        return Umkm::where('seller_id', $user->id)->firstOrFail();
    }

    public function dashboard()
    {
        $umkm = $this->getSellerUmkm();

        $counts = [
            'waiting_confirmation' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Menunggu Konfirmasi')->count(),
            'confirmed' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Dikonfirmasi')->count(),
            'processing' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Sedang Diproses')->count(),
            'ready' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Siap Diambil')->count(),
            'waiting_buyer' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Menunggu Konfirmasi Pembeli')->count(),
            'completed' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Selesai')->count(),
            'cancellation_requests' => Order::where('umkm_id', $umkm->id)->where('order_status', 'Menunggu Persetujuan Pembatalan')->count(),
        ];

        // Total sales (product subtotal for completed orders)
        $totalEarnings = Order::where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->sum('subtotal');

        $totalOrdersCount = Order::where('umkm_id', $umkm->id)->count();

        $recentOrders = Order::with(['buyer', 'items'])
            ->where('umkm_id', $umkm->id)
            ->latest()
            ->take(6)
            ->get();

        return view('seller.dashboard', compact('umkm', 'counts', 'totalEarnings', 'totalOrdersCount', 'recentOrders'));
    }

    public function orders(Request $request)
    {
        $umkm = $this->getSellerUmkm();
        $status = $request->query('status');

        $query = Order::with(['buyer', 'items'])
            ->where('umkm_id', $umkm->id)
            ->latest();

        if ($status) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('seller.orders.index', compact('umkm', 'orders', 'status'));
    }

    public function showOrder($id)
    {
        $umkm = $this->getSellerUmkm();
        $order = Order::with([
            'buyer',
            'items.product',
            'payment.distributions',
            'statusHistories.changer',
            'latestCancellationRequest',
            'refund'
        ])->where('umkm_id', $umkm->id)->findOrFail($id);

        return view('seller.orders.show', compact('umkm', 'order'));
    }

    public function confirmOrder($id)
    {
        $umkm = $this->getSellerUmkm();
        $order = Order::where('umkm_id', $umkm->id)->findOrFail($id);

        if ($order->order_status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Status pesanan tidak valid untuk dikonfirmasi.');
        }

        DB::transaction(function () use ($order) {
            $order->order_status = 'Dikonfirmasi';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Menunggu Konfirmasi',
                'new_status' => 'Dikonfirmasi',
                'changed_by' => Auth::id(),
                'note' => 'Pesanan diterima oleh pihak penjual',
            ]);

            Notification::send(
                $order->buyer_id,
                'Pesanan Diterima Penjual',
                "Pesanan {$order->order_code} telah dikonfirmasi dan akan segera disiapkan.",
                'order',
                $order->id
            );
        });

        return back()->with('success', 'Pesanan berhasil dikonfirmasi!');
    }

    public function rejectOrder(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $umkm = $this->getSellerUmkm();
        $order = Order::with(['items.product', 'payment'])->where('umkm_id', $umkm->id)->findOrFail($id);

        if ($order->order_status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Hanya pesanan yang menunggu konfirmasi yang dapat ditolak.');
        }

        DB::transaction(function () use ($order, $request) {
            $order->order_status = 'Ditolak';
            $order->rejection_reason = $request->rejection_reason;
            $order->save();

            // Restore stocks
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            // Create refund request if paid
            if ($order->payment && $order->payment_status === 'Berhasil') {
                $order->payment_status = 'Refund Diproses';
                $order->save();

                Refund::create([
                    'payment_id' => $order->payment->id,
                    'order_id' => $order->id,
                    'gateway_refund_id' => 'RF-' . time() . '-' . rand(100, 999),
                    'refund_amount' => $order->total_amount,
                    'refund_reason' => 'Pesanan ditolak oleh penjual: ' . $request->rejection_reason,
                    'refund_status' => 'Refund Berhasil',
                    'requested_at' => now(),
                    'processed_at' => now(),
                    'completed_at' => now(),
                ]);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Menunggu Konfirmasi',
                'new_status' => 'Ditolak',
                'changed_by' => Auth::id(),
                'note' => 'Pesanan ditolak oleh penjual. Alasan: ' . $request->rejection_reason,
            ]);

            Notification::send(
                $order->buyer_id,
                'Pesanan Ditolak',
                "Pesanan {$order->order_code} tidak dapat diterima: {$request->rejection_reason}. Dana akan dikembalikan melalui prosedur refund.",
                'order',
                $order->id
            );
        });

        return back()->with('info', 'Pesanan telah ditolak dan pengembalian dana telah diproses.');
    }

    public function processOrder($id)
    {
        $umkm = $this->getSellerUmkm();
        $order = Order::where('umkm_id', $umkm->id)->findOrFail($id);

        if ($order->order_status !== 'Dikonfirmasi') {
            return back()->with('error', 'Status pesanan belum valid untuk diproses.');
        }

        DB::transaction(function () use ($order) {
            $order->order_status = 'Sedang Diproses';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Dikonfirmasi',
                'new_status' => 'Sedang Diproses',
                'changed_by' => Auth::id(),
                'note' => 'Penjual sedang menyiapkan produk yang dipesan',
            ]);

            Notification::send(
                $order->buyer_id,
                'Pesanan Sedang Diproses',
                "Pesanan {$order->order_code} sedang disiapkan oleh toko {$order->umkm->business_name}.",
                'order',
                $order->id
            );
        });

        return back()->with('success', 'Status diubah: Pesanan sedang diproses.');
    }

    public function readyOrder($id)
    {
        $umkm = $this->getSellerUmkm();
        $order = Order::where('umkm_id', $umkm->id)->findOrFail($id);

        if (!in_array($order->order_status, ['Dikonfirmasi', 'Sedang Diproses'])) {
            return back()->with('error', 'Status pesanan tidak valid.');
        }

        DB::transaction(function () use ($order) {
            $previous = $order->order_status;
            $order->order_status = 'Siap Diambil';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => $previous,
                'new_status' => 'Siap Diambil',
                'changed_by' => Auth::id(),
                'note' => 'Produk selesai disiapkan dan siap diambil di lokasi UMKM',
            ]);

            Notification::send(
                $order->buyer_id,
                'Pesanan Siap Diambil!',
                "Pesanan {$order->order_code} telah siap diambil di lokasi toko ({$order->umkm->address}).",
                'order',
                $order->id
            );
        });

        return back()->with('success', 'Status diubah: Pesanan Siap Diambil oleh Pembeli.');
    }

    // FR-053: Seller marks finished, status changes to "Menunggu Konfirmasi Pembeli"
    public function finishOrder($id)
    {
        $umkm = $this->getSellerUmkm();
        $order = Order::where('umkm_id', $umkm->id)->findOrFail($id);

        if ($order->order_status !== 'Siap Diambil') {
            return back()->with('error', 'Pesanan harus dalam status Siap Diambil sebelum ditandai selesai.');
        }

        DB::transaction(function () use ($order) {
            $order->order_status = 'Menunggu Konfirmasi Pembeli';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Siap Diambil',
                'new_status' => 'Menunggu Konfirmasi Pembeli',
                'changed_by' => Auth::id(),
                'note' => 'Penjual telah menyerahkan pesanan kepada pembeli dan menandai selesai. Menunggu konfirmasi pembeli.',
            ]);

            Notification::send(
                $order->buyer_id,
                'Konfirmasi Penerimaan Pesanan',
                "Penjual telah menyerahkan pesanan {$order->order_code}. Mohon berikan konfirmasi bahwa produk telah Anda terima.",
                'order',
                $order->id
            );
        });

        return back()->with('success', 'Pesanan ditandai selesai diserahkan. Sistem menunggu konfirmasi penerimaan dari pembeli.');
    }

    public function handleCancellation(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'seller_response' => 'nullable|string|max:500',
        ]);

        $umkm = $this->getSellerUmkm();
        $order = Order::with(['items.product', 'payment', 'latestCancellationRequest'])->where('umkm_id', $umkm->id)->findOrFail($id);

        if ($order->order_status !== 'Menunggu Persetujuan Pembatalan') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu persetujuan pembatalan.');
        }

        $cancellation = $order->latestCancellationRequest;

        DB::transaction(function () use ($order, $cancellation, $request) {
            if ($request->action === 'approve') {
                $order->order_status = 'Dibatalkan';
                $order->cancellation_status = 'approved';
                $order->save();

                if ($cancellation) {
                    $cancellation->cancellation_status = 'approved';
                    $cancellation->seller_response = $request->seller_response ?? 'Pembatalan disetujui penjual.';
                    $cancellation->reviewed_at = now();
                    $cancellation->save();
                }

                // Restore stock
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }

                // Refund trigger (FR-040, FR-061)
                if ($order->payment && $order->payment_status === 'Berhasil') {
                    $order->payment_status = 'Refund Diproses';
                    $order->save();

                    Refund::create([
                        'payment_id' => $order->payment->id,
                        'order_id' => $order->id,
                        'gateway_refund_id' => 'RF-' . time() . '-' . rand(100, 999),
                        'refund_amount' => $order->total_amount,
                        'refund_reason' => 'Pembatalan pesanan disetujui penjual: ' . ($order->cancellation_reason ?? 'Permintaan pembeli'),
                        'refund_status' => 'Refund Berhasil',
                        'requested_at' => now(),
                        'processed_at' => now(),
                        'completed_at' => now(),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'previous_status' => 'Menunggu Persetujuan Pembatalan',
                    'new_status' => 'Dibatalkan',
                    'changed_by' => Auth::id(),
                    'note' => 'Penjual menyetujui pengajuan pembatalan. Respon: ' . ($request->seller_response ?? '-'),
                ]);

                Notification::send(
                    $order->buyer_id,
                    'Pembatalan Disetujui',
                    "Pengajuan pembatalan untuk pesanan {$order->order_code} telah disetujui oleh penjual. Pengembalian dana diproses.",
                    'cancellation',
                    $order->id
                );
            } else {
                // Reject cancellation -> restore to previous step (Sedang Diproses or Dikonfirmasi)
                $order->order_status = 'Sedang Diproses';
                $order->cancellation_status = 'rejected';
                $order->save();

                if ($cancellation) {
                    $cancellation->cancellation_status = 'rejected';
                    $cancellation->seller_response = $request->seller_response ?? 'Penjual menolak pembatalan karena pesanan sudah disiapkan.';
                    $cancellation->reviewed_at = now();
                    $cancellation->save();
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'previous_status' => 'Menunggu Persetujuan Pembatalan',
                    'new_status' => 'Sedang Diproses',
                    'changed_by' => Auth::id(),
                    'note' => 'Penjual menolak pembatalan. Alasan penolakan: ' . ($request->seller_response ?? 'Produk sudah dibuat'),
                ]);

                Notification::send(
                    $order->buyer_id,
                    'Pembatalan Ditolak',
                    "Pengajuan pembatalan untuk pesanan {$order->order_code} ditolak oleh penjual: " . ($request->seller_response ?? 'Pesanan sedang disiapkan') . ". Pesanan akan tetap diproses.",
                    'cancellation',
                    $order->id
                );
            }
        });

        return back()->with('success', 'Keputusan pengajuan pembatalan berhasil disimpan.');
    }

    public function products()
    {
        $umkm = $this->getSellerUmkm();
        $products = Product::where('umkm_id', $umkm->id)->latest()->paginate(12);

        return view('seller.products.index', compact('umkm', 'products'));
    }

    public function createProduct()
    {
        $umkm = $this->getSellerUmkm();
        return view('seller.products.create', compact('umkm'));
    }

    public function storeProduct(Request $request)
    {
        $umkm = $this->getSellerUmkm();

        $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'product_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'availability_status' => 'required|in:available,unavailable',
        ]);

        $photoPath = null;
        if ($request->hasFile('product_photo')) {
            $photoPath = $request->file('product_photo')->store('products', 'public');
        }

        Product::create([
            'umkm_id' => $umkm->id,
            'product_name' => $request->product_name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'product_photo' => $photoPath,
            'availability_status' => $request->availability_status,
        ]);

        return redirect()->route('seller.products')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function editProduct($id)
    {
        $umkm = $this->getSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);

        return view('seller.products.edit', compact('umkm', 'product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $umkm = $this->getSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'product_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'availability_status' => 'required|in:available,unavailable',
        ]);

        if ($request->hasFile('product_photo')) {
            $product->product_photo = $request->file('product_photo')->store('products', 'public');
        }

        $product->product_name = $request->product_name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category = $request->category;
        $product->availability_status = $request->availability_status;
        $product->save();

        return redirect()->route('seller.products')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function deleteProduct($id)
    {
        $umkm = $this->getSellerUmkm();
        $product = Product::where('umkm_id', $umkm->id)->findOrFail($id);
        $product->delete();

        return back()->with('info', 'Produk berhasil dihapus dari katalog toko Anda.');
    }

    public function profile()
    {
        $umkm = $this->getSellerUmkm();
        return view('seller.profile', compact('umkm'));
    }

    public function updateProfile(Request $request)
    {
        $umkm = $this->getSellerUmkm();

        $request->validate([
            'business_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'operating_hours' => 'required|string|max:100',
            'opening_status' => 'required|in:open,closed',
            'business_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('business_photo')) {
            $umkm->business_photo = $request->file('business_photo')->store('umkm_photos', 'public');
        }

        $umkm->business_name = $request->business_name;
        $umkm->description = $request->description;
        $umkm->category = $request->category;
        $umkm->address = $request->address;
        $umkm->phone = $request->phone;
        $umkm->operating_hours = $request->operating_hours;
        $umkm->opening_status = $request->opening_status;
        $umkm->save();

        return back()->with('success', 'Profil toko berhasil diperbarui!');
    }

    public function salesReport(Request $request)
    {
        $umkm = $this->getSellerUmkm();
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['buyer', 'payment.distributions'])
            ->where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCompletedSales = Order::where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('subtotal');

        $totalCompletedOrders = Order::where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        // Distributions / Settlement info (FR-067)
        $distributions = PaymentDistribution::where('recipient_type', 'umkm')
            ->where('recipient_id', $umkm->id)
            ->with('payment.order')
            ->latest()
            ->take(10)
            ->get();

        return view('seller.reports', compact('umkm', 'orders', 'totalCompletedSales', 'totalCompletedOrders', 'startDate', 'endDate', 'distributions'));
    }

    public function exportSalesPdf(Request $request)
    {
        $umkm = $this->getSellerUmkm();
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['buyer', 'items'])
            ->where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $totalCompletedSales = $orders->sum('subtotal');
        $totalCompletedOrders = $orders->count();

        $html = view('seller.reports-pdf', compact('umkm', 'orders', 'totalCompletedSales', 'totalCompletedOrders', 'startDate', 'endDate'))->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'laporan-penjualan-' . date('Ymd') . '.pdf';
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportSalesExcel(Request $request)
    {
        $umkm = $this->getSellerUmkm();
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['buyer', 'items'])
            ->where('umkm_id', $umkm->id)
            ->where('order_status', 'Selesai')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $rows = [
            ['<b>LAPORAN PENJUALAN UMKM UMC</b>', '', '', '', '', '', ''],
            ['Toko: ' . $umkm->business_name, 'Periode: ' . $startDate . ' s/d ' . $endDate, '', '', '', '', ''],
            [],
            ['<b>No</b>', '<b>Kode Transaksi</b>', '<b>Tanggal Selesai</b>', '<b>Pembeli</b>', '<b>Item Produk</b>', '<b>Total Pembayaran (Rp)</b>', '<b>Hak Bersih UMKM (Rp)</b>'],
        ];

        foreach ($orders as $idx => $ord) {
            $itemsStr = $ord->items->map(function ($it) {
                return $it->quantity . 'x ' . $it->product_name_snapshot;
            })->implode(', ');

            $rows[] = [
                $idx + 1,
                $ord->order_code,
                ($ord->completed_at ?? $ord->created_at)->format('d/m/Y H:i'),
                $ord->buyer ? $ord->buyer->name : 'Pembeli',
                $itemsStr,
                (float) $ord->total_amount,
                (float) $ord->subtotal,
            ];
        }

        $rows[] = [];
        $rows[] = ['', '', '', '', '<b>TOTAL PENDAPATAN BERSIH UMKM</b>', (float) $orders->sum('total_amount'), (float) $orders->sum('subtotal')];

        $xlsx = SimpleXLSXGen::fromArray($rows);
        $filename = 'laporan-penjualan-' . date('Ymd') . '.xlsx';

        return response($xlsx->__toString(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

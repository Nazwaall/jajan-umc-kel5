<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Product;
use App\Models\CancellationRequest;
use App\Models\OrderStatusHistory;
use App\Models\Notification;

class OrderController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $allOrders = Order::with(['umkm', 'items'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->get();

        $activeStatuses = $allOrders->whereNotIn('order_status', ['Selesai', 'Dibatalkan', 'Ditolak']);
        $completedOrders = $allOrders->where('order_status', 'Selesai');
        $cancelledOrders = $allOrders->whereIn('order_status', ['Dibatalkan', 'Ditolak']);

        $stats = [
            'total_orders' => $allOrders->count(),
            'active_orders' => $activeStatuses->count(),
            'completed_orders' => $completedOrders->count(),
            'cancelled_orders' => $cancelledOrders->count(),
            'total_spent' => $allOrders->whereNotIn('order_status', ['Dibatalkan', 'Ditolak'])->sum('total_amount'),
        ];

        // Chart data: last 7 days spending & order counts
        $chartLabels = [];
        $chartSpending = [];
        $chartCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $dayOrders = $allOrders->filter(function ($order) use ($dateKey) {
                return $order->created_at && $order->created_at->format('Y-m-d') === $dateKey
                    && !in_array($order->order_status, ['Dibatalkan', 'Ditolak']);
            });
            $chartLabels[] = $date->translatedFormat('d M');
            $chartSpending[] = (float) $dayOrders->sum('total_amount');
            $chartCounts[] = $dayOrders->count();
        }

        $recentOrders = $allOrders->take(5);

        $recommendedProducts = Product::with('umkm')
            ->where('availability_status', 'available')
            ->where('stock', '>', 0)
            ->whereHas('umkm', function ($q) {
                $q->where('verification_status', 'verified')->where('opening_status', 'open');
            })
            ->inRandomOrder()
            ->take(3)
            ->get();

        $cartCount = $user->cart ? $user->cart->items()->sum('quantity') : 0;

        return view('buyer.dashboard', compact(
            'user',
            'stats',
            'chartLabels',
            'chartSpending',
            'chartCounts',
            'recentOrders',
            'recommendedProducts',
            'cartCount'
        ));
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');

        $query = Order::with(['umkm', 'items'])
            ->where('buyer_id', $user->id)
            ->latest();

        if ($status === 'active') {
            $query->whereNotIn('order_status', ['Selesai', 'Dibatalkan', 'Ditolak']);
        } elseif ($status === 'completed') {
            $query->where('order_status', 'Selesai');
        } elseif ($status === 'cancelled') {
            $query->whereIn('order_status', ['Dibatalkan', 'Ditolak']);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('buyer.orders.index', compact('orders', 'status'));
    }

    public function show($order_code)
    {
        $user = Auth::user();
        $order = Order::with([
            'umkm.seller',
            'items.product',
            'payment.distributions',
            'statusHistories',
            'latestCancellationRequest',
            'refund'
        ])->where('order_code', $order_code)->firstOrFail();

        if ($order->buyer_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        return view('buyer.orders.show', compact('order'));
    }

    public function requestCancellation(Request $request, $order_code)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|min:5|max:500',
        ]);

        $user = Auth::user();
        $order = Order::with('umkm.seller')->where('order_code', $order_code)->where('buyer_id', $user->id)->firstOrFail();

        // Allowed statuses for cancellation request
        $allowedStatuses = ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Diproses'];
        if (!in_array($order->order_status, $allowedStatuses)) {
            return back()->with('error', "Pesanan pada status '{$order->order_status}' tidak dapat diajukan pembatalan.");
        }

        DB::transaction(function () use ($order, $request, $user) {
            $previousStatus = $order->order_status;

            $order->order_status = 'Menunggu Persetujuan Pembatalan';
            $order->cancellation_reason = $request->cancellation_reason;
            $order->cancellation_status = 'pending';
            $order->save();

            CancellationRequest::create([
                'order_id' => $order->id,
                'requested_by' => $user->id,
                'cancellation_reason' => $request->cancellation_reason,
                'cancellation_status' => 'pending',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => $previousStatus,
                'new_status' => 'Menunggu Persetujuan Pembatalan',
                'changed_by' => $user->id,
                'note' => "Pembeli mengajukan pembatalan pesanan. Alasan: {$request->cancellation_reason}",
            ]);

            // Notify seller
            if ($order->umkm && $order->umkm->seller) {
                Notification::send(
                    $order->umkm->seller->id,
                    'Pengajuan Pembatalan Pesanan',
                    "Pembeli {$user->name} mengajukan pembatalan untuk pesanan {$order->order_code}.",
                    'cancellation',
                    $order->id
                );
            }
        });

        return back()->with('success', 'Pengajuan pembatalan telah dikirim. Menunggu persetujuan dari pihak penjual.');
    }

    public function confirmReceived(Request $request, $order_code)
    {
        $user = Auth::user();
        $order = Order::with('umkm.seller')->where('order_code', $order_code)->where('buyer_id', $user->id)->firstOrFail();

        // BR-018 & FR-054: Buyer confirms receipt after Seller marks finished
        if ($order->order_status !== 'Menunggu Konfirmasi Pembeli') {
            return back()->with('error', 'Pesanan hanya dapat dikonfirmasi apabila penjual telah menandai pesanan selesai diserahkan.');
        }

        DB::transaction(function () use ($order, $user) {
            $order->order_status = 'Selesai';
            $order->completed_at = now();
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Menunggu Konfirmasi Pembeli',
                'new_status' => 'Selesai',
                'changed_by' => $user->id,
                'note' => 'Pembeli mengonfirmasi pesanan telah diterima dengan baik. Transaksi selesai.',
            ]);

            // Notify seller
            if ($order->umkm && $order->umkm->seller) {
                Notification::send(
                    $order->umkm->seller->id,
                    'Pesanan Selesai!',
                    "Pembeli telah mengonfirmasi penerimaan pesanan {$order->order_code}. Terima kasih atas pelayanan terbaik Anda!",
                    'order',
                    $order->id
                );
            }
        });

        return back()->with('success', 'Terima kasih telah mengonfirmasi penerimaan pesanan! Selamat menikmati produk UMKM UMC.');
    }
}

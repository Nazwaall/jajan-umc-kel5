<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\SellerRegistration;
use App\Models\BusinessDocument;
use App\Models\Umkm;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentDistribution;
use App\Models\HandlingFeeSetting;
use App\Models\Refund;
use App\Models\Notification;

use Dompdf\Dompdf;
use Dompdf\Options;
use Shuchkin\SimpleXLSXGen;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $buyersCount = User::where('role', 'buyer')->count();
        $sellersCount = User::where('role', 'seller')->count();
        $pendingVerifications = SellerRegistration::where('registration_status', 'Menunggu Persetujuan')->count();
        $activeUmkmCount = Umkm::where('verification_status', 'verified')->count();

        $totalTransactionsCount = Order::where('payment_status', 'Berhasil')->count();
        $totalGrossVolume = Order::where('payment_status', 'Berhasil')->sum('total_amount');
        $totalPlatformFeeRevenue = Order::where('payment_status', 'Berhasil')->sum('handling_fee');
        $totalUmkmRevenue = Order::where('payment_status', 'Berhasil')->sum('subtotal');

        $activeFeeSetting = HandlingFeeSetting::getActiveFee();

        $recentOrders = Order::with(['buyer', 'umkm', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        $pendingRegistrations = SellerRegistration::with('user')
            ->where('registration_status', 'Menunggu Persetujuan')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'buyersCount',
            'sellersCount',
            'pendingVerifications',
            'activeUmkmCount',
            'totalTransactionsCount',
            'totalGrossVolume',
            'totalPlatformFeeRevenue',
            'totalUmkmRevenue',
            'activeFeeSetting',
            'recentOrders',
            'pendingRegistrations'
        ));
    }

    public function sellerVerifications(Request $request)
    {
        $status = $request->query('status');

        $query = SellerRegistration::with(['user', 'documents'])
            ->latest();

        if ($status) {
            $query->where('registration_status', $status);
        }

        $registrations = $query->paginate(10)->withQueryString();

        return view('admin.verifications.index', compact('registrations', 'status'));
    }

    public function showVerification($id)
    {
        $registration = SellerRegistration::with(['user', 'documents', 'reviewer'])->findOrFail($id);
        return view('admin.verifications.show', compact('registration'));
    }

    public function approveSeller($id)
    {
        $registration = SellerRegistration::with('user')->findOrFail($id);

        DB::transaction(function () use ($registration) {
            $admin = Auth::user();

            // 1. Update registration
            $registration->registration_status = 'Disetujui';
            $registration->reviewed_by = $admin->id;
            $registration->reviewed_at = now();
            $registration->rejection_reason = null;
            $registration->save();

            // 2. Activate User
            $user = $registration->user;
            $user->account_status = 'active';
            $user->save();

            // 3. Create or activate UMKM record
            $umkm = Umkm::where('seller_id', $user->id)->first();
            if (!$umkm) {
                $umkm = Umkm::create([
                    'seller_id' => $user->id,
                    'business_name' => $registration->business_name,
                    'description' => $registration->business_description,
                    'category' => $registration->business_category,
                    'address' => $registration->business_address,
                    'phone' => $registration->phone,
                    'business_photo' => $registration->business_photo,
                    'operating_hours' => $registration->operating_hours,
                    'opening_status' => 'open',
                    'verification_status' => 'verified',
                ]);
            } else {
                $umkm->verification_status = 'verified';
                $umkm->save();
            }

            // Update documents status
            $registration->documents()->update([
                'verification_status' => 'verified',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            // Notify Seller
            Notification::send(
                $user->id,
                'Pendaftaran UMKM Disetujui!',
                "Selamat! Pendaftaran toko {$registration->business_name} telah diverifikasi dan disetujui. Toko Anda kini aktif dan siap menerima pesanan.",
                'registration',
                $registration->id
            );
        });

        return redirect()->route('admin.verifications')->with('success', "Toko {$registration->business_name} berhasil disetujui dan diaktifkan!");
    }

    public function rejectSeller(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $registration = SellerRegistration::with('user')->findOrFail($id);

        DB::transaction(function () use ($registration, $request) {
            $admin = Auth::user();

            $registration->registration_status = 'Ditolak';
            $registration->rejection_reason = $request->rejection_reason;
            $registration->reviewed_by = $admin->id;
            $registration->reviewed_at = now();
            $registration->save();

            // Documents
            $registration->documents()->update([
                'verification_status' => 'rejected',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            // Notify Seller
            Notification::send(
                $registration->user_id,
                'Pendaftaran UMKM Ditolak',
                "Mohon maaf, pendaftaran toko {$registration->business_name} belum dapat disetujui. Alasan: {$request->rejection_reason}",
                'registration',
                $registration->id
            );
        });

        return redirect()->route('admin.verifications')->with('info', "Pendaftaran toko {$registration->business_name} telah ditolak.");
    }

    public function revisionSeller(Request $request, $id)
    {
        $request->validate([
            'revision_note' => 'required|string|max:500',
        ]);

        $registration = SellerRegistration::with('user')->findOrFail($id);

        $registration->registration_status = 'Perlu Perbaikan';
        $registration->rejection_reason = $request->revision_note;
        $registration->reviewed_by = Auth::id();
        $registration->reviewed_at = now();
        $registration->save();

        Notification::send(
            $registration->user_id,
            'Permintaan Perbaikan Dokumen / Data Toko',
            "Toko {$registration->business_name} membutuhkan perbaikan data: {$request->revision_note}",
            'registration',
            $registration->id
        );

        return redirect()->route('admin.verifications')->with('warning', "Status pendaftaran diubah menjadi Perlu Perbaikan.");
    }

    public function umkmList(Request $request)
    {
        $category = $request->query('category');
        $query = Umkm::with(['seller', 'products'])->latest();

        if ($category) {
            $query->where('category', $category);
        }

        $umkms = $query->paginate(12)->withQueryString();
        return view('admin.umkm.index', compact('umkms', 'category'));
    }

    public function transactions(Request $request)
    {
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');

        $query = Order::with(['buyer', 'umkm', 'payment.distributions'])->latest();

        if ($status) {
            $query->where('order_status', $status);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.transactions.index', compact('orders', 'status', 'paymentStatus'));
    }

    public function showTransaction($id)
    {
        $order = Order::with([
            'buyer',
            'umkm.seller',
            'items.product',
            'payment.distributions',
            'statusHistories',
            'refund',
            'latestCancellationRequest'
        ])->findOrFail($id);

        return view('admin.transactions.show', compact('order'));
    }

    public function handlingFee()
    {
        $activeSetting = HandlingFeeSetting::getActiveFee();
        $history = HandlingFeeSetting::with('creator')->latest()->get();

        return view('admin.handling-fee.index', compact('activeSetting', 'history'));
    }

    public function updateHandlingFee(Request $request)
    {
        $request->validate([
            'fee_type' => 'required|in:fixed,percentage',
            'fee_value' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Deactivate previous active settings
            HandlingFeeSetting::where('is_active', true)->update(['is_active' => false]);

            // Create new active setting
            HandlingFeeSetting::create([
                'fee_type' => $request->fee_type,
                'fee_value' => $request->fee_value,
                'is_active' => true,
                'effective_at' => now(),
                'created_by' => Auth::id(),
            ]);
        });

        $feeFormatted = $request->fee_type === 'percentage'
            ? $request->fee_value . '%'
            : 'Rp ' . number_format($request->fee_value, 0, ',', '.');

        return back()->with('success', "Biaya penanganan platform berhasil diperbarui menjadi {$feeFormatted}!");
    }

    public function splitPaymentMonitor()
    {
        // View distributions list and aggregation
        $distributions = PaymentDistribution::with(['payment.order.umkm', 'payment.order.buyer'])
            ->latest()
            ->paginate(15);

        $totalPlatformRevenue = PaymentDistribution::where('recipient_type', 'platform')
            ->whereHas('payment', function ($q) {
                $q->where('payment_status', 'Berhasil');
            })
            ->sum('distribution_amount');

        $totalUmkmDistributed = PaymentDistribution::where('recipient_type', 'umkm')
            ->whereHas('payment', function ($q) {
                $q->where('payment_status', 'Berhasil');
            })
            ->sum('distribution_amount');

        $pendingSettlementsCount = PaymentDistribution::where('settlement_status', 'Menunggu Settlement')->count();

        return view('admin.split-payment.index', compact(
            'distributions',
            'totalPlatformRevenue',
            'totalUmkmDistributed',
            'pendingSettlementsCount'
        ));
    }

    public function settlementProcess($id)
    {
        $distribution = PaymentDistribution::findOrFail($id);
        $distribution->settlement_status = 'Berhasil';
        $distribution->settled_at = now();
        $distribution->save();

        return back()->with('success', "Settlement dana sebesar Rp " . number_format($distribution->distribution_amount, 0, ',', '.') . " berhasil diselesaikan.");
    }

    public function refundsMonitor()
    {
        $refunds = Refund::with(['order.buyer', 'order.umkm', 'payment'])->latest()->paginate(15);
        return view('admin.refunds.index', compact('refunds'));
    }

    public function processRefund($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->refund_status = 'Refund Berhasil';
        $refund->processed_at = now();
        $refund->completed_at = now();
        $refund->save();

        if ($refund->order) {
            $refund->order->payment_status = 'Refund Berhasil';
            $refund->order->save();
        }

        return back()->with('success', "Proses pengembalian dana (refund) sebesar Rp " . number_format($refund->refund_amount, 0, ',', '.') . " telah berhasil.");
    }

    public function reports(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $baseQuery = Order::with(['buyer', 'umkm'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        $orders = (clone $baseQuery)->latest()->paginate(15)->withQueryString();

        $paidQuery = (clone $baseQuery)->where('payment_status', 'Berhasil');
        $totalPaidCount = (clone $paidQuery)->count();
        $totalGross = (clone $paidQuery)->sum('total_amount');
        $totalUmkmShare = (clone $paidQuery)->sum('subtotal');
        $totalPlatformFee = (clone $paidQuery)->sum('handling_fee');

        return view('admin.reports', compact(
            'orders',
            'startDate',
            'endDate',
            'totalPaidCount',
            'totalGross',
            'totalUmkmShare',
            'totalPlatformFee'
        ));
    }

    public function exportReportsPdf(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['buyer', 'umkm'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $paidOrders = $orders->where('payment_status', 'Berhasil');
        $totalPaidCount = $paidOrders->count();
        $totalGross = $paidOrders->sum('total_amount');
        $totalUmkmShare = $paidOrders->sum('subtotal');
        $totalPlatformFee = $paidOrders->sum('handling_fee');

        $html = view('admin.reports-pdf', compact(
            'orders',
            'startDate',
            'endDate',
            'totalPaidCount',
            'totalGross',
            'totalUmkmShare',
            'totalPlatformFee'
        ))->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'laporan-sistem-umc-' . date('Ymd') . '.pdf';
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportReportsExcel(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::with(['buyer', 'umkm'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $rows = [
            ['<b>LAPORAN TRANSAKSI & PENDAPATAN PLATFORM UMKM UMC</b>', '', '', '', '', '', '', '', ''],
            ['Periode: ' . $startDate . ' s/d ' . $endDate, '', '', '', '', '', '', '', ''],
            [],
            ['<b>No</b>', '<b>Kode Order</b>', '<b>Tanggal</b>', '<b>Toko UMKM</b>', '<b>Pembeli</b>', '<b>Status Pesanan</b>', '<b>Status Pembayaran</b>', '<b>Hak UMKM (Rp)</b>', '<b>Biaya Platform (Rp)</b>', '<b>Total Bayar (Rp)</b>'],
        ];

        foreach ($orders as $idx => $ord) {
            $rows[] = [
                $idx + 1,
                $ord->order_code,
                $ord->created_at->format('d/m/Y H:i'),
                $ord->umkm ? $ord->umkm->business_name : '-',
                $ord->buyer ? $ord->buyer->name : '-',
                $ord->order_status,
                $ord->payment_status,
                (float) $ord->subtotal,
                (float) $ord->handling_fee,
                (float) $ord->total_amount,
            ];
        }

        $paidOrders = $orders->where('payment_status', 'Berhasil');
        $rows[] = [];
        $rows[] = [
            '', '', '', '', '', '', '<b>TOTAL LUNAS</b>',
            (float) $paidOrders->sum('subtotal'),
            (float) $paidOrders->sum('handling_fee'),
            (float) $paidOrders->sum('total_amount'),
        ];

        $xlsx = SimpleXLSXGen::fromArray($rows);
        $filename = 'laporan-sistem-umc-' . date('Ymd') . '.xlsx';

        return response($xlsx->__toString(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

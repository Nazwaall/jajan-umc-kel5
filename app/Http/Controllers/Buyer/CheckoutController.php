<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentDistribution;
use App\Models\HandlingFeeSetting;
use App\Models\OrderStatusHistory;
use App\Models\PaymentStatusHistory;
use App\Models\Notification;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with(['umkm', 'items.product'])->where('buyer_id', $user->id)->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('buyer.catalog')->with('error', 'Keranjang Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $subtotal = $cart->calculateSubtotal();
        $feeSetting = HandlingFeeSetting::getActiveFee();
        $handlingFee = $feeSetting->calculateFee($subtotal);
        $total = $subtotal + $handlingFee;

        return view('buyer.checkout.index', compact('cart', 'subtotal', 'feeSetting', 'handlingFee', 'total'));
    }

    public function process(Request $request)
    {
        $request->merge([
            'pickup_time' => trim((string) $request->input('pickup_time')),
            'buyer_note' => $request->filled('buyer_note') ? trim((string) $request->input('buyer_note')) : null,
        ]);

        $request->validate([
            'pickup_time' => 'required|string|max:100',
            'buyer_note' => 'nullable|string|max:500',
            'payment_method' => 'required|string|max:50',
        ], [
            'pickup_time.required' => 'Waktu pengambilan pesanan wajib diisi.',
            'pickup_time.string' => 'Format waktu pengambilan tidak valid.',
            'pickup_time.max' => 'Waktu pengambilan maksimal 100 karakter.',
            'buyer_note.string' => 'Catatan pembeli harus berupa teks.',
            'buyer_note.max' => 'Catatan pembeli maksimal 500 karakter.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.string' => 'Metode pembayaran tidak valid.',
            'payment_method.max' => 'Metode pembayaran maksimal 50 karakter.',
        ]);

        $user = Auth::user();
        $cart = Cart::with(['umkm', 'items.product'])->where('buyer_id', $user->id)->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('buyer.catalog')->with('error', 'Keranjang kosong.');
        }

        // Guard: ensure all items in cart belong to the same single UMKM
        foreach ($cart->items as $item) {
            if (!$item->product || (int) $item->product->umkm_id !== (int) $cart->umkm_id) {
                return redirect()->route('buyer.cart')->with('error', 'Keranjang hanya dapat berisi produk dari satu UMKM.');
            }
        }

        $result = DB::transaction(function () use ($request, $user, $cart) {
            $lockedItems = [];
            $subtotal = 0.0;

            // Lock products inside DB transaction to prevent overselling and snapshot prices accurately
            foreach ($cart->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);

                if (!$product || $product->availability_status !== 'available') {
                    return [
                        'error' => "Maaf, produk {$item->product->product_name} sedang tidak tersedia.",
                    ];
                }

                if ($product->stock < $item->quantity) {
                    return [
                        'error' => "Maaf, stok {$product->product_name} tidak mencukupi (sisa: {$product->stock}).",
                    ];
                }

                $priceSnapshot = (float) $product->price;
                $itemSubtotal = $priceSnapshot * (int) $item->quantity;
                $subtotal += $itemSubtotal;

                $lockedItems[] = [
                    'product' => $product,
                    'quantity' => (int) $item->quantity,
                    'price_snapshot' => $priceSnapshot,
                    'item_subtotal' => $itemSubtotal,
                ];
            }

            $feeSetting = HandlingFeeSetting::getActiveFee();
            $handlingFee = (float) $feeSetting->calculateFee($subtotal);
            $totalAmount = $subtotal + $handlingFee;

            $orderCode = 'UMC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            // 1. Create Order with snapshot values
            $order = Order::create([
                'order_code' => $orderCode,
                'buyer_id' => $user->id,
                'umkm_id' => $cart->umkm_id,
                'subtotal' => $subtotal,
                'handling_fee' => $handlingFee,
                'handling_fee_type' => $feeSetting->fee_type,
                'handling_fee_value' => $feeSetting->fee_value,
                'total_amount' => $totalAmount,
                'order_status' => 'Menunggu Pembayaran',
                'payment_status' => 'Menunggu Pembayaran',
                'payment_method' => $request->payment_method,
                'pickup_time' => $request->pickup_time,
                'buyer_note' => $request->buyer_note,
            ]);

            // 2. Create Order Items with snapshot
            foreach ($lockedItems as $entry) {
                $product = $entry['product'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->product_name,
                    'price_snapshot' => $entry['price_snapshot'],
                    'quantity' => $entry['quantity'],
                    'item_subtotal' => $entry['item_subtotal'],
                ]);

                // Deduct stock
                $product->decrement('stock', $entry['quantity']);
            }

            // 3. Create Payment Gateway transaction record
            $gatewayTxId = 'PG-UMC-' . time() . '-' . rand(100, 999);
            $paymentInstruction = '00020101021226670016ID.CO.UMC.QRIS0115936009990000010215' . $order->order_code . '520458125303360540' . $totalAmount . '5802ID5919MARKETPLACE UMC6007CIREBON6304';

            $payment = Payment::create([
                'order_id' => $order->id,
                'gateway_transaction_id' => $gatewayTxId,
                'payment_method' => $request->payment_method,
                'payment_amount' => $totalAmount,
                'payment_status' => 'Menunggu Pembayaran',
                'payment_instruction' => $paymentInstruction,
                'expired_at' => now()->addMinutes(60),
            ]);

            // 4. Record Split Payment Distributions (BR-011 & FR-038)
            // Recipient 1: UMKM receives product subtotal
            PaymentDistribution::create([
                'payment_id' => $payment->id,
                'recipient_type' => 'umkm',
                'recipient_id' => $cart->umkm_id,
                'distribution_amount' => $subtotal,
                'gateway_fee' => 0.00,
                'settlement_status' => 'Menunggu Settlement',
            ]);

            // Recipient 2: Platform receives handling fee
            PaymentDistribution::create([
                'payment_id' => $payment->id,
                'recipient_type' => 'platform',
                'recipient_id' => null, // platform revenue
                'distribution_amount' => $handlingFee,
                'gateway_fee' => 0.00,
                'settlement_status' => 'Menunggu Settlement',
            ]);

            // 5. Order history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => null,
                'new_status' => 'Menunggu Pembayaran',
                'changed_by' => $user->id,
                'note' => 'Pesanan berhasil dibuat, menunggu pembayaran dari pembeli',
            ]);

            // Clear the cart
            $cart->items()->delete();
            $cart->delete();

            return ['order' => $order];
        });

        if (isset($result['error'])) {
            return redirect()->route('buyer.cart')->with('error', $result['error']);
        }

        return redirect()->route('buyer.checkout.payment', $result['order']->order_code)
            ->with('success', 'Pesanan dibuat! Silakan selesaikan pembayaran.');
    }

    public function paymentScreen($order_code)
    {
        $user = Auth::user();
        $order = Order::with(['umkm', 'items', 'payment.distributions'])->where('order_code', $order_code)->firstOrFail();

        if ($order->buyer_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        return view('buyer.checkout.payment', compact('order'));
    }

    public function simulatePaymentSuccess($order_code)
    {
        $order = Order::with(['payment.distributions', 'umkm.seller'])->where('order_code', $order_code)->firstOrFail();

        if ($order->payment_status === 'Berhasil') {
            return redirect()->route('buyer.orders.show', $order->order_code)->with('info', 'Pembayaran untuk pesanan ini sudah berhasil dikonfirmasi sebelumnya.');
        }

        DB::transaction(function () use ($order) {
            $payment = $order->payment;
            $payment->payment_status = 'Berhasil';
            $payment->paid_at = now();
            $payment->save();

            PaymentStatusHistory::create([
                'payment_id' => $payment->id,
                'previous_status' => 'Menunggu Pembayaran',
                'new_status' => 'Berhasil',
                'source' => 'simulator',
            ]);

            // Order status becomes 'Menunggu Konfirmasi' (Forward to Seller dashboard FR-029)
            $order->payment_status = 'Berhasil';
            $order->order_status = 'Menunggu Konfirmasi';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => 'Menunggu Pembayaran',
                'new_status' => 'Menunggu Konfirmasi',
                'note' => 'Pembayaran via ' . $payment->payment_method . ' berhasil diverifikasi payment gateway',
            ]);

            // Send notification to Seller
            if ($order->umkm && $order->umkm->seller) {
                Notification::send(
                    $order->umkm->seller->id,
                    'Pesanan Baru Masuk!',
                    "Pesanan {$order->order_code} senilai Rp " . number_format($order->subtotal, 0, ',', '.') . " telah dibayar dan menunggu konfirmasi Anda.",
                    'order',
                    $order->id
                );
            }
        });

        return redirect()->route('buyer.orders.show', $order->order_code)->with('success', 'Pembayaran Berhasil! Pesanan telah diteruskan ke pihak UMKM untuk diproses.');
    }
}

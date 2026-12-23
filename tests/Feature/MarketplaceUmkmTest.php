<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\HandlingFeeSetting;
use App\Models\SellerRegistration;
use App\Models\CancellationRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class MarketplaceUmkmTest extends TestCase
{
    use DatabaseTransactions;

    public function test_homepage_and_catalog_are_accessible()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Jajanku');
        $response->assertSee('Kantin Bu Siti Kampus 1 UMC');
    }

    public function test_buyer_google_simulation_login()
    {
        $response = $this->post(route('auth.google.post'), [
            'email' => 'mahasiswa.baru@student.umc.ac.id',
            'name' => 'Mahasiswa Baru UMC',
        ]);

        $response->assertRedirect(route('buyer.catalog'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa.baru@student.umc.ac.id',
            'role' => 'buyer',
        ]);
    }

    public function test_single_umkm_rule_in_cart()
    {
        $buyer = User::where('role', 'buyer')->first();
        $this->actingAs($buyer);

        // Clear existing cart if any
        $buyer->cart()->delete();

        $umkm1 = Umkm::where('business_name', 'Kantin Bu Siti Kampus 1 UMC')->first();
        $umkm2 = Umkm::where('business_name', 'Kedai Kopi & Toast Mahasiswa UMC')->first();

        $product1 = Product::where('umkm_id', $umkm1->id)->first();
        $product2 = Product::where('umkm_id', $umkm2->id)->first();

        // 1. Add product from UMKM 1
        $this->post(route('buyer.cart.add'), [
            'product_id' => $product1->id,
            'quantity' => 1,
        ]);

        $cart = Cart::where('buyer_id', $buyer->id)->first();
        $this->assertEquals($umkm1->id, $cart->umkm_id);
        $this->assertEquals(1, $cart->items()->count());

        // 2. Attempt to add product from different UMKM without force_replace
        $response = $this->post(route('buyer.cart.add'), [
            'product_id' => $product2->id,
            'quantity' => 1,
        ]);

        // Should return with conflict_modal session according to BR-004 & FR-023
        $response->assertSessionHas('conflict_modal');

        // Cart should still only contain UMKM 1
        $cart->refresh();
        $this->assertEquals($umkm1->id, $cart->umkm_id);
    }

    public function test_checkout_split_payment_and_handling_fee_snapshots()
    {
        $buyer = User::where('role', 'buyer')->first();
        $this->actingAs($buyer);

        $umkm = Umkm::first();
        $product = Product::where('umkm_id', $umkm->id)->first();

        // Prepare cart
        Cart::where('buyer_id', $buyer->id)->delete();
        $cart = Cart::create([
            'buyer_id' => $buyer->id,
            'umkm_id' => $umkm->id,
        ]);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $subtotal = $product->price * 2;
        $feeSetting = HandlingFeeSetting::getActiveFee();
        $expectedFee = $feeSetting->calculateFee($subtotal);
        $expectedTotal = $subtotal + $expectedFee;

        // Process checkout
        $response = $this->post(route('buyer.checkout.process'), [
            'pickup_time' => '12:30 WIB',
            'buyer_note' => 'Jangan pedas',
            'payment_method' => 'QRIS',
        ]);

        $order = Order::where('buyer_id', $buyer->id)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($subtotal, $order->subtotal);
        $this->assertEquals($expectedFee, $order->handling_fee);
        $this->assertEquals($expectedTotal, $order->total_amount);

        // Verify Split Payment Distribution records
        $payment = $order->payment;
        $this->assertNotNull($payment);
        $this->assertEquals(2, $payment->distributions()->count());

        $umkmDistribution = $payment->distributions()->where('recipient_type', 'umkm')->first();
        $platformDistribution = $payment->distributions()->where('recipient_type', 'platform')->first();

        $this->assertEquals($subtotal, $umkmDistribution->distribution_amount);
        $this->assertEquals($expectedFee, $platformDistribution->distribution_amount);
    }

    public function test_order_full_lifecycle_and_confirmation()
    {
        $buyer = User::where('role', 'buyer')->first();
        $seller = User::where('email', 'kantin.siti@umc.ac.id')->first();
        $umkm = Umkm::where('seller_id', $seller->id)->first();
        $product = Product::where('umkm_id', $umkm->id)->first();

        // 1. Create order
        $order = Order::create([
            'order_code' => 'UMC-TEST-' . rand(1000, 9999),
            'buyer_id' => $buyer->id,
            'umkm_id' => $umkm->id,
            'subtotal' => $product->price,
            'handling_fee' => 2000.00,
            'total_amount' => $product->price + 2000.00,
            'order_status' => 'Menunggu Pembayaran',
            'payment_status' => 'Menunggu Pembayaran',
            'payment_method' => 'QRIS',
            'pickup_time' => '12:00 WIB',
        ]);
        $order->payment()->create([
            'gateway_transaction_id' => 'GATEWAY-TEST-' . rand(1000, 9999),
            'payment_method' => 'QRIS',
            'payment_amount' => $order->total_amount,
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        // 2. Simulate Payment Success -> Order becomes 'Menunggu Konfirmasi'
        $this->actingAs($buyer);
        $this->post(route('buyer.checkout.simulate_success', $order->order_code));
        $order->refresh();
        $this->assertEquals('Menunggu Konfirmasi', $order->order_status);
        $this->assertEquals('Berhasil', $order->payment_status);

        // 3. Seller Confirms Order -> 'Dikonfirmasi'
        $this->actingAs($seller);
        $this->post(route('seller.orders.confirm', $order->id));
        $order->refresh();
        $this->assertEquals('Dikonfirmasi', $order->order_status);

        // 4. Seller Starts Processing -> 'Sedang Diproses'
        $this->post(route('seller.orders.process', $order->id));
        $order->refresh();
        $this->assertEquals('Sedang Diproses', $order->order_status);

        // 5. Seller Marks Ready -> 'Siap Diambil'
        $this->post(route('seller.orders.ready', $order->id));
        $order->refresh();
        $this->assertEquals('Siap Diambil', $order->order_status);

        // 6. Seller Marks Finished -> 'Menunggu Konfirmasi Pembeli' (Decision #2 & FR-053)
        $this->post(route('seller.orders.finish', $order->id));
        $order->refresh();
        $this->assertEquals('Menunggu Konfirmasi Pembeli', $order->order_status);

        // 7. Buyer Confirms Receipt -> 'Selesai' (Decision #2 & FR-054)
        $this->actingAs($buyer);
        $this->post(route('buyer.orders.confirm_received', $order->order_code));
        $order->refresh();
        $this->assertEquals('Selesai', $order->order_status);
        $this->assertNotNull($order->completed_at);
    }

    public function test_seller_registration_and_admin_approval()
    {
        // 1. Seller registers
        $response = $this->post(route('seller.register.post'), [
            'owner_name' => 'Bapak Hendra',
            'email' => 'hendra.fotocopy@umc.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '081234567899',
            'business_name' => 'Hendra Digital Printing UMC',
            'business_category' => 'Jasa & Fotocopy',
            'business_description' => 'Jasa cetak skripsi, fotocopy, dan jilid cepat.',
            'business_address' => 'Gedung Rektorat Lt. Basement, UMC',
            'operating_hours' => '08:00 - 16:00 WIB',
            'document_type' => 'KTP Pemilik Usaha',
        ]);

        $response->assertRedirect(route('seller.registration.status'));

        $user = User::where('email', 'hendra.fotocopy@umc.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals('pending', $user->account_status);

        $registration = SellerRegistration::where('user_id', $user->id)->first();
        $this->assertEquals('Menunggu Persetujuan', $registration->registration_status);

        // 2. Admin approves seller (Decision #3 & FR-005, FR-006)
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $this->post(route('admin.verifications.approve', $registration->id));

        $user->refresh();
        $registration->refresh();
        $this->assertEquals('active', $user->account_status);
        $this->assertEquals('Disetujui', $registration->registration_status);

        // Verify UMKM record is automatically created and active
        $umkm = Umkm::where('seller_id', $user->id)->first();
        $this->assertNotNull($umkm);
        $this->assertEquals('Hendra Digital Printing UMC', $umkm->business_name);
        $this->assertEquals('verified', $umkm->verification_status);
    }

    /**
     * T-04: Penjual menolak pesanan -> stok pulih dan refund otomatis
     */
    public function test_t04_seller_rejects_order_restores_stock_and_creates_refund()
    {
        $buyer = User::where('role', 'buyer')->first();
        $seller = User::where('email', 'kantin.siti@umc.ac.id')->first();
        $umkm = Umkm::where('seller_id', $seller->id)->first();
        $product = Product::where('umkm_id', $umkm->id)->first();
        $initialStock = $product->stock;

        $order = Order::create([
            'order_code' => 'UMC-T04-' . rand(1000, 9999),
            'buyer_id' => $buyer->id,
            'umkm_id' => $umkm->id,
            'subtotal' => $product->price * 2,
            'handling_fee' => 2000.00,
            'total_amount' => ($product->price * 2) + 2000.00,
            'order_status' => 'Menunggu Konfirmasi',
            'payment_status' => 'Berhasil',
            'payment_method' => 'QRIS',
            'pickup_time' => '12:00 WIB',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name_snapshot' => $product->product_name,
            'price_snapshot' => $product->price,
            'quantity' => 2,
            'item_subtotal' => $product->price * 2,
        ]);

        $order->payment()->create([
            'gateway_transaction_id' => 'PG-T04-' . rand(1000, 9999),
            'payment_method' => 'QRIS',
            'payment_amount' => $order->total_amount,
            'payment_status' => 'Berhasil',
        ]);

        $this->actingAs($seller);
        $this->post('/penjual/pesanan/' . $order->id . '/tolak', [
            'rejection_reason' => 'Bahan baku sedang habis',
        ]);

        $order->refresh();
        $product->refresh();

        $this->assertEquals('Ditolak', $order->order_status);
        $this->assertEquals('Refund Diproses', $order->payment_status);
        $this->assertEquals($initialStock + 2, $product->stock);
        $this->assertNotNull($order->refund);
    }

    /**
     * T-05: Pembatalan disetujui penjual -> status Dibatalkan dan refund diproses
     */
    public function test_t05_seller_approves_cancellation_and_processes_refund()
    {
        $buyer = User::where('role', 'buyer')->first();
        $seller = User::where('email', 'kantin.siti@umc.ac.id')->first();
        $umkm = Umkm::where('seller_id', $seller->id)->first();
        $product = Product::where('umkm_id', $umkm->id)->first();
        $initialStock = $product->stock;

        $order = Order::create([
            'order_code' => 'UMC-T05-' . rand(1000, 9999),
            'buyer_id' => $buyer->id,
            'umkm_id' => $umkm->id,
            'subtotal' => $product->price,
            'handling_fee' => 2000.00,
            'total_amount' => $product->price + 2000.00,
            'order_status' => 'Menunggu Persetujuan Pembatalan',
            'payment_status' => 'Berhasil',
            'payment_method' => 'QRIS',
            'pickup_time' => '13:00 WIB',
            'cancellation_status' => 'pending',
            'cancellation_reason' => 'Salah jadwal pengambilan',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name_snapshot' => $product->product_name,
            'price_snapshot' => $product->price,
            'quantity' => 1,
            'item_subtotal' => $product->price,
        ]);

        $order->payment()->create([
            'gateway_transaction_id' => 'PG-T05-' . rand(1000, 9999),
            'payment_method' => 'QRIS',
            'payment_amount' => $order->total_amount,
            'payment_status' => 'Berhasil',
        ]);

        CancellationRequest::create([
            'order_id' => $order->id,
            'requested_by' => $buyer->id,
            'reason' => 'Salah jadwal pengambilan',
            'cancellation_status' => 'pending',
            'requested_at' => now(),
        ]);

        $this->actingAs($seller);
        $this->post('/penjual/pesanan/' . $order->id . '/keputusan-pembatalan', [
            'action' => 'approve',
            'seller_response' => 'Baik, pembatalan disetujui.',
        ]);

        $order->refresh();
        $product->refresh();

        $this->assertEquals('Dibatalkan', $order->order_status);
        $this->assertEquals('Refund Diproses', $order->payment_status);
        $this->assertEquals($initialStock + 1, $product->stock);
        $this->assertNotNull($order->refund);
    }

    /**
     * T-07: Buyer membuka URL admin -> akses ditolak (403)
     */
    public function test_t07_buyer_cannot_access_admin_dashboard()
    {
        $buyer = User::where('role', 'buyer')->first();
        $this->actingAs($buyer);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    /**
     * T-08: Admin mengubah biaya penanganan -> order lama tidak berubah (snapshot)
     */
    public function test_t08_updating_handling_fee_does_not_change_existing_orders()
    {
        $admin = User::where('role', 'admin')->first();
        $order = Order::first();
        $originalFee = $order->handling_fee;

        $this->actingAs($admin);
        $this->post('/admin/biaya-penanganan', [
            'fee_type' => 'fixed',
            'fee_value' => 5000,
        ]);

        $order->refresh();
        $this->assertEquals($originalFee, $order->handling_fee);
    }
}

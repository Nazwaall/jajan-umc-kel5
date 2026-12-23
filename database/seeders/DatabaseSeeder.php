<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SellerRegistration;
use App\Models\BusinessDocument;
use App\Models\Umkm;
use App\Models\Product;
use App\Models\HandlingFeeSetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentDistribution;
use App\Models\OrderStatusHistory;
use App\Models\CancellationRequest;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin Account
        $admin = User::create([
            'name' => 'Administrator UMC',
            'email' => 'admin@umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'account_status' => 'active',
        ]);

        // 2. Handling Fee Settings (Admin configurable - default Rp 2.000 fixed)
        HandlingFeeSetting::create([
            'fee_type' => 'fixed',
            'fee_value' => 2000.00,
            'is_active' => true,
            'effective_at' => now(),
            'created_by' => $admin->id,
        ]);

        // 3. Approved Seller 1 - Kantin Bu Siti
        $sellerUser1 = User::create([
            'name' => 'Ibu Siti Aminah',
            'email' => 'kantin.siti@umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '081399887711',
            'account_status' => 'active',
        ]);

        $registration1 = SellerRegistration::create([
            'user_id' => $sellerUser1->id,
            'owner_name' => 'Ibu Siti Aminah',
            'business_name' => 'Kantin Bu Siti Kampus 1 UMC',
            'business_category' => 'Makanan & Minuman',
            'business_description' => 'Menyediakan aneka makanan khas Cirebon dan masakan rumahan lezat, higienis, serta ramah kantong mahasiswa.',
            'business_address' => 'Kantin Utama Lt. 1, Gedung Fakultas Teknik UMC, Jl. Fatahillah No. 40, Cirebon',
            'phone' => '081399887711',
            'operating_hours' => 'Senin - Sabtu: 07:30 - 16:30 WIB',
            'registration_status' => 'Disetujui',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(5),
        ]);

        BusinessDocument::create([
            'registration_id' => $registration1->id,
            'document_type' => 'NIB / KTP Pemilik',
            'document_file' => 'dokumen_nib_ktp_siti.pdf',
            'verification_status' => 'verified',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(5),
        ]);

        $umkm1 = Umkm::create([
            'seller_id' => $sellerUser1->id,
            'business_name' => 'Kantin Bu Siti Kampus 1 UMC',
            'description' => 'Menyediakan aneka masakan rumahan segar dan khas Cirebon untuk mahasiswa dan civitas akademika UMC.',
            'category' => 'Makanan & Minuman',
            'address' => 'Kantin Utama Lt. 1, Gedung FT UMC, Cirebon',
            'phone' => '081399887711',
            'business_photo' => 'umkm_photos/kantin-bu-siti.jpg',
            'operating_hours' => '07:30 - 16:30 WIB',
            'opening_status' => 'open',
            'verification_status' => 'verified',
        ]);

        $p1_1 = Product::create([
            'umkm_id' => $umkm1->id,
            'product_name' => 'Ayam Geprek Sambal Korek + Nasi',
            'description' => 'Ayam goreng krispi dengan ulekan cabai rawit pedas nikmat, disajikan hangat lengkap bersama nasi pulen dan lalapan timun.',
            'price' => 15000.00,
            'stock' => 35,
            'category' => 'Makanan Berat',
            'product_photo' => 'products/ayam-geprek.jpg',
            'availability_status' => 'available',
        ]);

        $p1_2 = Product::create([
            'umkm_id' => $umkm1->id,
            'product_name' => 'Nasi Lengko Khas Cirebon',
            'description' => 'Kuliner tradisional khas Cirebon dengan tahu, tempe, tauge, timun, taburan kucai, bawang goreng, dan siraman bumbu kacang gurih.',
            'price' => 12000.00,
            'stock' => 25,
            'category' => 'Makanan Khas',
            'product_photo' => 'products/nasi-lengko.jpg',
            'availability_status' => 'available',
        ]);

        $p1_3 = Product::create([
            'umkm_id' => $umkm1->id,
            'product_name' => 'Tempe Mendoan Sambal Kecap (Isi 4)',
            'description' => 'Mendoan renyah basah hangat dengan potongan cabai rawit kecap manis pedas mantap.',
            'price' => 8000.00,
            'stock' => 30,
            'category' => 'Camilan',
            'product_photo' => 'products/tempe-mendoan.svg',
            'availability_status' => 'available',
        ]);

        $p1_4 = Product::create([
            'umkm_id' => $umkm1->id,
            'product_name' => 'Es Teh Manis Melati Jumbo',
            'description' => 'Teh melati wangi segar racikan khas dengan es batu melimpah, pelepas dahaga setelah kuliah.',
            'price' => 5000.00,
            'stock' => 50,
            'category' => 'Minuman',
            'product_photo' => 'products/es-teh-manis.jpg',
            'availability_status' => 'available',
        ]);

        // 4. Approved Seller 2 - Kedai Kopi & Toast
        $sellerUser2 = User::create([
            'name' => 'Kang Asep Sunandar',
            'email' => 'kopi.mahasiswa@umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '087822334455',
            'account_status' => 'active',
        ]);

        $registration2 = SellerRegistration::create([
            'user_id' => $sellerUser2->id,
            'owner_name' => 'Kang Asep Sunandar',
            'business_name' => 'Kedai Kopi & Toast Mahasiswa UMC',
            'business_category' => 'Minuman & Camilan',
            'business_description' => 'Tempat santai nugas dengan aneka seduhan kopi susu kekinian, matcha latte, dan roti bakar premium.',
            'business_address' => 'Samping Gerbang Barat Kampus 2 UMC, Jl. Watubelah, Cirebon',
            'phone' => '087822334455',
            'operating_hours' => 'Senin - Minggu: 09:00 - 21:00 WIB',
            'registration_status' => 'Disetujui',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(3),
        ]);

        BusinessDocument::create([
            'registration_id' => $registration2->id,
            'document_type' => 'Surat Izin Tempat Usaha (SITU)',
            'document_file' => 'situ_kopi_mahasiswa.pdf',
            'verification_status' => 'verified',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(3),
        ]);

        $umkm2 = Umkm::create([
            'seller_id' => $sellerUser2->id,
            'business_name' => 'Kedai Kopi & Toast Mahasiswa UMC',
            'description' => 'Aneka kopi susu gula aren, toast bakar keju, dan camilan pas untuk menemani nugas kelompok.',
            'category' => 'Minuman & Camilan',
            'address' => 'Samping Gerbang Barat Kampus 2 UMC, Cirebon',
            'phone' => '087822334455',
            'business_photo' => 'umkm_photos/kedai-kopi-toast.jpg',
            'operating_hours' => '09:00 - 21:00 WIB',
            'opening_status' => 'open',
            'verification_status' => 'verified',
        ]);

        $p2_1 = Product::create([
            'umkm_id' => $umkm2->id,
            'product_name' => 'Kopi Susu Gula Aren UMC',
            'description' => 'Espresso arabika-robusta blend dengan susu creamy dan sirup gula aren asli Cirebon.',
            'price' => 14000.00,
            'stock' => 40,
            'category' => 'Kopi',
            'product_photo' => 'products/kopi-susu-gula-aren.svg',
            'availability_status' => 'available',
        ]);

        $p2_2 = Product::create([
            'umkm_id' => $umkm2->id,
            'product_name' => 'Toast Cokelat Keju Lumer',
            'description' => 'Roti panggang mentega tebal dengan filling dark chocolate leleh dan taburan keju cheddar melimpah.',
            'price' => 15000.00,
            'stock' => 20,
            'category' => 'Toast & Roti',
            'product_photo' => 'products/toast-cokelat-keju.svg',
            'availability_status' => 'available',
        ]);

        $p2_3 = Product::create([
            'umkm_id' => $umkm2->id,
            'product_name' => 'Kentang Goreng Bolognese Crispy',
            'description' => 'French fries renyah bertabur saus daging bolognese gurih dan oregano.',
            'price' => 12000.00,
            'stock' => 25,
            'category' => 'Camilan',
            'product_photo' => 'products/kentang-goreng-bolognese.jpg',
            'availability_status' => 'available',
        ]);

        // 5. Pending Seller 3 - Menunggu Verifikasi Admin
        $sellerUser3 = User::create([
            'name' => 'Mbak Rina Wati',
            'email' => 'rina.craft@umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '089611223344',
            'account_status' => 'pending',
        ]);

        $registration3 = SellerRegistration::create([
            'user_id' => $sellerUser3->id,
            'owner_name' => 'Mbak Rina Wati',
            'business_name' => 'Rina Souvenir & ATK Kampus UMC',
            'business_category' => 'ATK & Percetakan',
            'business_description' => 'Menyediakan perlengkapan seminar skripsi, cetak lanyard kampus, jilid skripsi, dan ATK lengkap.',
            'business_address' => 'Ruko Depan Rektorat UMC, Kampus 1, Cirebon',
            'phone' => '089611223344',
            'operating_hours' => 'Senin - Jumat: 08:00 - 17:00 WIB',
            'registration_status' => 'Menunggu Persetujuan',
        ]);

        BusinessDocument::create([
            'registration_id' => $registration3->id,
            'document_type' => 'KTP & Foto Tempat Usaha',
            'document_file' => 'ktp_dan_foto_usaha_rina.pdf',
            'verification_status' => 'pending',
        ]);

        // 6. Buyers
        $buyer1 = User::create([
            'name' => 'Ahmad Fauzi (Mahasiswa TI)',
            'email' => 'ahmad.fauzi@student.umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'phone' => '082199887766',
            'account_status' => 'active',
        ]);

        $buyer2 = User::create([
            'name' => 'Dewi Lestari (Mahasiswi FEB)',
            'email' => 'dewi.lestari@student.umc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'phone' => '085612345678',
            'account_status' => 'active',
        ]);

        // 7. Seed Sample Transaction 1 (Selesai dengan Split Payment tercatat)
        $order1 = Order::create([
            'order_code' => 'UMC-' . date('Ymd') . '-0001',
            'buyer_id' => $buyer1->id,
            'umkm_id' => $umkm1->id,
            'subtotal' => 20000.00, // 1 Ayam Geprek (15rb) + 1 Es Teh (5rb)
            'handling_fee' => 2000.00,
            'handling_fee_type' => 'fixed',
            'handling_fee_value' => 2000.00,
            'total_amount' => 22000.00,
            'order_status' => 'Selesai',
            'payment_status' => 'Berhasil',
            'payment_method' => 'QRIS',
            'pickup_time' => '12:30 WIB (Istirahat Dzuhur)',
            'buyer_note' => 'Ayamnya jangan terlalu pedas ya bu Siti, terima kasih.',
            'completed_at' => now()->subHours(2),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $p1_1->id,
            'product_name_snapshot' => $p1_1->product_name,
            'price_snapshot' => 15000.00,
            'quantity' => 1,
            'item_subtotal' => 15000.00,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $p1_4->id,
            'product_name_snapshot' => $p1_4->product_name,
            'price_snapshot' => 5000.00,
            'quantity' => 1,
            'item_subtotal' => 5000.00,
        ]);

        $payment1 = Payment::create([
            'order_id' => $order1->id,
            'gateway_transaction_id' => 'PG-' . time() . '-001',
            'payment_method' => 'QRIS',
            'payment_amount' => 22000.00,
            'payment_status' => 'Berhasil',
            'payment_instruction' => 'QRIS-UMC-MOCK-001',
            'paid_at' => now()->subHours(3),
        ]);

        // Split Payment records: UMKM gets Rp 20.000, Platform fee gets Rp 2.000
        PaymentDistribution::create([
            'payment_id' => $payment1->id,
            'recipient_type' => 'umkm',
            'recipient_id' => $umkm1->id,
            'distribution_amount' => 20000.00,
            'gateway_fee' => 0.00,
            'settlement_status' => 'Berhasil',
            'settled_at' => now()->subHours(1),
        ]);

        PaymentDistribution::create([
            'payment_id' => $payment1->id,
            'recipient_type' => 'platform',
            'recipient_id' => $admin->id,
            'distribution_amount' => 2000.00,
            'gateway_fee' => 0.00,
            'settlement_status' => 'Berhasil',
            'settled_at' => now()->subHours(1),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Menunggu Pembayaran',
            'new_status' => 'Menunggu Konfirmasi',
            'note' => 'Pembayaran QRIS berhasil dikonfirmasi payment gateway',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Menunggu Konfirmasi',
            'new_status' => 'Dikonfirmasi',
            'changed_by' => $sellerUser1->id,
            'note' => 'Pesanan diterima penjual',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Dikonfirmasi',
            'new_status' => 'Sedang Diproses',
            'changed_by' => $sellerUser1->id,
            'note' => 'Pesanan sedang disiapkan di dapur kantin',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Sedang Diproses',
            'new_status' => 'Siap Diambil',
            'changed_by' => $sellerUser1->id,
            'note' => 'Pesanan sudah siap diambil di stand Kantin Bu Siti',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Siap Diambil',
            'new_status' => 'Menunggu Konfirmasi Pembeli',
            'changed_by' => $sellerUser1->id,
            'note' => 'Penjual telah menyerahkan pesanan kepada pembeli',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'previous_status' => 'Menunggu Konfirmasi Pembeli',
            'new_status' => 'Selesai',
            'changed_by' => $buyer1->id,
            'note' => 'Pembeli telah mengonfirmasi bahwa produk telah diterima dengan baik',
        ]);

        // 8. Sample Order 2 (Menunggu Konfirmasi Penjual - untuk uji T-04)
        $order2 = Order::create([
            'order_code' => 'UMC-' . date('Ymd') . '-0002',
            'buyer_id' => $buyer2->id,
            'umkm_id' => $umkm2->id,
            'subtotal' => 29000.00, // 1 Kopi Susu (14rb) + 1 Toast Cokelat Keju (15rb)
            'handling_fee' => 2000.00,
            'handling_fee_type' => 'fixed',
            'handling_fee_value' => 2000.00,
            'total_amount' => 31000.00,
            'order_status' => 'Menunggu Konfirmasi',
            'payment_status' => 'Berhasil',
            'payment_method' => 'QRIS',
            'pickup_time' => '15:00 WIB (Selesai Kuliah Teori)',
            'buyer_note' => 'Kopi susunya less ice ya kak.',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $p2_1->id,
            'product_name_snapshot' => $p2_1->product_name,
            'price_snapshot' => 14000.00,
            'quantity' => 1,
            'item_subtotal' => 14000.00,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $p2_2->id,
            'product_name_snapshot' => $p2_2->product_name,
            'price_snapshot' => 15000.00,
            'quantity' => 1,
            'item_subtotal' => 15000.00,
        ]);

        $payment2 = Payment::create([
            'order_id' => $order2->id,
            'gateway_transaction_id' => 'PG-' . time() . '-002',
            'payment_method' => 'QRIS',
            'payment_amount' => 31000.00,
            'payment_status' => 'Berhasil',
            'payment_instruction' => 'QRIS-UMC-MOCK-002',
            'paid_at' => now()->subMinutes(15),
        ]);

        PaymentDistribution::create([
            'payment_id' => $payment2->id,
            'recipient_type' => 'umkm',
            'recipient_id' => $umkm2->id,
            'distribution_amount' => 29000.00,
            'gateway_fee' => 0.00,
            'settlement_status' => 'Menunggu Settlement',
        ]);

        PaymentDistribution::create([
            'payment_id' => $payment2->id,
            'recipient_type' => 'platform',
            'recipient_id' => $admin->id,
            'distribution_amount' => 2000.00,
            'gateway_fee' => 0.00,
            'settlement_status' => 'Menunggu Settlement',
        ]);

        // 9. Sample Order 3 (Menunggu Persetujuan Pembatalan - untuk uji T-05)
        $order3 = Order::create([
            'order_code' => 'UMC-' . date('Ymd') . '-0003',
            'buyer_id' => $buyer1->id,
            'umkm_id' => $umkm1->id,
            'subtotal' => 12000.00, // 1 Nasi Lengko (12rb)
            'handling_fee' => 2000.00,
            'handling_fee_type' => 'fixed',
            'handling_fee_value' => 2000.00,
            'total_amount' => 14000.00,
            'order_status' => 'Menunggu Persetujuan Pembatalan',
            'payment_status' => 'Berhasil',
            'payment_method' => 'QRIS',
            'pickup_time' => '13:00 WIB',
            'buyer_note' => 'Tanpa cabai rawit.',
            'cancellation_status' => 'pending',
            'cancellation_reason' => 'Salah memilih jadwal pengambilan pesanan.',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $p1_2->id,
            'product_name_snapshot' => $p1_2->product_name,
            'price_snapshot' => 12000.00,
            'quantity' => 1,
            'item_subtotal' => 12000.00,
        ]);

        Payment::create([
            'order_id' => $order3->id,
            'gateway_transaction_id' => 'PG-' . time() . '-003',
            'payment_method' => 'QRIS',
            'payment_amount' => 14000.00,
            'payment_status' => 'Berhasil',
            'payment_instruction' => 'QRIS-UMC-MOCK-003',
            'paid_at' => now()->subMinutes(10),
        ]);

        CancellationRequest::create([
            'order_id' => $order3->id,
            'requested_by' => $buyer1->id,
            'reason' => 'Salah memilih jadwal pengambilan pesanan.',
            'cancellation_status' => 'pending',
            'requested_at' => now()->subMinutes(5),
        ]);

        Notification::send($admin->id, 'Pendaftaran UMKM Baru', 'Mbak Rina Wati mendaftarkan Rina Souvenir & ATK Kampus UMC untuk verifikasi.', 'registration', $registration3->id);
        Notification::send($sellerUser2->id, 'Pesanan Baru Masuk!', 'Pesanan ' . $order2->order_code . ' menunggu konfirmasi Anda.', 'order', $order2->id);
        Notification::send($sellerUser1->id, 'Pengajuan Pembatalan', 'Pesanan ' . $order3->order_code . ' mengajukan pembatalan.', 'cancellation', $order3->id);
    }
}

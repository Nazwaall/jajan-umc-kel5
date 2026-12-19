@extends('layouts.app')

@section('title', 'Jajanku - Marketplace UMKM UMC')

@section('styles')
<style>
    .lp-wrap {
        background-color: #FFFFFF;
        color: #1F2937;
    }

    /* Minimal Top Bar inside Landing */
    .lp-header {
        background: #FFFFFF;
        border-bottom: 1px solid #F3F4F6;
        padding: 0.9rem 0;
    }
    .lp-nav-link {
        color: #4B5563;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        transition: all 0.15s ease;
    }
    .lp-nav-link:hover {
        color: #D32F2F;
        background: #FEF2F2;
    }

    /* 1. Hero Section matching reference (soft gray-white studio + diagonal red corner bars) */
    .lp-hero {
        position: relative;
        background: linear-gradient(135deg, #F3F4F6 0%, #FFFFFF 55%, #F9FAFB 100%);
        overflow: hidden;
        padding: 3.5rem 0;
        border-bottom: 1px solid #F3F4F6;
    }
    .lp-hero-slashes {
        position: absolute;
        top: -20px;
        right: 25px;
        display: flex;
        gap: 10px;
        transform: rotate(38deg);
        pointer-events: none;
    }
    .lp-slash-red {
        width: 14px;
        height: 110px;
        background: #D32F2F;
        border-radius: 999px;
    }
    .lp-slash-dark {
        width: 14px;
        height: 95px;
        background: #374151;
        border-radius: 999px;
    }
    .lp-hero-img-box {
        position: relative;
        text-align: center;
    }
    .lp-hero-img {
        width: 100%;
        max-width: 470px;
        height: 310px;
        object-fit: cover;
        border-radius: 24px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.1);
        border: 5px solid #FFFFFF;
    }
    .lp-hero-stamp {
        position: absolute;
        bottom: -12px;
        right: 12px;
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 2px dashed #D32F2F;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #D32F2F;
        font-size: 0.64rem;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 0 6px 18px rgba(211, 47, 47, 0.15);
    }

    /* 2. Partner Trust Strip */
    .lp-partners {
        background: #FFFFFF;
        padding: 2.5rem 0 1.5rem;
    }
    .partner-pill {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        padding: 0.75rem 1.25rem;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 700;
        font-size: 0.86rem;
        color: #374151;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: all 0.2s ease;
    }
    .partner-pill:hover {
        border-color: #FECACA;
        color: #D32F2F;
        transform: translateY(-2px);
    }

    /* 3. Horizontal Soft-Gray Feature Callout Banner */
    .lp-callout-bar {
        background: linear-gradient(90deg, #F3F4F6 0%, #F9FAFB 70%, #FFFFFF 100%);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid #F3F4F6;
    }
    .lp-callout-img {
        width: 100%;
        max-width: 290px;
        height: 210px;
        object-fit: cover;
        border-radius: 18px;
        border: 4px solid #FFFFFF;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.09);
    }

    /* 4. Product & Category Showcase Cards */
    .lp-product-card {
        background: #FFFFFF;
        border: 1px solid #F3F4F6;
        border-radius: 16px;
        padding: 1rem;
        text-align: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
        height: 100%;
    }
    .lp-product-card:hover {
        border-color: #FECACA;
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(211, 47, 47, 0.08);
    }

    /* 5. Cara Pemesanan Soft-Gray Pill Grid */
    .lp-step-card {
        background: linear-gradient(135deg, #F3F4F6 0%, #FAFAFA 100%);
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        height: 100%;
        transition: all 0.2s ease;
    }
    .lp-step-card:hover {
        background: #FEF2F2;
        border-color: #FECACA;
    }
    .lp-step-label {
        color: #D32F2F;
        font-weight: 800;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.25rem;
        display: block;
    }

    /* 6. FAQ 2-Column Clean List */
    .lp-faq-item {
        padding: 0.85rem 0;
        border-bottom: 1px solid #F3F4F6;
    }
    .lp-faq-q {
        font-weight: 700;
        color: #1F2937;
        font-size: 0.94rem;
        margin-bottom: 0.35rem;
    }
    .lp-faq-a {
        color: #6B7280;
        font-size: 0.84rem;
        line-height: 1.5;
        margin-bottom: 0;
    }

    /* 7. Bold Red Footer Band */
    .lp-footer-red {
        background: #C62828;
        color: #FFFFFF;
        padding: 2.75rem 0;
    }
    .lp-footer-bottom {
        background: #2D2D2D;
        color: #D1D5DB;
        font-size: 0.78rem;
        padding: 0.75rem 0;
    }
</style>
@endsection

@section('content')
<div class="lp-wrap">

    <!-- 1. HERO SECTION -->
    <section class="lp-hero" id="pengenalan">
        <div class="lp-hero-slashes d-none d-md-flex">
            <div class="lp-slash-red"></div>
            <div class="lp-slash-dark"></div>
        </div>

        <div class="container">
            <div class="row g-4 align-items-center">
                <!-- Left Image Showcase -->
                <div class="col-lg-6 text-center">
                    <div class="lp-hero-img-box d-inline-block">
                        <img src="{{ asset('images/hero-umkm.jpg') }}" alt="Produk UMKM Kampus UMC" class="lp-hero-img">
                        <div class="lp-hero-stamp">
                            <i class="bi bi-patch-check-fill fs-5 mb-1"></i>
                            <span>Resmi</span>
                            <span>UMC</span>
                        </div>
                    </div>
                </div>

                <!-- Right Headline, Checklist, & Solid Red CTA -->
                <div class="col-lg-6 ps-lg-4">
                    <div class="d-inline-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-2 px-2 py-1 text-white" style="background: #D32F2F; font-size: 0.72rem;">
                            <i class="bi bi-mortarboard-fill me-1"></i> KAMPUS UMC CIREBON
                        </span>
                    </div>

                    <h1 class="display-5 fw-extrabold mb-3" style="color: #D32F2F; line-height: 1.15;">
                        Jajanku<br><span class="fs-3 text-dark fw-bold">Marketplace UMKM Kampus UMC</span>
                    </h1>

                    <ul class="list-unstyled mb-4" style="font-size: 0.96rem;">
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #D32F2F;"></i>
                            <span><strong>Mitra UMKM Terverifikasi</strong> di sekitar Kampus 2 UMC</span>
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #D32F2F;"></i>
                            <span><strong>Pesan Tanpa Antre</strong> dengan pilihan jam pengambilan langsung</span>
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #D32F2F;"></i>
                            <span><strong>Pembayaran Digital QRIS &amp; VA</strong> otomatis terintegrasi Split Payment</span>
                        </li>
                        <li class="mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #D32F2F;"></i>
                            <span><strong>Lacak Status Pesanan</strong> hingga konfirmasi barang diterima</span>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        @auth
                            <a href="{{ route('buyer.catalog') }}" class="btn btn-umc px-4 py-2 rounded-2 fw-bold text-uppercase shadow-sm" style="letter-spacing: 0.5px;">
                                PESAN SEKARANG
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-umc px-4 py-2 rounded-2 fw-bold text-uppercase shadow-sm" style="letter-spacing: 0.5px;">
                                MASUK UNTUK PESAN
                            </a>
                            <a href="{{ route('auth.google') }}" class="btn btn-outline-umc px-3 py-2 rounded-2 fw-semibold">
                                <i class="bi bi-google me-1"></i> Login Google
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. PARTNER TRUST STRIP -->
    <section class="lp-partners">
        <div class="container text-center">
            <h5 class="fw-bold mb-4" style="color: #D32F2F; line-height: 1.4;">
                Menghimpun berbagai kantin dan pelaku UMKM terpercaya<br class="d-none d-md-inline"> di lingkungan Universitas Muhammadiyah Cirebon
            </h5>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                @foreach($umkms as $u)
                    <a href="{{ route('buyer.umkm.detail', $u->id) }}" class="partner-pill text-decoration-none">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px; background: #D32F2F;">
                            <i class="bi bi-shop" style="font-size: 0.85rem;"></i>
                        </span>
                        <div class="text-start">
                            <span class="d-block lh-1">{{ $u->business_name }}</span>
                            <small class="text-muted fw-normal" style="font-size: 0.7rem;">{{ $u->category }}</small>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. FEATURE CALLOUT BANNER -->
    <section class="py-4">
        <div class="container">
            <div class="lp-callout-bar">
                <div class="row g-4 align-items-center">
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/umkm-products.jpg') }}" alt="Produk Kuliner UMKM UMC" class="lp-callout-img">
                    </div>
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-2" style="color: #D32F2F;">
                            Ingin jajan atau pesan makanan di kantin UMC tanpa ribet mengantre saat jam istirahat kuliah?
                        </h4>
                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                            Jajanku hadir untuk mahasiswa, dosen, dan tenaga kependidikan Universitas Muhammadiyah Cirebon. Anda cukup melihat menu yang tersedia secara real-time, memasukkan produk dari satu UMKM pilihan ke keranjang, menentukan jam pengambilan, lalu membayar lewat QRIS atau Virtual Account. Saat pesanan berstatus <em>Siap Diambil</em>, Anda tinggal datang mengambilnya di lokasi toko!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PRODUK & LAYANAN UMKM UMC -->
    <section class="py-5" id="produk-umkm">
        <div class="container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-md-4">
                    <h4 class="fw-bold mb-0" style="color: #D32F2F;">Produk Unggulan<br>UMKM UMC</h4>
                </div>
                <div class="col-md-8">
                    <p class="text-muted small mb-0">
                        Tersedia {{ $stats['product_count'] }} pilihan produk dari berbagai kategori usaha — mulai dari makanan berat, kuliner khas Cirebon, minuman kopi kekinian, hingga camilan dan layanan mahasiswa.
                    </p>
                </div>
            </div>

            <div class="row g-3">
                @foreach($featuredProducts as $fp)
                    <div class="col-lg-3 col-md-6">
                        <div class="lp-product-card d-flex flex-column justify-content-between">
                            <div>
                                @if($fp->product_photo)
                                    <div class="rounded-3 overflow-hidden mb-3" style="background: #FEF2F2; height: 150px;">
                                        <img src="{{ asset('storage/' . $fp->product_photo) }}" alt="{{ $fp->product_name }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                @else
                                    <div class="rounded-3 p-3 mb-3" style="background: #FEF2F2;">
                                        <i class="bi bi-bag-heart-fill fs-1" style="color: #D32F2F;"></i>
                                    </div>
                                @endif
                                <span class="badge bg-white text-muted border small mb-2">{{ $fp->umkm ? $fp->umkm->business_name : 'UMKM UMC' }}</span>
                                <h6 class="fw-bold text-dark mb-1">{{ $fp->product_name }}</h6>
                                <p class="fw-bold mb-3" style="color: #D32F2F;">Rp {{ number_format($fp->price, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                @auth
                                    <a href="{{ route('buyer.umkm.detail', $fp->umkm_id) }}" class="btn btn-sm btn-umc w-100 rounded-2">
                                        Lihat di Toko
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-umc w-100 rounded-2">
                                        Login untuk Pesan
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. LAYANAN PENJUAL UMKM -->
    <section class="py-3">
        <div class="container">
            <div class="lp-callout-bar">
                <div class="row g-4 align-items-center">
                    <div class="col-md-7">
                        <h4 class="fw-bold mb-2" style="color: #D32F2F;">Layanan Mitra Penjual UMKM</h4>
                        <p class="text-muted small mb-3" style="line-height: 1.7;">
                            Pelaku usaha dan kantin di sekitar kampus UMC dapat mendaftar mandiri secara online. Setelah diverifikasi oleh admin, penjual memperoleh dashboard khusus untuk mengelola menu, stok, pesanan masuk, persetujuan pembatalan, hingga memantau pembagian dana transaksi (Split Payment).
                        </p>
                        <a href="{{ route('seller.register') }}" class="btn btn-umc btn-sm px-4 py-2 rounded-2 fw-bold text-uppercase">
                            Daftar Jadi Penjual
                        </a>
                    </div>
                    <div class="col-md-5 text-center">
                        <img src="{{ asset('images/umkm-seller.jpg') }}" alt="Mitra Penjual UMKM UMC" class="lp-callout-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. CARA PEMESANAN -->
    <section class="py-5" id="cara-pesan">
        <div class="container">
            <h4 class="fw-bold mb-4" style="color: #D32F2F;">Cara Pemesanan</h4>

            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">1. Login Pembeli</span>
                        <p class="text-muted small mb-0">Masuk terlebih dahulu menggunakan akun Google sebelum mulai memilih produk dan melakukan checkout.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">2. Pilih 1 UMKM</span>
                        <p class="text-muted small mb-0">Jelajahi katalog dan masukkan menu ke keranjang. Setiap checkout hanya berlaku untuk produk dari 1 toko UMKM.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">3. Atur Jam Ambil</span>
                        <p class="text-muted small mb-0">Tentukan waktu pengambilan di lokasi UMKM dan tuliskan catatan khusus untuk penjual bila diperlukan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">4. Pembayaran Digital</span>
                        <p class="text-muted small mb-0">Bayar melalui QRIS atau Virtual Account. Dana langsung dibagi otomatis antara UMKM dan biaya penanganan platform.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">5. Ambil di Lokasi</span>
                        <p class="text-muted small mb-0">Pantau status dari <em>Diproses</em> hingga <em>Siap Diambil</em>, lalu ambil pesanan langsung di toko UMKM.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="lp-step-card">
                        <span class="lp-step-label">6. Konfirmasi Selesai</span>
                        <p class="text-muted small mb-0">Setelah penjual menandai pesanan diserahkan, pembeli menekan tombol konfirmasi penerimaan produk.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. PERTANYAAN YANG SERING DITANYAKAN -->
    <section class="py-5 border-top" style="border-color: #F3F4F6 !important;" id="faq">
        <div class="container">
            <h4 class="fw-bold text-center mb-4" style="color: #D32F2F;">Pertanyaan Yang Sering Ditanyakan</h4>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Apakah pembeli harus login sebelum memesan?</div>
                        <p class="lp-faq-a">Ya, pembeli wajib login menggunakan akun Google (atau akun terdaftar) sebelum memasukkan barang ke keranjang dan melakukan checkout. Setelah login, tampilan dashboard sidebar otomatis aktif.</p>
                    </div>
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Bisakah menggabungkan produk dari beberapa UMKM?</div>
                        <p class="lp-faq-a">Tidak. Sesuai aturan bisnis, satu transaksi checkout hanya boleh berisi produk dari satu toko UMKM agar penyiapan dan pengambilan pesanan lebih terstruktur.</p>
                    </div>
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Apakah tersedia layanan kurir atau antar?</div>
                        <p class="lp-faq-a">Pada versi ini sistem belum menyediakan kurir. Pembeli mengambil produk secara langsung di lokasi toko UMKM sesuai jam pengambilan yang dipilih.</p>
                    </div>
                    <div class="lp-faq-item border-bottom-0">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Metode pembayaran apa saja yang didukung?</div>
                        <p class="lp-faq-a">Pembayaran dilakukan secara digital melalui payment gateway (QRIS Dinamis &amp; Virtual Account) yang mendukung pembagian dana (split payment).</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Apakah ada biaya penanganan transaksi?</div>
                        <p class="lp-faq-a">Ya, terdapat biaya penanganan platform yang ditetapkan oleh Admin UMC dan ditampilkan secara transparan pada rincian pembayaran sebelum Anda konfirmasi checkout.</p>
                    </div>
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Bagaimana cara mengajukan pembatalan pesanan?</div>
                        <p class="lp-faq-a">Pembeli dapat mengajukan pembatalan melalui halaman Detail Pesanan dengan mengisi alasan pembatalan. Penjual akan memeriksa dan menyetujui atau menolak pengajuan tersebut.</p>
                    </div>
                    <div class="lp-faq-item">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Bagaimana cara mendaftarkan usaha saya di UMKM UMC?</div>
                        <p class="lp-faq-a">Klik tombol <strong>Buka Toko / Daftar Penjual</strong>, lengkapi data pemilik, profil toko, dan dokumen pendukung. Akun akan aktif berjualan setelah disetujui oleh Admin UMC.</p>
                    </div>
                    <div class="lp-faq-item border-bottom-0">
                        <div class="lp-faq-q"><i class="bi bi-question-circle-fill me-2" style="color: #D32F2F;"></i> Bagaimana cara melihat menu dengan tampilan sidebar?</div>
                        <p class="lp-faq-a">Klik tombol <strong>Masuk</strong> atau coba <strong>Login Demo 1-Klik</strong>. Begitu berhasil masuk, navigasi otomatis berubah menjadi Sidebar Merah-Putih lengkap sesuai peran Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

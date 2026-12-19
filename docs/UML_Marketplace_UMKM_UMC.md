# DOKUMEN PERANCANGAN UML & ARSITEKTUR SISTEM
**Jajanku — Marketplace Digital UMKM Universitas Muhammadiyah Cirebon (UMC)**  
*Disusun berdasarkan PRD v2.1, SRS v2.0, dan implementasi aktual Laravel 8 + MySQL*

---

## 1. Use Case Diagram

```mermaid
flowchart LR
    Buyer(["Buyer / Pembeli"])
    Seller(["Seller / Penjual UMKM"])
    Admin(["Admin Kampus UMC"])
    Google(["Google OAuth"])
    PG(["Payment Gateway Split"])

    subgraph Sistem ["Marketplace Digital UMKM UMC"]
        UC1["UC-01 Login Google Pembeli"]
        UC2["UC-02 Lihat Katalog & Detail UMKM"]
        UC3["UC-03 Kelola Keranjang (Aturan 1 UMKM)"]
        UC4["UC-04 Checkout, Jam Ambil & Catatan"]
        UC5["UC-05 Pembayaran Digital & Split Payment"]
        UC6["UC-06 Lacak Status & Konfirmasi Diterima"]
        UC7["UC-07 Ajukan Pembatalan Pesanan"]

        UC8["UC-08 Registrasi Mandiri & Unggah Dokumen"]
        UC9["UC-09 Pantau Status Verifikasi Toko"]
        UC10["UC-10 Kelola Profil Toko & Produk"]
        UC11["UC-11 Terima / Tolak & Proses Pesanan"]
        UC12["UC-12 Tandai Pesanan Selesai Diserahkan"]
        UC13["UC-13 Setujui / Tolak Pembatalan"]
        UC14["UC-14 Laporan Penjualan (PDF / Excel)"]

        UC15["UC-15 Verifikasi Pendaftaran Penjual"]
        UC16["UC-16 Atur Biaya Penanganan Platform"]
        UC17["UC-17 Monitoring Transaksi & Split Payment"]
        UC18["UC-18 Monitoring Settlement & Refund"]
        UC19["UC-19 Laporan Sistem (PDF / Excel)"]
    end

    Buyer --> UC1
    Buyer --> UC2
    Buyer --> UC3
    Buyer --> UC4
    Buyer --> UC5
    Buyer --> UC6
    Buyer --> UC7

    UC1 -.-> Google
    UC5 -.-> PG

    Seller --> UC8
    Seller --> UC9
    Seller --> UC10
    Seller --> UC11
    Seller --> UC12
    Seller --> UC13
    Seller --> UC14

    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC19
    UC18 -.-> PG
```

---

## 2. Activity Diagram

### 2.1 Activity Diagram: Registrasi Mandiri Penjual & Verifikasi Admin

```mermaid
flowchart TD
    Start(["Mulai"]) --> A1["Penjual membuka halaman Daftar Penjual"]
    A1 --> A2["Isi data pemilik, info UMKM, & unggah dokumen"]
    A2 --> A3["Sistem simpan user status pending & registrasi"]
    A3 --> A4["Status: Menunggu Persetujuan"]
    A4 --> A5["Admin memeriksa detail pendaftaran & dokumen"]
    A5 --> D1{"Keputusan Admin"}
    D1 -- "Setujui" --> B1["Status Registrasi: Disetujui"]
    B1 --> B2["Aktifkan akun seller & buat profil UMKM"]
    B2 --> B3["Penjual masuk Dashboard Toko"]
    D1 -- "Perlu Perbaikan" --> C1["Status: Perlu Perbaikan & simpan catatan"]
    C1 --> C2["Penjual melihat catatan pada Status Verifikasi"]
    D1 -- "Tolak" --> E1["Status: Ditolak & simpan alasan"]
    B3 --> End(["Selesai"])
    C2 --> End
    E1 --> End
```

### 2.2 Activity Diagram: Pemesanan, Aturan 1 UMKM, Checkout & Split Payment

```mermaid
flowchart TD
    S(["Mulai"]) --> P1["Pengguna membuka Landing Page / Katalog"]
    P1 --> P2{"Sudah Login sebagai Buyer?"}
    P2 -- "Belum" --> P3["Arahkan ke Login / Google OAuth"]
    P3 --> P4["Tampilan berubah menjadi Sidebar Pembeli"]
    P2 -- "Sudah" --> P4
    P4 --> P5["Pilih UMKM & produk"]
    P5 --> P6{"Keranjang sudah berisi UMKM lain?"}
    P6 -- "Ya" --> P7["Tampilkan modal konfirmasi ganti keranjang"]
    P7 --> P8{"Setuju kosongkan keranjang lama?"}
    P8 -- "Tidak" --> P5
    P8 -- "Ya" --> P9["Ganti isi keranjang dengan UMKM baru"]
    P6 -- "Tidak" --> P9
    P9 --> P10["Buka halaman Checkout"]
    P10 --> P11["Pilih waktu pengambilan, catatan, & metode bayar"]
    P11 --> P12["Hitung Total = Subtotal + Biaya Penanganan Snapshot"]
    P12 --> P13["Simpan Order, OrderItem snapshot, Payment, & 2 PaymentDistribution"]
    P13 --> P14["Tampilkan Instruksi Pembayaran QRIS / VA"]
    P14 --> P15["Konfirmasi / Webhook Pembayaran Berhasil"]
    P15 --> P16["Status Order: Menunggu Konfirmasi Penjual"]
    P16 --> End(["Selesai"])
```

### 2.3 Activity Diagram: Siklus Pesanan, Konfirmasi Pembeli, Pembatalan & Refund

```mermaid
flowchart TD
    Start(["Pesanan Masuk ke Penjual"]) --> A1{"Keputusan Penjual"}
    A1 -- "Tolak" --> R1["Status: Ditolak, pulihkan stok"]
    R1 --> R2["Buat Refund otomatis"]
    A1 -- "Terima" --> B1["Status: Dikonfirmasi"]
    B1 --> B2{"Pembeli ajukan batal?"}
    B2 -- "Ya" --> C1["Status: Menunggu Persetujuan Pembatalan"]
    C1 --> C2{"Keputusan Penjual"}
    C2 -- "Setujui Batal" --> C3["Status: Dibatalkan, pulihkan stok & proses Refund"]
    C2 -- "Tolak Batal" --> B3["Kembali diproses: Sedang Diproses"]
    B2 -- "Tidak" --> B3["Penjual proses: Sedang Diproses"]
    B3 --> B4["Penjual tandai: Siap Diambil"]
    B4 --> B5["Pembeli ambil pesanan di lokasi UMKM"]
    B5 --> B6["Penjual klik Tandai Selesai Diserahkan"]
    B6 --> B7["Status: Menunggu Konfirmasi Pembeli"]
    B7 --> B8["Pembeli klik Konfirmasi Pesanan Diterima"]
    B8 --> B9["Status: Selesai & catat completed_at"]
    R2 --> End(["Selesai"])
    C3 --> End
    B9 --> End
```

---

## 3. Sequence Diagram

### 3.1 Sequence Diagram: Login Pembeli, Checkout & Split Payment

```mermaid
sequenceDiagram
    actor Buyer
    participant UI as Blade View
    participant Auth as AuthController
    participant Cart as CartController
    participant CO as CheckoutController
    participant DB as MySQL Database
    participant PG as Payment Gateway

    Buyer->>UI: Klik Masuk dengan Google
    UI->>Auth: POST /auth/google
    Auth->>DB: Cek / Buat User (role=buyer)
    DB-->>Auth: Data User
    Auth-->>UI: Redirect /katalog (Sidebar aktif)

    Buyer->>UI: Tambah produk ke keranjang
    UI->>Cart: POST /keranjang/tambah
    Cart->>DB: Validasi stok & aturan 1 UMKM
    DB-->>Cart: Keranjang diperbarui

    Buyer->>UI: Konfirmasi Checkout
    UI->>CO: POST /checkout
    CO->>DB: Ambil HandlingFeeSetting aktif
    CO->>DB: Simpan Order + OrderItem snapshot + potong stok
    CO->>DB: Simpan Payment + 2 PaymentDistribution (umkm & platform)
    CO-->>UI: Redirect ke halaman Pembayaran (QRIS / VA)

    Buyer->>UI: Selesaikan Pembayaran
    UI->>PG: Proses Pembayaran Digital
    PG-->>CO: Notifikasi / Simulasi Pembayaran Berhasil
    CO->>DB: Update Payment=Berhasil & Order=Menunggu Konfirmasi
    CO->>DB: Kirim Notification ke Seller
    CO-->>UI: Redirect ke Detail Pesanan
```

### 3.2 Sequence Diagram: Pemrosesan Pesanan Penjual & Konfirmasi Pembeli

```mermaid
sequenceDiagram
    actor Seller
    participant SUI as Dashboard Penjual
    participant SC as SellerDashboardController
    participant DB as MySQL Database
    participant BUI as Halaman Pesanan Pembeli
    participant OC as OrderController
    actor Buyer

    Seller->>SUI: Klik Terima Pesanan
    SUI->>SC: POST /penjual/pesanan/{id}/terima
    SC->>DB: Update status -> Dikonfirmasi + OrderStatusHistory
    SC->>DB: Kirim Notifikasi ke Buyer

    Seller->>SUI: Klik Mulai Proses -> Siap Diambil
    SUI->>SC: POST /penjual/pesanan/{id}/siap-diambil
    SC->>DB: Update status -> Siap Diambil + Notifikasi Buyer

    Buyer->>BUI: Datang mengambil produk di lokasi UMKM
    Seller->>SUI: Klik Tandai Selesai Diserahkan
    SUI->>SC: POST /penjual/pesanan/{id}/tandai-selesai
    SC->>DB: Update status -> Menunggu Konfirmasi Pembeli
    SC->>DB: Kirim Notifikasi konfirmasi ke Buyer

    Buyer->>BUI: Klik Konfirmasi Pesanan Diterima
    BUI->>OC: POST /pesanan-saya/{code}/konfirmasi-diterima
    OC->>DB: Update status -> Selesai & completed_at=now()
    OC->>DB: Catat OrderStatusHistory & Notifikasi ke Seller
    OC-->>BUI: Tampilkan status Selesai
```

### 3.3 Sequence Diagram: Pengajuan Pembatalan & Refund

```mermaid
sequenceDiagram
    actor Buyer
    participant OC as OrderController
    participant DB as MySQL Database
    participant SC as SellerDashboardController
    actor Seller

    Buyer->>OC: POST /pesanan-saya/{code}/ajukan-pembatalan
    OC->>DB: Validasi status diizinkan & alasan wajib
    OC->>DB: Update Order -> Menunggu Persetujuan Pembatalan
    OC->>DB: Buat CancellationRequest (pending) & Notifikasi Seller

    Seller->>SC: Tinjau Pengajuan Pembatalan
    alt Disetujui Penjual
        SC->>DB: Update Order -> Dibatalkan & CancellationRequest -> approved
        SC->>DB: Kembalikan stok produk
        SC->>DB: Update payment_status -> Refund Diproses & buat Refund
        SC->>DB: Notifikasi ke Buyer
    else Ditolak Penjual
        SC->>DB: Kembalikan Order -> Sedang Diproses & CancellationRequest -> rejected
        SC->>DB: Simpan seller_response & Notifikasi ke Buyer
    end
```

### 3.4 Sequence Diagram: Registrasi Penjual & Verifikasi Admin

```mermaid
sequenceDiagram
    actor Seller
    participant Auth as AuthController
    participant DB as MySQL Database
    participant Adm as AdminDashboardController
    actor Admin

    Seller->>Auth: POST /daftar-penjual
    Auth->>DB: Buat User (role=seller, status=pending)
    Auth->>DB: Buat SellerRegistration (Menunggu Persetujuan) & BusinessDocument
    Auth->>DB: Kirim Notifikasi ke semua Admin
    Auth-->>Seller: Tampilkan halaman Status Pendaftaran

    Admin->>Adm: GET /admin/verifikasi-penjual/{id}
    Adm->>DB: Ambil data pendaftaran & dokumen
    alt Disetujui
        Admin->>Adm: POST /admin/verifikasi-penjual/{id}/setujui
        Adm->>DB: Update Registration=Disetujui, User=active, buat record Umkm
        Adm->>DB: Kirim Notifikasi ke Seller
    else Perlu Perbaikan / Ditolak
        Admin->>Adm: POST /perbaikan atau /tolak
        Adm->>DB: Update status & simpan alasan + Notifikasi Seller
    end
```

---

## 4. State Machine Diagram

### 4.1 State Diagram: Status Pendaftaran Penjual

```mermaid
stateDiagram-v2
    [*] --> MenungguPersetujuan: Penjual kirim formulir
    MenungguPersetujuan --> Disetujui: Admin menyetujui & aktifkan toko
    MenungguPersetujuan --> PerluPerbaikan: Admin minta kelengkapan data
    PerluPerbaikan --> MenungguPersetujuan: Penjual perbaiki data
    MenungguPersetujuan --> Ditolak: Admin menolak pendaftaran
    Disetujui --> [*]
    Ditolak --> [*]
```

### 4.2 State Diagram: Status Pesanan

```mermaid
stateDiagram-v2
    [*] --> MenungguPembayaran: Checkout dibuat
    MenungguPembayaran --> MenungguKonfirmasi: Pembayaran berhasil
    MenungguKonfirmasi --> Dikonfirmasi: Penjual menerima
    MenungguKonfirmasi --> Ditolak: Penjual menolak (Refund)
    Dikonfirmasi --> SedangDiproses: Penjual mulai menyiapkan
    SedangDiproses --> SiapDiambil: Produk siap di lokasi
    SiapDiambil --> MenungguKonfirmasiPembeli: Penjual tandai selesai
    MenungguKonfirmasiPembeli --> Selesai: Pembeli konfirmasi diterima

    MenungguKonfirmasi --> MenungguPersetujuanPembatalan: Pembeli ajukan batal
    Dikonfirmasi --> MenungguPersetujuanPembatalan: Pembeli ajukan batal
    SedangDiproses --> MenungguPersetujuanPembatalan: Pembeli ajukan batal
    MenungguPersetujuanPembatalan --> Dibatalkan: Penjual setujui batal (Refund)
    MenungguPersetujuanPembatalan --> SedangDiproses: Penjual tolak batal

    Selesai --> [*]
    Ditolak --> [*]
    Dibatalkan --> [*]
```

---

## 5. Class Diagram (Model & Controller Laravel)

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +string phone
        +string account_status
        +string google_id
        +isBuyer() bool
        +isSeller() bool
        +isAdmin() bool
    }

    class SellerRegistration {
        +int id
        +int user_id
        +string owner_name
        +string business_name
        +string business_category
        +string registration_status
        +string rejection_reason
    }

    class BusinessDocument {
        +int id
        +int registration_id
        +string document_type
        +string document_file
        +string verification_status
    }

    class Umkm {
        +int id
        +int seller_id
        +string business_name
        +string category
        +string address
        +string operating_hours
        +string opening_status
        +string verification_status
    }

    class Product {
        +int id
        +int umkm_id
        +string product_name
        +decimal price
        +int stock
        +string category
        +string availability_status
    }

    class Cart {
        +int id
        +int buyer_id
        +int umkm_id
        +calculateSubtotal() float
    }

    class CartItem {
        +int id
        +int cart_id
        +int product_id
        +int quantity
        +getSubtotalAttribute() float
    }

    class HandlingFeeSetting {
        +int id
        +string fee_type
        +decimal fee_value
        +boolean is_active
        +getActiveFee()$ HandlingFeeSetting
        +calculateFee(subtotal) float
    }

    class Order {
        +int id
        +string order_code
        +int buyer_id
        +int umkm_id
        +decimal subtotal
        +decimal handling_fee
        +decimal total_amount
        +string order_status
        +string payment_status
        +string pickup_time
        +string buyer_note
    }

    class OrderItem {
        +int id
        +int order_id
        +int product_id
        +string product_name_snapshot
        +decimal price_snapshot
        +int quantity
        +decimal item_subtotal
    }

    class Payment {
        +int id
        +int order_id
        +string gateway_transaction_id
        +string payment_method
        +decimal payment_amount
        +string payment_status
        +datetime paid_at
    }

    class PaymentDistribution {
        +int id
        +int payment_id
        +string recipient_type
        +int recipient_id
        +decimal distribution_amount
        +string settlement_status
        +datetime settled_at
    }

    class Refund {
        +int id
        +int payment_id
        +int order_id
        +decimal refund_amount
        +string refund_reason
        +string refund_status
    }

    class CancellationRequest {
        +int id
        +int order_id
        +int requested_by
        +string cancellation_reason
        +string cancellation_status
        +string seller_response
    }

    class OrderStatusHistory {
        +int id
        +int order_id
        +string previous_status
        +string new_status
        +int changed_by
        +string note
    }

    class Notification {
        +int id
        +int user_id
        +string title
        +string message
        +string notification_type
        +boolean is_read
        +send()$ Notification
    }

    User "1" --> "0..*" SellerRegistration : mengajukan
    SellerRegistration "1" --> "1..*" BusinessDocument : melampirkan
    User "1" --> "0..1" Umkm : memiliki
    Umkm "1" --> "0..*" Product : menjual
    User "1" --> "0..1" Cart : memiliki
    Cart "1" --> "0..*" CartItem : berisi
    Product "1" --> "0..*" CartItem : dipilih
    User "1" --> "0..*" Order : memesan
    Umkm "1" --> "0..*" Order : menerima
    Order "1" --> "1..*" OrderItem : rincian
    Order "1" --> "0..1" Payment : dibayar
    Payment "1" --> "1..*" PaymentDistribution : dibagi
    Payment "1" --> "0..*" Refund : pengembalian
    Order "1" --> "0..*" CancellationRequest : pembatalan
    Order "1" --> "1..*" OrderStatusHistory : riwayat
    User "1" --> "0..*" Notification : menerima
```

---

## 6. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ seller_registrations : "user_id"
    seller_registrations ||--o{ business_documents : "registration_id"
    users ||--o| umkm : "seller_id"
    umkm ||--o{ products : "umkm_id"
    users ||--o| carts : "buyer_id"
    umkm ||--o{ carts : "umkm_id"
    carts ||--o{ cart_items : "cart_id"
    products ||--o{ cart_items : "product_id"
    users ||--o{ orders : "buyer_id"
    umkm ||--o{ orders : "umkm_id"
    orders ||--o{ order_items : "order_id"
    products ||--o{ order_items : "product_id"
    orders ||--o| payments : "order_id"
    payments ||--o{ payment_distributions : "payment_id"
    payments ||--o{ refunds : "payment_id"
    orders ||--o| refunds : "order_id"
    orders ||--o{ cancellation_requests : "order_id"
    orders ||--o{ order_status_histories : "order_id"
    payments ||--o{ payment_status_histories : "payment_id"
    payments ||--o{ payment_gateway_logs : "payment_id"
    users ||--o{ notifications : "user_id"
    users ||--o{ handling_fee_settings : "created_by"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role
        string phone
        enum account_status
        string google_id
    }
    umkm {
        bigint id PK
        bigint seller_id FK
        string business_name
        string category
        text address
        string operating_hours
        enum opening_status
        enum verification_status
    }
    products {
        bigint id PK
        bigint umkm_id FK
        string product_name
        decimal price
        int stock
        string category
        enum availability_status
    }
    orders {
        bigint id PK
        string order_code UK
        bigint buyer_id FK
        bigint umkm_id FK
        decimal subtotal
        decimal handling_fee
        string handling_fee_type
        decimal total_amount
        enum order_status
        enum payment_status
        string pickup_time
    }
    payments {
        bigint id PK
        bigint order_id FK
        string gateway_transaction_id UK
        string payment_method
        decimal payment_amount
        string payment_status
        datetime paid_at
    }
    payment_distributions {
        bigint id PK
        bigint payment_id FK
        enum recipient_type
        bigint recipient_id
        decimal distribution_amount
        enum settlement_status
        datetime settled_at
    }
```

---

## 7. Ringkasan Pemetaan Controller ke Fitur Sistem

| Controller | Lokasi File | Tanggung Jawab Utama |
| :--- | :--- | :--- |
| `AuthController` | `app/Http/Controllers/AuthController.php` | Login email/password, simulasi Google OAuth, registrasi mandiri penjual, halaman status pendaftaran, quick-login demo |
| `CatalogController` | `app/Http/Controllers/Buyer/CatalogController.php` | Landing page (`landing`), katalog & pencarian/filter UMKM (`index`), detail toko & produk (`umkmDetail`) |
| `CartController` | `app/Http/Controllers/Buyer/CartController.php` | Tambah, ubah jumlah, hapus, kosongkan keranjang, serta validasi aturan **1 UMKM per checkout** |
| `CheckoutController` | `app/Http/Controllers/Buyer/CheckoutController.php` | Perhitungan biaya penanganan snapshot, pembuatan order, alokasi split payment, instruksi QRIS/VA & simulasi sukses |
| `OrderController` | `app/Http/Controllers/Buyer/OrderController.php` | Riwayat pesanan pembeli, detail & timeline status, pengajuan pembatalan, konfirmasi penerimaan barang |
| `SellerDashboardController` | `app/Http/Controllers/Seller/SellerDashboardController.php` | Dashboard toko, terima/tolak/proses/siap diambil/tandai selesai, keputusan pembatalan & refund, CRUD produk, laporan penjualan & ekspor PDF/Excel |
| `AdminDashboardController` | `app/Http/Controllers/Admin/AdminDashboardController.php` | Dashboard admin, verifikasi pendaftaran penjual, daftar UMKM & transaksi, pengaturan biaya penanganan, monitoring split payment/settlement/refund, laporan sistem & ekspor PDF/Excel |

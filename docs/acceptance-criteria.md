# Acceptance Criteria Sprint 2 - Jajanku

## SB-02 Keranjang, aturan 1 UMKM (T-02)
- Given keranjang berisi produk dari UMKM A
- When pembeli menambahkan produk dari UMKM B
- Then muncul modal konfirmasi ganti keranjang

## SB-03 Checkout dan split payment (T-03)
- Given keranjang valid dari satu UMKM
- When pembeli melakukan checkout
- Then order, payment, dan 2 distribusi terbentuk
- And total = subtotal + biaya penanganan

## SB-04 Penjual menolak pesanan (T-04)
- Given ada pesanan masuk untuk penjual
- When penjual menolak pesanan
- Then stok pulih dan refund diproses otomatis

## SB-04 Pembatalan pesanan (T-05)
- Given pesanan berstatus Menunggu Konfirmasi, Dikonfirmasi, atau Sedang Diproses
- And pembeli sudah mengajukan pembatalan
- When penjual menyetujui pembatalan
- Then status menjadi Dibatalkan dan refund diproses

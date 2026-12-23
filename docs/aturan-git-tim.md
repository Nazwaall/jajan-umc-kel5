# Aturan Git Workflow & Definition of Done (Kelompok 5 TI23B)

Dokumen ini menjadi panduan kolaborasi tim pada repositori `Nazwaall/jajan-umc-kel5` selama Sprint 2 proyek **Jajanku**.

## Aturan Git Workflow
1. **Dilarang push langsung ke branch `main`**: semua perubahan wajib dikerjakan di branch terpisah.
2. **Penamaan branch**:
   - Fitur baru: `feat/nama-fitur`
   - Perbaikan bug: `fix/nama-bug`
   - Dokumentasi: `docs/nama-dokumen`
3. **Pesan commit jelas dan terstruktur**: gunakan awalan seperti `feat:`, `fix:`, `docs:`, atau `test:`.
4. **Pull Request (PR)**:
   - Setiap branch yang selesai diajukan lewat PR ke `main`.
   - WIP limit: maksimal **2 PR aktif per orang** agar review tidak menumpuk.
   - PR wajib direview minimal **1 anggota tim** sebelum di-merge.
5. **Keamanan file**: pastikan `.env` dan folder `/vendor` tidak pernah ikut ter-push (cek dengan `.gitignore` atau `git ls-files`).

## Definition of Done (DoD)
Sebuah item Sprint Backlog dinyatakan **Done** jika:
1. Perubahan di-merge ke `main` lewat Pull Request.
2. Direview minimal 1 anggota tim.
3. Skenario `T-xx` terkait lulus dan `php artisan test` tidak merah.
4. `README.md` atau dokumentasi di `docs/` diperbarui (bila relevan).
5. File `.env` tidak ada di repositori.
6. Aplikasi berjalan normal dengan `php artisan migrate --seed`.

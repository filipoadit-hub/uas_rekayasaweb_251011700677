# AsetKampus — Sistem Inventaris & Peminjaman Aset

Aplikasi web berbasis **Laravel 12** untuk pengelolaan inventaris aset kampus, pengajuan dan persetujuan peminjaman multi-role, pencatatan otomatis riwayat perawatan saat perubahan kondisi aset, serta layanan RESTful API terproteksi Laravel Sanctum.

## Identitas Mahasiswa
- **Nama:** Filipo Aditia Sudar
- **NIM:** 251011700677 (Digit terakhir: **7** — Tema: *Inventaris & Peminjaman Aset*)
- **Kelas:** 03SIFE005 — Sistem Informasi, Universitas Pamulang
- **Mata Kuliah:** Rekayasa Web

## Fitur Utama & Aturan Bisnis
1. **Autentikasi & Multi-Role (`admin` & `peminjam`):** Pembatasan hak akses via `RoleMiddleware`, Laravel Gates, serta *rate limiting* (throttle) pada percobaan login.
2. **CRUD Inventaris Aset & Storage:** Pencarian multi-kolom, filter kategori/status, pagination, validasi *Form Request* berbahasa Indonesia, serta unggah foto aset dengan penghapusan otomatis berkas lama saat diperbarui atau dihapus.
3. **Transaksi Peminjaman (`DB::transaction`):**
   - Aset berstatus `dipinjam`, `rusak`, atau `perawatan` ditolak saat diajukan peminjaman.
   - Persetujuan Admin otomatis mengubah status aset menjadi `dipinjam`.
   - Pengembalian aset dengan perubahan kondisi otomatis mencatat baris baru pada tabel `perawatan`.
4. **RESTful API `/api/v1` (Laravel Sanctum):** Endpoint JSON terstandar (`API Resource`) dilengkapi integrasi `fetch()` asinkron pada Dashboard Peminjam.

## Akun Uji Default (Seeder)
| Role | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Admin Sarpras** | `admin@asetkampus.test` | `password123` |
| **Peminjam** | `filipo@asetkampus.test` | `password123` |

## Cara Instalasi Lokal
```bash
git clone [https://github.com/filipoadit-hub/uas_rekayasaweb_251011700677.git](https://github.com/filipoadit-hub/uas_rekayasaweb_251011700677.git)
cd uas_rekayasaweb_251011700677
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan DB_DATABASE=uas_rekayasaweb_251011700677 pada file .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
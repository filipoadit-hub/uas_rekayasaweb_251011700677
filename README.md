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
```

## Bug yang Pernah Saya Temui dan Cara Mengatasinya

Selama mengerjakan aplikasi ini, saya sempat menemui beberapa kendala. Berikut penyebab dan cara saya memperbaikinya.

| Bug yang Saya Temui | Penyebab | Cara Saya Mengatasinya |
| --- | --- | --- |
| `500 Internal Server Error` saat deploy ke InfinityFree | Pengaturan database belum sesuai dan folder `vendor` sulit diunggah karena batas ukuran. | Saya menyesuaikan pengaturan database di `.env`, lalu mengunggah `vendor` sebagai ZIP dan mengekstraknya di server. |
| `AsetApiController` tidak ditemukan di hosting | Huruf besar-kecil pada nama folder dan namespace berbeda. Linux membedakan huruf besar-kecil. | Saya menyamakan nama folder dan namespace controller. |
| Tidak bisa terhubung ke database lokal | Pengaturan `.env` lokal masih memakai konfigurasi database hosting. | Saya mengembalikan pengaturan database lokal dan membersihkan cache konfigurasi. |
| Relasi model bermasalah dan class terduplikasi | Relasi Eloquent belum lengkap dan ada deklarasi class ganda di `AuthController`. | Saya melengkapi relasi model dan menghapus deklarasi class yang duplikat. |
| `ExampleTest.php` gagal saat menjalankan `php artisan test` | Tes bawaan belum sesuai dengan halaman awal yang mengarahkan pengguna ke login. | Saya menyesuaikan tes agar memeriksa pengalihan ke `/login`. |
| `500 Internal Server Error` saat mencoba API di Postman | Koneksi database atau cache konfigurasi bermasalah, atau Sanctum belum terpasang dengan benar. | Saya memeriksa database, membersihkan cache konfigurasi, dan memastikan `HasApiTokens` digunakan. |
| `405 Method Not Allowed`, `404 Not Found`, atau `422` di Postman | Method, alamat endpoint, atau isi request tidak sesuai. | Saya mencocokkan method dan endpoint dengan route, lalu memperbaiki payload sesuai validasi. |
| Request Postman ke InfinityFree terblokir | Proteksi anti-bot hosting menahan request dari Postman. | Saya mencoba menyalin cookie `__test` dari browser atau menguji API di server lokal. |
| `fatal: pathspec 'git' did not match any files` | Saya menggabungkan perintah Git dengan tanda koma. | Saya menjalankan `git add`, `git commit`, dan `git push` sebagai perintah terpisah. |
| Peringatan `4 secrets detected` pada koleksi Postman | Token Sanctum masih tersimpan langsung di file koleksi. | Saya mengganti token dengan placeholder `{{token}}` sebelum mengunggah koleksi ke GitHub. |

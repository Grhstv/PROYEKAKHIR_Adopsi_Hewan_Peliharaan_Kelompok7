# PetHaven - Platform Adopsi Hewan Peliharaan

PetHaven adalah aplikasi web untuk mempertemukan hewan yang membutuhkan rumah dengan calon adopter. Aplikasi ini menyediakan katalog hewan, pengajuan adopsi, penitipan hewan, serta fitur pengelolaan untuk adopter, rescuer, petugas, dan admin.

## Fitur

- Jelajahi katalog dan detail hewan yang tersedia untuk diadopsi.
- Daftar, masuk, simpan hewan favorit, dan ajukan adopsi.
- Pantau status dan riwayat pengajuan adopsi.
- Ajukan penitipan hewan atau pendaftaran sebagai rescuer.
- Kelola data hewan dan pengajuan sesuai peran pengguna.
- Admin dan petugas dapat mengelola pengajuan, penitipan, evaluasi, pengguna, serta laporan.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Git

## Instalasi Lokal

Contoh perintah berikut menggunakan PowerShell dan SQLite, sesuai konfigurasi bawaan proyek.

1. Klon repositori dan masuk ke direktori proyek:

   ```powershell
   git clone https://github.com/Grhstv/PROYEKAKHIR_Adopsi_Hewan_Peliharaan_Kelompok7.git
   cd PROYEKAKHIR_Adopsi_Hewan_Peliharaan_Kelompok7
   ```

2. Pasang dependensi PHP, lalu siapkan konfigurasi aplikasi:

   ```powershell
   composer install
   if (!(Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

3. Buat berkas database SQLite, jalankan migrasi dan seeder, lalu bangun aset frontend:

   ```powershell
   php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
   php artisan migrate --seed
   npm install
   npm run build
   ```

4. Jalankan server pengembangan:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

Secara bawaan, aplikasi memakai SQLite dan mail driver `log`. Untuk memakai database lain atau mengaktifkan pengiriman OTP melalui email, sesuaikan nilai terkait di `.env` dengan konfigurasi lingkungan Anda. Seeder menyediakan data awal untuk pengembangan; untuk lingkungan produksi, jangan gunakan akun atau data seed sebagai konfigurasi produksi.

## Alur Penggunaan

1. Pengunjung membuka katalog untuk melihat daftar hewan dan detailnya.
2. Calon adopter membuat akun atau masuk, lalu melengkapi profil jika diminta.
3. Adopter memilih hewan, mengirim pengajuan adopsi, kemudian memantau statusnya melalui riwayat pengajuan.
4. Adopter dapat menyimpan hewan sebagai favorit atau mengajukan penitipan melalui menu yang tersedia.
5. Pemilik shelter atau calon rescuer dapat mengajukan pendaftaran rescuer. Setelah disetujui, rescuer dapat mengelola hewan dan meninjau pengajuan untuk hewan yang dikelolanya.
6. Petugas dan admin memproses pengajuan serta penitipan dan menggunakan fitur pengelolaan lain sesuai hak akses masing-masing.

## Hosting

Aplikasi yang telah di-deploy dapat diakses melalui [PetHaven di Vercel](https://proyekakhiradopsihewankelompok7.vercel.app/).

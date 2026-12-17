# Website Desa Singajaya

Website profil dan layanan informasi Desa Singajaya. Aplikasi dibuat dengan
Laravel 13, PHP 8.3+, SQLite/MySQL, Vite, dan Tailwind CSS 4.

## Menjalankan di komputer lokal

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.
2. Siapkan dependency dan database:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   npm install
   ```

   Untuk SQLite, pastikan file `database/database.sqlite` tersedia.
3. Jalankan aplikasi:

   ```bash
   composer run dev
   ```

   Perintah ini menjalankan server Laravel, queue listener, dan Vite.
   Buka alamat yang ditampilkan oleh `php artisan serve` (biasanya
   `http://127.0.0.1:8000`).

### Akun administrator

Buat atau reset akun administrator melalui:

```bash
php artisan admin:create
```

Masukkan nama dan email saat diminta. Password tidak ditampilkan dan harus
minimal 12 karakter. Jangan menyimpan password atau file `.env` di repository.

## Fitur saat ini

### Halaman publik

- Beranda dengan sambutan kepala desa, ringkasan informasi, dan peta lokasi.
- Berita: daftar berita dan halaman detail.
- Galeri: daftar foto, pencarian, dan pagination.
- Profil Desa: sejarah, visi-misi, wilayah, demografi, potensi, serta sarana dan
  prasarana.
- Kontak dengan alamat, telepon, email, dan tautan peta.
- Navigasi bagian Profil Desa disembunyikan saat lebar layar 900 px atau kurang.

### Area administrator

Masuk melalui `/login`. Akun dengan hak administrator dapat mengelola pengguna,
berita, galeri, dan data profil desa. Halaman admin berada di `/admin`.

Agenda dan pengumuman tidak ditampilkan di navigasi atau route saat ini.
Struktur data lama untuk modul tersebut masih dipertahankan di database; hapus
setelah dipastikan tidak ada data yang perlu disimpan.

## Sumber dan kelengkapan data

Data profil desa diperbarui berdasarkan dokumen **Profil Desa Singajaya 2026**.
Jam pelayanan tidak dicantumkan dalam dokumen tersebut dan dibiarkan kosong
agar informasi tidak dikarang. Konten berita dan foto galeri perlu diisi dengan
bahan resmi melalui dashboard administrator.

## Validasi

Jalankan tes backend:

```bash
composer test
```

Bangun aset frontend untuk produksi:

```bash
npm run build
```

## Catatan progres

Catatan terbaru diletakkan di atas. Tambahkan entri baru di bagian ini setiap
ada fitur, perbaikan, atau pekerjaan lanjutan agar progres proyek tetap tercatat.

### 17 Desember 2026

- Menyesuaikan navigasi bagian Profil Desa agar tidak berpindah ke atas pada
  layout satu kolom; navigasi disembunyikan pada layar 900 px atau lebih kecil.
- Memperbarui README agar sesuai dengan fitur dan cara menjalankan aplikasi.
- Validasi terakhir: tes halaman profil lulus (4 tes, 40 assertions), build Vite
  berhasil, dan `git diff --check` bersih.

### 16 Desember 2026

- Memasukkan data profil, kontak, statistik, visi-misi, dan wilayah dari dokumen
  profil desa 2026.
- Menambahkan pencarian galeri dan memperbarui informasi kontak di footer.
- Menghapus halaman Wilayah terpisah; informasi wilayah tersedia di Profil Desa.
- Menonaktifkan halaman dan menu Agenda/Pengumuman, tanpa menghapus struktur
  data lama.
- Merapikan halaman publik dan memperbaiki tampilan peta, berita kosong, serta
  jarak bagian sambutan di beranda.

## Struktur utama

```text
app/Http/Controllers/   Controller publik dan administrator
app/Models/             Model Eloquent
database/migrations/    Perubahan skema database
resources/views/        Halaman publik dan administrator
routes/web.php          Route aplikasi
tests/                  Tes fitur dan unit
```

## Pekerjaan lanjutan

- Masukkan berita dan foto galeri resmi melalui dashboard.
- Konfirmasi jam pelayanan dan informasi profil yang masih kosong dengan
  pemerintah desa.
- Uji tampilan pada perangkat ponsel dan desktop sebelum deployment.
- Tinjau migrasi dan tabel Agenda/Pengumuman lama sebelum menghapusnya.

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

Panel administrator tersedia di `/admin`. Jika sudah masuk sebagai
administrator, akun tambahan dapat dibuat melalui menu **Akun Administrator**.
Untuk membuat akun dari terminal, gunakan perintah:

```bash
php artisan admin:create
```

Masukkan nama dan email saat diminta. Password tidak ditampilkan dan harus
minimal 12 karakter. Jika email sudah terdaftar, perintah ini akan memperbarui
nama, password, dan role akun tersebut menjadi admin. Pastikan itu memang
disengaja. Jangan menyimpan password atau file `.env` di repository.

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

Panel admin menggunakan Filament dan tersedia di `/admin`. Hanya pengguna
dengan role `admin` yang dapat mengakses panel. Menu **Berita** mengelola judul,
slug, ringkasan, isi, foto, status, dan jadwal publikasi. Menu **Galeri**
mengelola foto, deskripsi, status tayang, dan urutan. Menu **Pemerintahan**
mengelola struktur perangkat desa dan foto setiap perangkat. Dashboard
menampilkan log hingga 10 aktivitas terbaru, termasuk penambahan, perubahan,
dan penghapusan berita atau foto galeri, perubahan profil desa, serta
pembuatan akun administrator. Log menyimpan nama bidang yang diubah tanpa
merekam nilai lama/baru atau password. Menu **Profil Desa** mengelola setiap
potensi sebagai kartu terpisah dengan nama, deskripsi, dan foto yang dapat
ditambah, diubah, dihapus, serta diurutkan.

Agenda dan pengumuman tidak ditampilkan di navigasi atau route saat ini.
Struktur data lama untuk modul tersebut masih dipertahankan di database; hapus
setelah dipastikan tidak ada data yang perlu disimpan.

## Sumber dan kelengkapan data

Data profil desa diperbarui berdasarkan dokumen **Profil Desa Singajaya 2026**.
Jam pelayanan tidak dicantumkan dalam dokumen tersebut dan dibiarkan kosong
agar informasi tidak dikarang. Berita dan foto perlu diisi dengan bahan resmi
melalui panel administrator.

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

### 20 Desember 2026
- Menampilkan sambutan saja di dashboard Filament; nama, label Administrator,
  dan tombol Keluar ada di bagian bawah sidebar.
- Menampilkan ringkasan berita aktif/draf dan foto galeri tayang/draf pada
  dashboard admin, konten terbaru, serta pintasan untuk menambah berita dan
  foto galeri.
- Menambahkan pengelolaan Galeri di Filament: unggah foto, deskripsi, status
  tayang, pencarian, filter, pengurutan, dan penghapusan foto.
- Foto galeri besar diperkecil otomatis dan foto di halaman publik dimuat secara
  lazy.
- Menambahkan pengelolaan berita di Filament: membuat, mengubah, mencari,
  memfilter status, menjadwalkan publikasi, dan menghapus berita beserta foto.
- Penulis otomatis menggunakan akun administrator yang membuat berita.
- Menambahkan halaman admin **Pemerintahan** untuk mengelola struktur perangkat
  desa.
- Sekretaris Desa, sekretariat, pelaksana teknis beserta pendukungnya, dan kepala
  dusun dapat ditambah, diubah, diurutkan, atau dihapus melalui Filament. Setiap
  perangkat dapat diberi foto, bukan inisial.
- Data struktur pemerintahan disimpan pada profil desa dan ditampilkan otomatis
  pada halaman publik `/pemerintahan-desa`.

### 18 Desember 2026
- Menghapus panel admin lama untuk persiapan membangun ulang dengan Filament.
  Migration, model, database SQLite, dan data profil desa tetap dipertahankan.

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
app/Http/Controllers/   Controller publik
app/Models/             Model Eloquent
database/migrations/    Perubahan skema database
resources/views/        Halaman publik
routes/web.php          Route aplikasi
tests/                  Tes fitur dan unit
```

## Pekerjaan lanjutan

- Siapkan MySQL dan pindahkan data SQLite jika diperlukan.
- Isi berita dan galeri dengan dokumentasi resmi desa.
- Konfirmasi jam pelayanan dan informasi profil yang masih kosong dengan
  pemerintah desa.
- Uji tampilan pada perangkat ponsel dan desktop sebelum deployment.
- Tinjau migrasi dan tabel Agenda/Pengumuman lama sebelum menghapusnya.
# LaundryFlow – Sistem Manajemen Laundry

LaundryFlow adalah aplikasi web sederhana untuk membantu pengelolaan operasional usaha laundry. Aplikasi ini dibuat sebagai tugas praktikum Modul 11 mata kuliah Desain dan Pemrograman Berbasis Objek (DPBO) dengan menerapkan arsitektur **Model–View–ViewModel (MVVM)** menggunakan PHP Native dan MySQL.

Aplikasi menyediakan pengelolaan data layanan laundry, pelanggan, pesanan, dan pembayaran. Setiap tabel memiliki fitur **Create, Read, Update, dan Delete (CRUD)**.

## Janji
Saya Adinda Fildzah Hasya dengan nim 2501218 mengerjakan tp 10 dalam mata kuliah desain dan pemrograman berorientasi objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## 1. Teknologi yang Digunakan

- **PHP Native** – bahasa pemrograman sisi server.
- **MySQL/MariaDB** – sistem manajemen basis data.
- **PDO** – koneksi database dan prepared statements.
- **HTML** – template tampilan pada folder `Views/`.
- **CSS** – ditulis langsung di dalam tag `<style>` pada `Views/layout.html`.
- **phpMyAdmin** – alat untuk mengimpor dan mengelola database.

## 2. Fitur Aplikasi

### Layanan

Mengelola jenis layanan laundry, meliputi nama layanan, harga per kilogram, estimasi pengerjaan, dan deskripsi. Tersedia fitur tambah, tampil, ubah, dan hapus.

### Pelanggan

Mengelola informasi pelanggan, meliputi nama, kontak, dan alamat. Tersedia fitur tambah, tampil, ubah, dan hapus.

### Pesanan

Mengelola pesanan laundry dengan memilih pelanggan dan layanan, memasukkan berat pakaian, tanggal selesai, serta status pengerjaan. Total biaya dihitung berdasarkan berat laundry dikalikan harga layanan per kilogram. Tersedia fitur tambah, tampil, ubah, dan hapus.

Status pesanan yang digunakan:

- Diterima
- Diproses
- Siap Diambil
- Selesai
- Dibatalkan

### Pembayaran

Mengelola pembayaran berdasarkan pesanan, jumlah pembayaran, dan metode pembayaran. Status pembayaran ditentukan berdasarkan jumlah yang dibayarkan dibandingkan dengan total biaya pesanan. Tersedia fitur tambah, tampil, ubah, dan hapus.

Metode pembayaran yang tersedia:

- Tunai
- Transfer
- QRIS
- E-Wallet

Satu pesanan hanya dapat memiliki satu catatan pembayaran.

## 3. Struktur Database

Nama database: **`laundry_db`**

Database terdiri dari empat tabel:

| Tabel | Fungsi | Atribut utama |
|---|---|---|
| `layanan` | Menyimpan jenis layanan laundry | `id_layanan`, `nama_layanan`, `harga_per_kg`, `estimasi_hari`, `deskripsi` |
| `pelanggan` | Menyimpan data pelanggan | `id_pelanggan`, `nama_pelanggan`, `kontak`, `alamat` |
| `pesanan` | Menyimpan transaksi pesanan laundry | `id_pesanan`, `id_layanan`, `id_pelanggan`, `berat_kg`, `tanggal_masuk`, `tanggal_selesai`, `status_pesanan`, `harga_per_kg`, `total_biaya` |
| `pembayaran` | Menyimpan data pembayaran pesanan | `id_pembayaran`, `id_pesanan`, `tanggal_pembayaran`, `jumlah_bayar`, `metode_pembayaran`, `status_pembayaran` |

### Relasi Antar Tabel

1. **Layanan – Pesanan:** satu layanan dapat digunakan pada banyak pesanan. `pesanan.id_layanan` merupakan Foreign Key yang mengacu ke `layanan.id_layanan` (1:N).
2. **Pelanggan – Pesanan:** satu pelanggan dapat memiliki banyak pesanan. `pesanan.id_pelanggan` merupakan Foreign Key yang mengacu ke `pelanggan.id_pelanggan` (1:N).
3. **Pesanan – Pembayaran:** satu pesanan memiliki maksimal satu catatan pembayaran. `pembayaran.id_pesanan` merupakan Foreign Key yang mengacu ke `pesanan.id_pesanan` dan diberi batasan UNIQUE (1:0..1).

Relasi menggunakan InnoDB dan aturan `ON DELETE CASCADE`. Karena itu, penghapusan layanan atau pelanggan dapat ikut menghapus pesanan yang terhubung. Penghapusan pesanan juga dapat menghapus catatan pembayaran terkait. Periksa data relasi sebelum melakukan penghapusan.

## 4. Struktur Folder Proyek

```text
LaundryFlow/
│
├── project/
│   │
│   ├── config/
│   │   └── database.php
│   │
│   ├── database/
│   │   └── laundry.sql
│   │
│   ├── Models/
│   │   ├── LayananModel.php
│   │   ├── PelangganModel.php
│   │   ├── PesananModel.php
│   │   └── PembayaranModel.php
│   │
│   ├── ViewModels/
│   │   ├── LayananViewModel.php
│   │   ├── PelangganViewModel.php
│   │   ├── PesananViewModel.php
│   │   └── PembayaranViewModel.php
│   │
│   ├── Views/
│   │   ├── layout.html
│   │   ├── layanan_list.html
│   │   ├── layanan_form.html
│   │   ├── pelanggan_list.html
│   │   ├── pelanggan_form.html
│   │   ├── pesanan_list.html
│   │   ├── pesanan_form.html
│   │   ├── pembayaran_list.html
│   │   └── pembayaran_form.html
│   │
│   ├── assets/
│   │   └── background.png
│   │
│   └── index.php
│
├── dokumentasi/
│   └── screen recording
│


└── README.md
```

## 5. Penerapan Arsitektur MVVM

Struktur aplikasi dipisahkan menjadi tiga komponen utama:

### Model

Folder `Models/` berisi class yang berinteraksi langsung dengan database. Setiap tabel dikelola oleh satu class Model:

- `LayananModel.php`
- `PelangganModel.php`
- `PesananModel.php`
- `PembayaranModel.php`

Model menjalankan query untuk mengambil, menambahkan, mengubah, dan menghapus data. Query yang menerima input menggunakan PDO prepared statements.

### ViewModel

Folder `ViewModels/` berisi class penghubung antara Model dan View:

- `LayananViewModel.php`
- `PelangganViewModel.php`
- `PesananViewModel.php`
- `PembayaranViewModel.php`

ViewModel menyiapkan data untuk ditampilkan, memvalidasi input, membentuk baris tabel dan pilihan pada formulir, serta meneruskan operasi CRUD kepada Model.

Pengikatan data dilakukan dengan membaca template menggunakan `file_get_contents()` dan mengganti placeholder menggunakan `str_replace()`. Nilai dinamis yang ditampilkan sebagai teks diamankan menggunakan `htmlspecialchars()`.

### View

Folder `Views/` berisi template HTML murni dengan ekstensi `.html`. File View tidak berisi tag PHP. Placeholder seperti `{{ROWS}}`, `{{FORM_TITLE}}`, dan `{{CONTENT}}` diisi oleh ViewModel atau entry point aplikasi.

CSS ditulis langsung di dalam tag `<style>` pada `Views/layout.html`, sehingga tidak menggunakan file CSS terpisah.

### Entry Point dan Router

File `project/index.php` menjadi pintu masuk aplikasi. File ini memuat konfigurasi database, Model, dan ViewModel; membaca parameter `entity` dan `action`; menangani request; lalu memasukkan konten hasil ViewModel ke dalam `Views/layout.html`.

<<<<<<< HEAD
## 6. Dokumentasi

<video controls src="DokumentasiTP10.mp4" title="Title"></video>
=======
## 11. Dokumentasi

>>>>>>> e3335f91f7543c25bfce6fd55f5d65667c84f1c2

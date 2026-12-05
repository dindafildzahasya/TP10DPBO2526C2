# LaundryFlow – Sistem Manajemen Laundry

LaundryFlow adalah aplikasi web sederhana untuk membantu pengelolaan operasional usaha laundry. Aplikasi ini dibuat sebagai tugas praktikum Modul 11 mata kuliah Desain dan Pemrograman Berbasis Objek (DPBO) dengan menerapkan arsitektur **Model–View–ViewModel (MVVM)** menggunakan PHP Native dan MySQL.

Aplikasi menyediakan pengelolaan data layanan laundry, pelanggan, pesanan, dan pembayaran. Setiap tabel memiliki fitur **Create, Read, Update, dan Delete (CRUD)**.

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

## 3. Persyaratan Sistem

Sebelum menjalankan aplikasi, siapkan:

- Web server lokal seperti XAMPP atau Laragon.
- PHP versi 8.0 atau lebih baru.
- MySQL atau MariaDB.
- Ekstensi PDO MySQL aktif pada PHP.
- Ekstensi `mbstring` aktif pada PHP (digunakan untuk validasi panjang teks pelanggan).
- Browser web.

## 4. Cara Instalasi dan Menjalankan Aplikasi

1. Unduh atau clone repository LaundryFlow.
2. Letakkan folder proyek pada direktori web server lokal. Contoh:
   - XAMPP: `C:\xampp\htdocs\LaundryFlow`
   - Laragon: `C:\laragon\www\LaundryFlow`
3. Jalankan Apache dan MySQL dari XAMPP atau Laragon.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, lalu pilih file `project/database/laundry.sql`.
6. Jalankan proses import. File SQL akan membuat database bernama `laundry_db`, empat tabel, relasi, dan data awal.
7. Buka file `project/config/database.php`. Sesuaikan host, nama database, username, dan password MySQL dengan konfigurasi lokal.
8. Buka aplikasi melalui browser. Jika folder diletakkan di `htdocs/LaundryFlow`, alamatnya:

   `http://localhost/LaundryFlow/project/index.php`

Aplikasi secara default menampilkan halaman daftar layanan. Gunakan navigasi pada bagian atas halaman untuk membuka menu Layanan, Pelanggan, Pesanan, dan Pembayaran.

**Catatan import database:** file SQL menyertakan data contoh dengan ID yang telah ditentukan. Lakukan import satu kali pada database baru. Jika database sudah berisi data, hindari mengimpor file yang sama berulang kali karena dapat menyebabkan duplikasi atau konflik Primary Key.

## 5. Konfigurasi Database

Konfigurasi koneksi database berada pada:

`project/config/database.php`

Pengaturan default:

```php
$host = 'localhost';
$database = 'laundry_db';
$username = 'root';
$password = '';
```

Ubah nilai tersebut apabila konfigurasi MySQL pada komputer berbeda dari pengaturan default.

## 6. Struktur Database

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

## 7. Struktur Folder Proyek

```text
LaundryFlow/
├── project/
│   ├── config/
│   │   └── database.php
│   ├── database/
│   │   └── laundry.sql
│   ├── Models/
│   │   ├── LayananModel.php
│   │   ├── PelangganModel.php
│   │   ├── PesananModel.php
│   │   └── PembayaranModel.php
│   ├── ViewModels/
│   │   ├── LayananViewModel.php
│   │   ├── PelangganViewModel.php
│   │   ├── PesananViewModel.php
│   │   └── PembayaranViewModel.php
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
│   └── index.php
├── dokumentasi/
│   └── screen recording pengerjaan/demonstrasi aplikasi
└── README.md
```

## 8. Penerapan Arsitektur MVVM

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

## 9. Routing Aplikasi

Halaman utama menggunakan parameter `entity` dan `action` pada URL.

| Halaman | Contoh URL |
|---|---|
| Daftar layanan | `index.php?entity=layanan&action=list` |
| Tambah layanan | `index.php?entity=layanan&action=add` |
| Edit layanan | `index.php?entity=layanan&action=edit&id=1` |
| Daftar pelanggan | `index.php?entity=pelanggan&action=list` |
| Tambah pelanggan | `index.php?entity=pelanggan&action=add` |
| Edit pelanggan | `index.php?entity=pelanggan&action=edit&id=1` |
| Daftar pesanan | `index.php?entity=pesanan&action=list` |
| Tambah pesanan | `index.php?entity=pesanan&action=add` |
| Edit pesanan | `index.php?entity=pesanan&action=edit&id=1` |
| Daftar pembayaran | `index.php?entity=pembayaran&action=list` |
| Tambah pembayaran | `index.php?entity=pembayaran&action=add` |
| Edit pembayaran | `index.php?entity=pembayaran&action=edit&id=1` |

Form tambah, ubah, dan hapus mengirim data menggunakan request POST. Proses penyimpanan menggunakan action `store`, perubahan menggunakan `update`, dan penghapusan menggunakan `delete`.

## 10. Kesesuaian dengan Ketentuan Modul 11

| Ketentuan praktikum | Implementasi LaundryFlow |
|---|---|
| Tema berbeda dari Rental Kendaraan | Sistem manajemen laundry |
| Minimal 4 tabel | 4 tabel: layanan, pelanggan, pesanan, pembayaran |
| Minimal 2 atribut setiap tabel | Setiap tabel memiliki lebih dari 2 atribut |
| Minimal 2 relasi Primary Key–Foreign Key | 3 relasi antar tabel |
| CRUD untuk semua tabel | CRUD pada keempat tabel |
| Struktur MVVM PHP Native | Folder `Models/`, `ViewModels/`, dan `Views/` |
| Pure HTML View | Template `.html` tanpa tag PHP |
| Data binding | `file_get_contents()` dan `str_replace()` |
| Sanitasi data | `htmlspecialchars()` |
| Dokumentasi | Folder `dokumentasi/` untuk screen recording |

## 11. Dokumentasi dan Pengumpulan

Simpan screen recording proses atau demonstrasi aplikasi pada folder `dokumentasi/` sesuai arahan Modul 11. Pastikan video memperlihatkan aplikasi yang berjalan dan fitur utama yang telah dibuat.

Repository GitHub dikumpulkan dalam keadaan **Public** dengan format nama repository mengikuti ketentuan kelas pada modul, yaitu `TP10DPBO2526C...`. Setelah repository siap, kirim tautannya melalui Google Form yang tercantum pada Modul 11.

---

**LaundryFlow – Sistem Manajemen Laundry**  
Tugas Praktikum Modul 11: Model–View–ViewModel (MVVM)  
Mata Kuliah Desain dan Pemrograman Berbasis Objek (DPBO)

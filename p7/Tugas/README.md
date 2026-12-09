# Tugas Praktikum Individu — Pertemuan 7

## Identitas Praktikan

| Keterangan | Data |
|---|---|
| Nama | AA RANGGA |
| NPM | 4524210001 |
| Kelas | Pemrograman Berbasis Web (B) |

## Ringkasan Konsep & Arsitektur MVC

MVC (*Model–View–Controller*) memisahkan tanggung jawab aplikasi agar akses data, alur program, dan antarmuka lebih mudah dipahami dan dirawat.

- **Model — `ProdukModel.php`** menangani akses database dan kueri untuk membaca, menambah, mengubah, serta menghapus data produk.
- **View — `views/produk/index.php`, `create.php`, dan `edit.php`** menampilkan daftar produk dan formulir tambah/ubah.
- **Controller — `ProdukController.php`** menerima aksi dari front controller, memvalidasi input, memanggil model, lalu memilih view atau mengarahkan kembali ke daftar.
- **Front Controller — `index.php`** menjadi satu pintu masuk aplikasi. Parameter URL `?action=` menentukan method controller yang dijalankan.

Struktur folder Pertemuan 7:

```text
p7/
├── Latihan/
│   ├── controllers/
│   │   └── MahasiswaController.php
│   ├── models/
│   │   └── MahasiswaModel.php
│   ├── views/
│   │   └── mahasiswa/
│   │       └── index.php
│   ├── index.php
│   └── koneksi.php
└── Tugas/
    ├── controllers/
    │   └── ProdukController.php
    ├── models/
    │   └── ProdukModel.php
    ├── views/
    │   └── produk/
    │       ├── index.php
    │       ├── create.php
    │       └── edit.php
    ├── screenshots/
    ├── index.php
    └── koneksi.php
```

## Skema Database

Gunakan database `akademik`, lalu jalankan SQL berikut:

```sql
USE akademik;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(50) NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0
);
```

## Fitur & Modifikasi yang Diterapkan

- Operasi database memakai MySQLi **Prepared Statement** (`prepare` dan `bind_param`) untuk memisahkan nilai input dari kueri SQL.
- Penghapusan produk hanya dijalankan melalui formulir **POST**.
- Kolom `kode_produk` di formulir edit dibuat **readonly**.
- Daftar produk menyediakan pencarian berdasarkan kode, nama, dan kategori.
- Harga ditampilkan dalam format mata uang Rupiah dengan `number_format`.
- Badge status stok kondisional: **Tersedia** jika stok lebih dari nol dan **Habis** jika stok nol.

## Penjelasan Alur Kode Utama

1. `index.php` membaca `$_GET['action']` (default `index`) dan melakukan routing ke method controller: `index`, `create`, `store`, `edit`, `update`, atau `delete`.
2. `ProdukController.php` membuat `ProdukModel` menggunakan koneksi database. `index()` meminta data lalu memuat view daftar; `create()` dan `edit()` memuat formulir. `store()`, `update()`, dan `delete()` memastikan metode POST, memproses input, memanggil model, lalu mengarahkan pengguna kembali.
3. `ProdukModel.php` menjalankan kueri database: `getAll()` mengambil daftar, `getById()` mencari satu produk, `insert()` menambah, `update()` memperbarui tanpa mengganti kode, dan `delete()` menghapus berdasarkan ID. Nilai input diikat melalui prepared statement.

Contoh rute:

```text
index.php?action=index
index.php?action=create
index.php?action=edit&id=1
```

## Dokumentasi Screenshot Hasil Praktikum & Tugas

### 1. Latihan MVC

![Tampilan hasil latihan MVC](screenshots/latihan-mvc.png)

### 2. Database dan tabel produk

![Database produk berhasil dibuat](screenshots/db-produk.png)

### 3. Daftar produk

![Halaman indeks produk](screenshots/produk-index.png)

### 4. Form tambah produk

![Form tambah produk](screenshots/produk-create.png)

### 5. Proses hapus produk

![Proses hapus produk](screenshots/produk-delete.png)


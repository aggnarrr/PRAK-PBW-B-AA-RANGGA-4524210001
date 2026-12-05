# Tugas Praktikum Individu Pertemuan 5

## Identitas Praktikan

| Keterangan | Data |
|---|---|
| Nama | AA RANGGA |
| NPM | 4524210001 |
| Kelas | Pemrograman Berbasis Web (B) |
| Universitas | Universitas Pancasila |

## Studi Kasus dan Skema Database

Studi kasus yang dibuat adalah **Sistem Pendataan Stok Ikan Hias**. Aplikasi menyimpan kode ikan, nama, jenis, ukuran dalam sentimeter, harga, dan jumlah stok pada database `akademik`, tabel `ikan_hias`.

```sql
CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;

CREATE TABLE IF NOT EXISTS ikan_hias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_ikan VARCHAR(30) NOT NULL UNIQUE,
    nama_ikan VARCHAR(100) NOT NULL,
    jenis VARCHAR(60) NOT NULL,
    ukuran_cm DECIMAL(6,2) UNSIGNED NOT NULL,
    harga DECIMAL(12,2) UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
);
```

### Struktur Folder `p5/`

```text
p5/
├── Latihan/
│   ├── koneksi.php
│   ├── form.php
│   ├── simpan.php
│   └── data.php
└── Tugas/
    ├── koneksi.php
    ├── form.php
    ├── simpan.php
    ├── data.php
    ├── README.md
    └── screenshots/
        ├── form-sebelum.png
        ├── simpan-sebelum.png
        ├── data-sebelum.png
        ├── tabel-ikan-hias.png
        ├── form-sesudah.png
        ├── simpan-sesudah.png
        └── data-sesudah.png
```

## Modifikasi Bermakna

1. **Keamanan kueri:** `simpan.php` memakai MySQLi Prepared Statement melalui `mysqli_prepare` dan `mysqli_stmt_bind_param`. Nilai masukan dikirim sebagai parameter kueri, bukan digabung langsung ke SQL.
2. **Validasi input:** input harga dan stok menggunakan batas minimum `min="0"`; pemeriksaan server juga menolak nilai negatif. `kode_ikan` wajib unik dan database menegakkan keunikannya dengan constraint `UNIQUE`.
3. **Styling modern:** form disajikan dalam card, sedangkan daftar ikan memakai tabel responsif dengan warna, jarak, dan tombol yang konsisten.
4. **Format dan status data:** `data.php` menggunakan `number_format` untuk menampilkan harga dalam Rupiah dan badge kondisional **Tersedia** jika stok > 0 atau **Habis** jika stok 0.

## Penjelasan Lima Bagian Kode Paling Penting

1. **`mysqli_connect` di `koneksi.php`:** membuka koneksi MySQL ke database `akademik` menggunakan host, username, dan password yang dikonfigurasi.
2. **`mysqli_prepare` dan `mysqli_stmt_bind_param` di `simpan.php`:** membuat pernyataan INSERT ber-placeholder dan mengikat nilai input sesuai tipe sebelum dieksekusi. Ini membantu mencegah SQL Injection.
3. **Query di `data.php`:** `SELECT * FROM ikan_hias ORDER BY id DESC` mengambil seluruh kolom dan mengurutkan data dari ID terbaru ke terlama.
4. **Perulangan `while ($data = mysqli_fetch_assoc($query))`:** mengambil hasil query baris demi baris sebagai array asosiatif untuk dirender menjadi baris tabel.
5. **Kondisi status stok dan `number_format`:** kondisi `stok > 0` memilih badge **Tersedia** atau **Habis**; `number_format` menyajikan nilai harga dengan pemisah ribuan dan format Rupiah.

## Perbandingan Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi (`p5/Latihan/`)

![Form sebelum modifikasi](screenshots/form-sebelum.png)

![Proses simpan sebelum modifikasi](screenshots/simpan-sebelum.png)

![Data sebelum modifikasi](screenshots/data-sebelum.png)

### Pembuatan Tabel Studi Kasus (phpMyAdmin)

![Tabel ikan hias di phpMyAdmin](screenshots/tabel-ikan-hias.png)

### Sesudah Modifikasi (`p5/Tugas/`)

![Form sesudah modifikasi](screenshots/form-sesudah.png)

![Proses simpan sesudah modifikasi](screenshots/simpan-sesudah.png)

![Data sesudah modifikasi](screenshots/data-sesudah.png)

## Dokumentasi Error dan Langkah Perbaikan

Error yang pernah terjadi:

```text
Data gagal disimpan. Error: Duplicate entry '4524210001' for key 'nim'
```

Pesan tersebut muncul karena nilai `4524210001` dimasukkan lagi ke kolom kunci `nim` yang memiliki constraint `UNIQUE` (atau menjadi primary key). Constraint ini mencegah nilai identitas yang sama dipakai pada lebih dari satu baris.

Langkah perbaikan: periksa apakah NIM itu sudah tercatat, gunakan NIM berbeda untuk data baru, atau lakukan `UPDATE` bila maksudnya memperbarui baris yang sudah ada. Untuk studi kasus ikan hias, aturan serupa diterapkan pada `kode_ikan`; gunakan kode baru jika kode tersebut sudah digunakan.

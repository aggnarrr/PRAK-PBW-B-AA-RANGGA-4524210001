# Tugas Praktikum Individu Pertemuan 6

## Identitas

- **Nama:** AA RANGGA
- **NPM:** 4524210001
- **Mata Kuliah:** Praktikum Pemrograman Berbasis Web
- **Materi:** CRUD PHP & MySQL

## Ringkasan Aplikasi

Aplikasi ini mengelola data mahasiswa pada tabel `mahasiswa` di database `akademik`. Alur **Create** menambahkan data melalui form `create.php` dan menyimpannya lewat `store.php`; **Read** menampilkan daftar, statistik, dan hasil pencarian di `index.php`; **Update** mengambil data lewat `edit.php` lalu menyimpan perubahan melalui `update.php`; dan **Delete** menghapus data dengan form POST ke `delete.php`. Dengan database dan tabel yang telah disiapkan sesuai skema, alur CRUD berjalan tanpa error kritis. Kesalahan input dan NIM duplikat ditangani dengan pesan yang sesuai.

Kolom tabel yang digunakan: `nim`, `nama`, `email`, `prodi`, `angkatan`, dan `ipk`.

## Empat Modifikasi Bermakna

1. **Keamanan kueri:** kueri untuk mengambil satu data saat edit serta kueri `INSERT`, `UPDATE`, dan `DELETE` menggunakan MySQLi Prepared Statement melalui `$koneksi->prepare()` dan `bind_param()`. Nilai masukan tidak digabungkan langsung ke string SQL.
2. **Penghapusan melalui POST:** tombol hapus di daftar mengirim form `POST` dengan nilai `nim` tersembunyi ke `delete.php`, yang membaca `$_POST['nim']`. Tautan penghapusan berbasis GET tidak digunakan.
3. **Proteksi primary key dan validasi:** NIM pada form `edit.php` memakai atribut `readonly`, sehingga primary key tidak dapat diubah lewat antarmuka. `store.php` dan `update.php` memvalidasi NIM agar tidak kosong serta IPK agar berada pada rentang `0.00–4.00`. NIM duplikat saat insert ditangani berdasarkan error duplicate key.
4. **Pencarian dan ringkasan:** `index.php` menyediakan pencarian `GET ?cari=...` menurut NIM, nama, atau prodi; kartu total mahasiswa dan rata-rata IPK; serta badge predikat IPK: *Cumlaude* untuk IPK ≥ 3.50, *Sangat Memuaskan* untuk IPK ≥ 3.00, dan *Memuaskan* untuk IPK < 3.00.

## Lima Bagian Kode Terpenting

1. **Koneksi MySQL (`koneksi.php`)** — `new mysqli($host, $user, $password, $dbname)` (fungsi koneksi `mysqli_connect`) membuka koneksi ke database `akademik`; `set_charset('utf8mb4')` menetapkan encoding koneksi. Kegagalan koneksi ditangani dengan pesan yang tidak membocorkan kredensial.

   ```php
   $koneksi = new mysqli($host, $user, $password, $dbname);
   $koneksi->set_charset('utf8mb4');
   ```

2. **INSERT dan UPDATE (`store.php`, `update.php`)** — `prepare()` membuat kueri bertanda placeholder, sementara `bind_param()` mengikat nilai sebagai parameter. Validasi dilakukan sebelum eksekusi. Pada INSERT, error MySQL `1062` memberi pesan bahwa NIM sudah terdaftar.

   ```php
   $stmt = $koneksi->prepare(
       'INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES (?, ?, ?, ?, ?, ?)'
   );
   $stmt->bind_param('sssssd', $nim, $nama, $email, $prodi, $angkatan, $ipk);
   $stmt->execute();
   ```

   Untuk UPDATE, parameter data dan NIM pada klausa `WHERE` juga diikat ke placeholder; NIM dipertahankan sebagai kunci yang tidak berubah.

3. **DELETE melalui POST (`index.php`, `delete.php`)** — form hapus mengirim NIM dengan `method="POST"`; endpoint hanya menerima metode POST dan mengikat NIM pada kueri DELETE.

   ```php
   <form method="POST" action="delete.php">
       <input type="hidden" name="nim" value="...">
       <button type="submit">Hapus</button>
   </form>
   ```

4. **Pencarian LIKE dan rata-rata IPK (`index.php`)** — kueri pencarian memakai placeholder pada kondisi `LIKE` untuk NIM, nama, dan prodi. Kartu statistik menggunakan `COUNT(*)` dan `AVG(ipk)`; `COALESCE` menampilkan nilai rata-rata `0` saat tabel belum berisi data.

   ```sql
   SELECT COUNT(*) AS total, COALESCE(AVG(ipk), 0) AS rata_ipk FROM mahasiswa
   ```

5. **Predikat IPK (`index.php`)** — nilai IPK dikonversi ke angka lalu diklasifikasikan dengan ambang berurutan, sehingga setiap baris mendapat label dan warna badge yang sesuai.

   ```php
   $predikat = $ipk >= 3.5 ? 'Cumlaude'
       : ($ipk >= 3.0 ? 'Sangat Memuaskan' : 'Memuaskan');
   ```

## Dokumentasi Screenshot Sebelum dan Sesudah

Gambar berikut membandingkan tampilan dan alur sebelum modifikasi (folder latihan) dengan hasil sesudah modifikasi pada folder tugas.

| Bagian | Sebelum modifikasi | Sesudah modifikasi | Perbandingan |
| --- | --- | --- | --- |
| **Read / daftar** | ![Daftar sebelum modifikasi](screenshots/index-sebelum.png) `screenshots/index-sebelum.png` | ![Daftar sesudah modifikasi](screenshots/index-sesudah.png) `screenshots/index-sesudah.png` | Daftar awal menjadi dashboard dengan pencarian NIM/nama/prodi, statistik total dan rata-rata IPK, serta badge predikat. |
| **Create / tambah** | ![Form tambah sebelum modifikasi](screenshots/create-sebelum.png) `screenshots/create-sebelum.png` | ![Form tambah sesudah modifikasi](screenshots/create-sesudah.png) `screenshots/create-sesudah.png` | Form tambah mendapat validasi masukan; server memeriksa NIM dan rentang IPK serta menangani NIM duplikat. |
| **Update / edit** | ![Form edit sebelum modifikasi](screenshots/edit-sebelum.png) `screenshots/edit-sebelum.png` | ![Form edit sesudah modifikasi](screenshots/edit-sesudah.png) `screenshots/edit-sesudah.png` | NIM pada form awal dapat diedit; form sesudah modifikasi mengunci NIM sebagai readonly dan memvalidasi IPK. |
| **Delete / hapus** | ![Hapus sebelum modifikasi](screenshots/delete-sebelum.png) `screenshots/delete-sebelum.png` | ![Hapus sesudah modifikasi](screenshots/delete-sesudah.png) `screenshots/delete-sesudah.png` | Penghapusan awal memakai tautan GET; versi sesudah memakai tombol konfirmasi dalam form POST. |

## Dokumentasi Error dan Perbaikan

**Error:** `Duplicate entry '4524210001' for key 'nim'`.

**Penyebab:** nilai NIM `4524210001` sudah tersimpan dan kolom `nim` merupakan primary key yang harus unik. Ketika nilai yang sama dikirim lagi pada proses tambah, MySQL menolak INSERT.

**Perbaikan:** gunakan NIM yang belum terdaftar. `store.php` menangkap error duplicate key MySQL (kode `1062`) dan menampilkan pesan yang mudah dipahami, alih-alih menampilkan error SQL mentah. Saat edit, NIM dibuat `readonly` agar primary key tidak berubah melalui form.

## Persiapan Database

Pastikan Apache dan MySQL berjalan melalui XAMPP. Jika database atau tabel belum tersedia, jalankan SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;

CREATE TABLE IF NOT EXISTS mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    angkatan VARCHAR(4) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL
);
```

Sesuaikan host, username, dan password pada `koneksi.php` bila konfigurasi MySQL lokal berbeda dari konfigurasi default XAMPP (`root` tanpa password).

## Cara Menjalankan

1. Letakkan repository di dalam `C:\xampp\htdocs`.
2. Pastikan database `akademik` dan tabel `mahasiswa` sudah dibuat.
3. Buka `http://localhost/PRAK-PBW-B-PERT1-AA%20RANGGA-4524210001/p6/Tugas/`.
4. Uji tambah, lihat daftar, pencarian, edit, dan hapus data melalui antarmuka.

## Struktur Folder

```text
Tugas/
├── koneksi.php
├── index.php
├── create.php
├── store.php
├── edit.php
├── update.php
├── delete.php
├── README.md
└── screenshots/
    ├── index-sebelum.png
    ├── create-sebelum.png
    ├── edit-sebelum.png
    ├── delete-sebelum.png
    ├── index-sesudah.png
    ├── create-sesudah.png
    ├── edit-sesudah.png
    └── delete-sesudah.png
```

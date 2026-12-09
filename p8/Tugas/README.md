# Dokumentasi Tugas Praktikum Pemrograman Berbasis Web
## Pertemuan 8 — CRUD & Validasi Input Mahasiswa dengan CodeIgniter 4

### Identitas Praktikan

- **Nama:** AA Rangga
- **NPM:** 4524210001

## Ringkasan Aplikasi

Aplikasi ini menerapkan CRUD data mahasiswa menggunakan CodeIgniter 4 dan database MySQL. Data yang dikelola mencakup NIM, nama, program studi, dan IPK.

- **Create:** menambahkan data mahasiswa melalui formulir.
- **Read:** menampilkan daftar mahasiswa.
- **Update:** mengubah data mahasiswa yang telah dipilih.
- **Delete:** menghapus data melalui permintaan POST.
- Pesan keberhasilan ditampilkan setelah data berhasil ditambah, diperbarui, atau dihapus.
- Form tambah dan edit mempertahankan input sebelumnya dan menampilkan daftar kesalahan jika validasi gagal.

### Aturan Validasi Input

| Field | Aturan |
|---|---|
| NIM | Wajib diisi, panjang 8–15 karakter, harus unik di tabel mahasiswa. Saat edit, NIM milik baris yang sedang diperbarui tetap diperbolehkan. |
| Nama | Wajib diisi, minimal 3 karakter. |
| Prodi | Wajib diisi. |
| IPK | Wajib diisi, harus berupa angka desimal dengan nilai dari 0 sampai 4. |

## Cara Menjalankan Aplikasi

1. Pastikan PHP 8.2 atau lebih baru, Composer, dan MySQL tersedia.
2. Buka terminal pada folder `p8/Tugas`.
3. Siapkan konfigurasi lingkungan. Jika file `.env` belum tersedia, salin `env` menjadi `.env`, lalu sesuaikan konfigurasi database pada `.env` atau `app/Config/Database.php`:
   - Host: `127.0.0.1`
   - Database: `akademik`
   - Driver: `MySQLi`
   - Username dan password: sesuaikan dengan akun MySQL lokal.
4. Buat database `akademik` di MySQL jika belum ada.
5. Pasang dependensi (jika belum terpasang), kemudian jalankan migrasi untuk membuat tabel mahasiswa:

   ```bash
   composer install
   php spark migrate
   ```

6. Jalankan server pengembangan:

   ```bash
   php spark serve
   ```

7. Buka `http://localhost:8080/mahasiswa` di browser. Gunakan tombol **Tambah Mahasiswa** untuk mulai mengelola data.

> Jalankan perintah dari direktori `p8/Tugas`. Pastikan layanan MySQL aktif dan konfigurasi koneksi database cocok dengan lingkungan lokal.

## Bukti Pengujian

Gambar berikut disusun berurutan dari tampilan data awal, proses tambah, edit, validasi, hingga penghapusan. Spasi pada nama file telah ditulis sebagai `%20` agar tautan gambar kompatibel dengan GitHub.

### 1. Data mahasiswa sebelum proses CRUD

![Daftar mahasiswa sebelum CRUD](screenshots/mahasiswa%20sebelum.png)

### 2. Tampilan awal daftar mahasiswa setelah modifikasi

![Tampilan daftar mahasiswa yang dimodifikasi](screenshots/mahasiswa%20sesudah%20di%20modifikasi%20tampilan%20awal.png)

### 3. Form tambah mahasiswa

![Tampilan awal form tambah mahasiswa](screenshots/tambah%20mahasiswa%20tampilan%20awal.png)

### 4. Data mahasiswa berhasil ditambahkan

![Data mahasiswa berhasil ditambahkan](screenshots/data%20mahasiswa%20berhasil%20ditambahkan.png)

### 5. Form edit data mahasiswa

![Form edit data mahasiswa berdasarkan NPM](screenshots/edit%20data%20mahasiswa%20npm.png)

### 6. Data mahasiswa setelah diedit

![Data mahasiswa setelah diedit](screenshots/data%20setelah%20diedit.png)

### 7. Validasi IPK di atas batas maksimum

![Validasi mencegah IPK lebih dari 4](screenshots/pengisian%20tabel%20mahasiswa%20dengan%20ipk%20salah-%20pemberitahuan%20tidak%20bisa%20lebih%20dari%20ipk%204.png)

### 8. Konfirmasi atau proses penghapusan data

![Penghapusan data mahasiswa](screenshots/penghapusan%20data%20mahasiswa.png)

### 9. Data berhasil dihapus

![Data mahasiswa berhasil dihapus](screenshots/data%20berhasil%20diapuas.png)


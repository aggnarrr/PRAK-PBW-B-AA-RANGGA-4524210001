<?php
include "koneksi.php";

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$prodi = $_POST['prodi'];
$angkatan = $_POST['angkatan'];
$ipk = $_POST['ipk'];

$query = mysqli_query(
    $koneksi,
    "INSERT INTO mahasiswa
    (nim, nama, email, prodi, angkatan, ipk)
    VALUES
    ('$nim', '$nama', '$email', '$prodi', '$angkatan', '$ipk')"
);

if ($query) {
    echo "Data berhasil disimpan";
} else {
    // Tambahkan mysqli_error untuk melihat penyebab pasti gagalnya
    echo "Data gagal disimpan. Error: " . mysqli_error($koneksi);
}
?>
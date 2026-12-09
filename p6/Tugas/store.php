<?php
require __DIR__ . '/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan.'); }

$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$prodi = trim($_POST['prodi'] ?? '');
$angkatan = trim($_POST['angkatan'] ?? '');
$ipkInput = trim($_POST['ipk'] ?? '');
$ipk = filter_var($ipkInput, FILTER_VALIDATE_FLOAT);
$errors = [];
if ($nim === '') $errors[] = 'NIM tidak boleh kosong.';
if ($nama === '' || $email === '' || $prodi === '' || $angkatan === '') $errors[] = 'Semua data mahasiswa wajib diisi.';
if ($ipk === false || $ipk < 0 || $ipk > 4) $errors[] = 'IPK harus berada pada rentang 0.00 sampai 4.00.';
if ($errors) { http_response_code(422); exit(implode('<br>', array_map('htmlspecialchars', $errors)) . '<br><a href="create.php">Kembali</a>'); }

try {
    $stmt = $koneksi->prepare('INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssd', $nim, $nama, $email, $prodi, $angkatan, $ipk);
    $stmt->execute();
    header('Location: index.php?pesan=' . rawurlencode('Data mahasiswa berhasil ditambahkan.'));
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) { http_response_code(409); exit('NIM sudah terdaftar. Gunakan NIM lain. <a href="create.php">Kembali</a>'); }
    http_response_code(500); exit('Data gagal disimpan. Periksa kembali struktur tabel database.');
}
?>

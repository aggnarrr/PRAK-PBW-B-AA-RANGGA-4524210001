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
if ($errors) { http_response_code(422); exit(implode('<br>', array_map('htmlspecialchars', $errors)) . '<br><a href="index.php">Kembali</a>'); }

try {
    $cek = $koneksi->prepare('SELECT nim FROM mahasiswa WHERE nim = ?');
    $cek->bind_param('s', $nim);
    $cek->execute();
    if (!$cek->get_result()->fetch_assoc()) { http_response_code(404); exit('Data mahasiswa tidak ditemukan.'); }
    $stmt = $koneksi->prepare('UPDATE mahasiswa SET nama = ?, email = ?, prodi = ?, angkatan = ?, ipk = ? WHERE nim = ?');
    $stmt->bind_param('ssssds', $nama, $email, $prodi, $angkatan, $ipk, $nim);
    $stmt->execute();
    header('Location: index.php?pesan=' . rawurlencode('Data mahasiswa berhasil diperbarui.'));
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) { http_response_code(409); exit('NIM duplikat. Data tidak dapat diperbarui.'); }
    http_response_code(500); exit('Data gagal diperbarui.');
}
?>

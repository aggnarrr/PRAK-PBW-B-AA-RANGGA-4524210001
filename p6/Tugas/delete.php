<?php
require __DIR__ . '/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan. Penghapusan harus menggunakan POST.'); }
$nim = trim($_POST['nim'] ?? '');
if ($nim === '') { http_response_code(400); exit('NIM tidak valid.'); }
try {
    $stmt = $koneksi->prepare('DELETE FROM mahasiswa WHERE nim = ?');
    $stmt->bind_param('s', $nim);
    $stmt->execute();
    $pesan = $stmt->affected_rows > 0 ? 'Data mahasiswa berhasil dihapus.' : 'Data mahasiswa tidak ditemukan.';
    header('Location: index.php?pesan=' . rawurlencode($pesan));
    exit;
} catch (mysqli_sql_exception $e) {
    http_response_code(500); exit('Data gagal dihapus.');
}
?>

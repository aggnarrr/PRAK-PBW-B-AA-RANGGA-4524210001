<?php
require __DIR__ . '/koneksi.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$pesan = '';
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $pesan = 'Silakan kirim data melalui formulir terlebih dahulu.';
} else {
    $kodeIkan = trim($_POST['kode_ikan'] ?? '');
    $namaIkan = trim($_POST['nama_ikan'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $ukuranInput = $_POST['ukuran_cm'] ?? '';
    $hargaInput = $_POST['harga'] ?? '';
    $stokInput = $_POST['stok'] ?? '';

    $ukuranValid = filter_var($ukuranInput, FILTER_VALIDATE_FLOAT);
    $hargaValid = filter_var($hargaInput, FILTER_VALIDATE_FLOAT);
    $stokValid = filter_var($stokInput, FILTER_VALIDATE_INT);

    if ($kodeIkan === '' || $namaIkan === '' || $jenis === '') {
        $pesan = 'Kode, nama, dan jenis ikan wajib diisi.';
    } elseif (strlen($kodeIkan) > 30 || strlen($namaIkan) > 100 || strlen($jenis) > 60) {
        $pesan = 'Panjang kode, nama, atau jenis melebihi batas kolom.';
    } elseif ($ukuranValid === false || $ukuranValid < 0) {
        $pesan = 'Ukuran harus berupa angka dan tidak boleh negatif.';
    } elseif ($hargaValid === false || $hargaValid < 0) {
        $pesan = 'Harga harus berupa angka dan tidak boleh negatif.';
    } elseif ($stokValid === false || $stokValid < 0) {
        $pesan = 'Stok harus berupa bilangan bulat dan tidak boleh negatif.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO ikan_hias (kode_ikan, nama_ikan, jenis, ukuran_cm, harga, stok) VALUES (?, ?, ?, ?, ?, ?)'
        );

        if (!$stmt) {
            $pesan = 'Data gagal disiapkan: ' . mysqli_error($koneksi);
        } else {
            $ukuran = (float) $ukuranValid;
            $harga = (float) $hargaValid;
            $stok = (int) $stokValid;
            mysqli_stmt_bind_param($stmt, 'sssddi', $kodeIkan, $namaIkan, $jenis, $ukuran, $harga, $stok);

            if (mysqli_stmt_execute($stmt)) {
                $berhasil = true;
                $pesan = 'Data ikan hias berhasil disimpan.';
            } elseif (mysqli_stmt_errno($stmt) === 1062) {
                $pesan = 'Data gagal disimpan: kode ikan tersebut sudah digunakan. Gunakan kode yang unik.';
            } else {
                $pesan = 'Data gagal disimpan: ' . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Penyimpanan</title>
    <style>
        body { margin: 0; padding: 40px 16px; background: #f1f5f9; color: #1e293b; font: 16px/1.5 Arial, sans-serif; }
        .card { max-width: 560px; margin: auto; padding: 30px; background: white; border-radius: 14px; box-shadow: 0 8px 28px #0f172a12; }
        h1 { margin-top: 0; color: <?= $berhasil ? '#0f766e' : '#b91c1c' ?>; }
        .button { display: inline-block; margin: 8px 8px 0 0; padding: 11px 16px; border-radius: 8px; background: #0f766e; color: white; text-decoration: none; }
        .secondary { background: #e2e8f0; color: #334155; }
    </style>
</head>
<body>
<main class="card">
    <h1><?= $berhasil ? 'Berhasil' : 'Belum berhasil' ?></h1>
    <p><?= e($pesan) ?></p>
    <a class="button" href="form.php">Kembali ke formulir</a>
    <a class="button secondary" href="data.php">Lihat daftar ikan</a>
</main>
</body>
</html>

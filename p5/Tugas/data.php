<?php
require __DIR__ . '/koneksi.php';

$query = mysqli_query($koneksi, 'SELECT * FROM ikan_hias ORDER BY id DESC');
if (!$query) {
    die('Gagal mengambil data: ' . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Stok Ikan Hias</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 34px 16px; background: #f1f5f9; color: #1e293b; font: 15px/1.5 Arial, sans-serif; }
        .wrap { max-width: 1100px; margin: auto; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px; }
        h1 { margin: 0; color: #0f766e; }
        .button { display: inline-block; padding: 10px 15px; border-radius: 8px; background: #0f766e; color: white; text-decoration: none; white-space: nowrap; }
        .table-wrap { overflow-x: auto; background: white; border-radius: 12px; box-shadow: 0 8px 28px #0f172a12; }
        table { width: 100%; border-collapse: collapse; min-width: 780px; }
        th, td { padding: 13px 14px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #ecfdf5; color: #115e59; }
        tbody tr:hover { background: #f8fafc; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 700; }
        .available { background: #dcfce7; color: #166534; }
        .empty { background: #fee2e2; color: #991b1b; }
        .empty-row { padding: 24px; color: #64748b; text-align: center; }
        @media (max-width: 600px) { header { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
<main class="wrap">
    <header>
        <div>
            <h1>Stok Ikan Hias</h1>
            <div>Daftar inventaris ikan hias</div>
        </div>
        <a class="button" href="form.php">+ Tambah ikan</a>
    </header>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th><th>Kode</th><th>Nama ikan</th><th>Jenis</th><th>Ukuran</th><th>Harga</th><th>Stok</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($query) === 0): ?>
                <tr><td class="empty-row" colspan="8">Belum ada data ikan hias.</td></tr>
            <?php else: ?>
                <?php $nomor = 1; while ($data = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $nomor++ ?></td>
                        <td><?= e($data['kode_ikan']) ?></td>
                        <td><?= e($data['nama_ikan']) ?></td>
                        <td><?= e($data['jenis']) ?></td>
                        <td><?= e(number_format((float) $data['ukuran_cm'], 2, ',', '.')) ?> cm</td>
                        <td>Rp <?= e(number_format((float) $data['harga'], 0, ',', '.')) ?></td>
                        <td><?= e($data['stok']) ?></td>
                        <td>
                            <?php if ((int) $data['stok'] > 0): ?>
                                <span class="badge available">Tersedia</span>
                            <?php else: ?>
                                <span class="badge empty">Habis</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>

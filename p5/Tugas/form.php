<?php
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
    <title>Tambah Ikan Hias</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 36px 16px; background: #f1f5f9; color: #1e293b; font: 16px/1.5 Arial, sans-serif; }
        .card { max-width: 680px; margin: auto; padding: 30px; background: #fff; border-radius: 14px; box-shadow: 0 8px 28px #0f172a12; }
        h1 { margin: 0 0 6px; color: #0f766e; }
        .intro { margin: 0 0 24px; color: #64748b; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        input:focus { outline: 2px solid #99f6e4; border-color: #0f766e; }
        .field { margin-bottom: 16px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
        .button { display: inline-block; padding: 11px 17px; border: 0; border-radius: 8px; background: #0f766e; color: white; text-decoration: none; font: inherit; cursor: pointer; }
        .button.secondary { background: #e2e8f0; color: #334155; }
        @media (max-width: 560px) { .grid { grid-template-columns: 1fr; gap: 0; } .card { padding: 22px; } }
    </style>
</head>
<body>
<main class="card">
    <h1>Tambah Ikan Hias</h1>
    <p class="intro">Isi informasi ikan yang akan dicatat ke dalam inventaris.</p>
    <form action="simpan.php" method="post">
        <div class="grid">
            <div class="field">
                <label for="kode_ikan">Kode ikan</label>
                <input id="kode_ikan" name="kode_ikan" type="text" maxlength="30" required>
            </div>
            <div class="field">
                <label for="nama_ikan">Nama ikan</label>
                <input id="nama_ikan" name="nama_ikan" type="text" maxlength="100" required>
            </div>
            <div class="field">
                <label for="jenis">Jenis</label>
                <input id="jenis" name="jenis" type="text" maxlength="60" required>
            </div>
            <div class="field">
                <label for="ukuran_cm">Ukuran (cm)</label>
                <input id="ukuran_cm" name="ukuran_cm" type="number" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" min="0" step="0.01" required>
            </div>
            <div class="field">
                <label for="stok">Stok</label>
                <input id="stok" name="stok" type="number" min="0" step="1" required>
            </div>
        </div>
        <div class="actions">
            <button class="button" type="submit">Simpan data</button>
            <a class="button secondary" href="data.php">Lihat daftar ikan</a>
        </div>
    </form>
</main>
</body>
</html>

<?php
require __DIR__ . '/koneksi.php';
$nim = trim($_GET['nim'] ?? '');
if ($nim === '') { http_response_code(400); exit('NIM tidak valid.'); }
$stmt = $koneksi->prepare('SELECT nim, nama, email, prodi, angkatan, ipk FROM mahasiswa WHERE nim = ?');
$stmt->bind_param('s', $nim);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) { http_response_code(404); exit('Data mahasiswa tidak ditemukan. <a href="index.php">Kembali</a>'); }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script><title>Edit Mahasiswa</title></head>
<body class="min-h-screen bg-slate-50 px-4 py-10 font-sans text-slate-800"><main class="mx-auto max-w-2xl"><a href="index.php" class="text-sm font-semibold text-indigo-600">← Kembali ke daftar</a><form action="update.php" method="POST" class="mt-5 rounded-2xl border border-slate-200 bg-white p-7 shadow-sm"><p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Data Akademik</p><h1 class="mb-6 mt-2 text-2xl font-bold">Edit Mahasiswa</h1>
<label for="nim" class="mb-1 block text-sm font-semibold">NIM (Primary Key)</label><input id="nim" name="nim" value="<?= e($data['nim']) ?>" readonly class="mb-4 w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2.5 text-slate-600">
<?php $fields = ['nama' => 'Nama Lengkap', 'email' => 'Email', 'prodi' => 'Program Studi', 'angkatan' => 'Angkatan']; foreach ($fields as $name => $label): ?><label for="<?= $name ?>" class="mb-1 block text-sm font-semibold"><?= $label ?></label><input id="<?= $name ?>" name="<?= $name ?>" value="<?= e($data[$name]) ?>" type="<?= $name === 'email' ? 'email' : 'text' ?>" required maxlength="100" class="mb-4 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none"><?php endforeach; ?>
<label for="ipk" class="mb-1 block text-sm font-semibold">IPK</label><input id="ipk" name="ipk" type="number" min="0" max="4" step="0.01" value="<?= e($data['ipk']) ?>" required class="mb-6 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-indigo-500 focus:outline-none"><button class="w-full rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button></form></main></body></html>

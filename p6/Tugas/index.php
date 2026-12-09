<?php
require __DIR__ . '/koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$statistik = $koneksi->query('SELECT COUNT(*) AS total, COALESCE(AVG(ipk), 0) AS rata_ipk FROM mahasiswa')->fetch_assoc();

if ($cari !== '') {
    $stmt = $koneksi->prepare('SELECT nim, nama, email, prodi, angkatan, ipk FROM mahasiswa WHERE nim LIKE CONCAT(?, "%") OR nama LIKE CONCAT("%", ?, "%") OR prodi LIKE CONCAT("%", ?, "%") ORDER BY nama ASC');
    $stmt->bind_param('sss', $cari, $cari, $cari);
} else {
    $stmt = $koneksi->prepare('SELECT nim, nama, email, prodi, angkatan, ipk FROM mahasiswa ORDER BY nama ASC');
}
$stmt->execute();
$mahasiswa = $stmt->get_result();
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Data Mahasiswa | Akademik</title>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Akademik • CRUD</p><h1 class="mt-2 text-3xl font-bold tracking-tight">Data Mahasiswa</h1><p class="mt-1 text-slate-500">Kelola informasi mahasiswa dengan mudah.</p></div>
        <a href="create.php" class="inline-flex justify-center rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-indigo-700">+ Tambah Mahasiswa</a>
    </header>
    <?php if ($pesan !== ''): ?><div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800"><?= e($pesan) ?></div><?php endif; ?>
    <section class="mb-7 grid gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm font-medium text-slate-500">Total Mahasiswa</p><p class="mt-2 text-3xl font-bold"><?= (int) $statistik['total'] ?></p></article>
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm font-medium text-slate-500">Rata-rata IPK</p><p class="mt-2 text-3xl font-bold"><?= number_format((float) $statistik['rata_ipk'], 2) ?><span class="ml-2 text-base font-medium text-slate-400">/ 4.00</span></p></article>
    </section>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div><h2 class="text-lg font-bold">Daftar Mahasiswa</h2><p class="text-sm text-slate-500">Cari berdasarkan NIM, nama, atau program studi.</p></div>
            <form method="GET" action="index.php" class="flex gap-2"><input name="cari" value="<?= e($cari) ?>" placeholder="Cari NIM, nama, prodi..." class="min-w-0 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"><button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Cari</button><?php if ($cari !== ''): ?><a href="index.php" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">Reset</a><?php endif; ?></form>
        </div>
        <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">NIM</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Prodi</th><th class="px-5 py-4">Angkatan</th><th class="px-5 py-4">IPK</th><th class="px-5 py-4 text-center">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            <?php if ($mahasiswa->num_rows === 0): ?><tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">Data mahasiswa tidak ditemukan.</td></tr><?php endif; ?>
            <?php while ($data = $mahasiswa->fetch_assoc()): $ipk = (float) $data['ipk']; $predikat = $ipk >= 3.5 ? 'Cumlaude' : ($ipk >= 3 ? 'Sangat Memuaskan' : 'Memuaskan'); $warna = $ipk >= 3.5 ? 'bg-emerald-100 text-emerald-700' : ($ipk >= 3 ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700'); ?>
                <tr class="hover:bg-slate-50"><td class="px-5 py-4 font-semibold"><?= e($data['nim']) ?></td><td class="px-5 py-4"><?= e($data['nama']) ?></td><td class="px-5 py-4 text-slate-600"><?= e($data['email']) ?></td><td class="px-5 py-4"><?= e($data['prodi']) ?></td><td class="px-5 py-4"><?= e($data['angkatan']) ?></td><td class="px-5 py-4"><span class="font-bold"><?= number_format($ipk, 2) ?></span><span class="ml-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= $warna ?>"><?= e($predikat) ?></span></td><td class="px-5 py-4"><div class="flex items-center justify-center gap-3"><a class="font-semibold text-indigo-600 hover:text-indigo-800" href="edit.php?nim=<?= rawurlencode($data['nim']) ?>">Edit</a><form method="POST" action="delete.php" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')"><input type="hidden" name="nim" value="<?= e($data['nim']) ?>"><button class="font-semibold text-rose-600 hover:text-rose-800">Hapus</button></form></div></td></tr>
            <?php endwhile; ?>
            </tbody></table></div>
        <div class="border-t border-slate-100 px-5 py-4 text-sm text-slate-500">Menampilkan <?= $mahasiswa->num_rows ?> data<?= $cari !== '' ? ' untuk pencarian “' . e($cari) . '”' : '' ?>.</div>
    </section>
</main></body></html>

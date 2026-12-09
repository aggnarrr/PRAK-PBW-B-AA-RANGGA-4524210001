<?php
$e = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Produk · Toko</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <header class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Inventaris</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Daftar Produk</h1>
            <p class="mt-2 text-slate-500">Kelola produk dan pantau ketersediaan stok.</p>
        </div>
        <a href="index.php?action=create" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700">+ Tambah Produk</a>
    </header>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold">Semua produk <span class="ml-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600"><?= count($produk) ?></span></h2>
            <label class="relative block">
                <span class="sr-only">Cari produk</span>
                <input id="search" type="search" placeholder="Cari nama, kode, kategori…" class="w-full rounded-lg border border-slate-300 py-2 pl-3 pr-4 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 sm:w-72">
            </label>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="px-5 py-4">Produk</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Harga</th><th class="px-5 py-4">Stok</th><th class="px-5 py-4 text-right">Aksi</th></tr>
                </thead>
                <tbody id="productRows" class="divide-y divide-slate-100">
                <?php foreach ($produk as $item): ?>
                    <tr class="product-row hover:bg-slate-50" data-search="<?= $e($item['kode_produk'] . ' ' . $item['nama_produk'] . ' ' . $item['kategori']) ?>">
                        <td class="whitespace-nowrap px-5 py-4"><p class="font-semibold text-slate-800"><?= $e($item['nama_produk']) ?></p><p class="mt-1 text-xs text-slate-500"><?= $e($item['kode_produk']) ?></p></td>
                        <td class="whitespace-nowrap px-5 py-4"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"><?= $e($item['kategori']) ?></span></td>
                        <td class="whitespace-nowrap px-5 py-4 font-medium">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <?php if ((int) $item['stok'] > 0): ?>
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Tersedia · <?= (int) $item['stok'] ?></span>
                            <?php else: ?>
                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4"><div class="flex justify-end gap-2">
                            <a href="index.php?action=edit&amp;id=<?= (int) $item['id'] ?>" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold hover:bg-slate-100">Edit</a>
                            <form method="POST" action="index.php?action=delete" onsubmit="return confirm('Hapus produk ini?')">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                <tr id="emptyRow" class="<?= $produk ? 'hidden' : '' ?>"><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada produk untuk ditampilkan.</td></tr>
                <tr id="noResults" class="hidden"><td colspan="5" class="px-5 py-12 text-center text-slate-500">Produk tidak ditemukan.</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
const search = document.getElementById('search');
search.addEventListener('input', () => {
    const query = search.value.trim().toLocaleLowerCase('id');
    const rows = [...document.querySelectorAll('.product-row')];
    let visible = 0;
    rows.forEach(row => {
        const match = row.dataset.search.toLocaleLowerCase('id').includes(query);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
    });
    document.getElementById('noResults').classList.toggle('hidden', visible > 0 || rows.length === 0);
});
</script>
</body>
</html>

<?php $e = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk · Toko</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<main class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
    <a href="index.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← Kembali ke daftar</a>
    <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Inventaris</p>
        <h1 class="mt-2 text-2xl font-bold">Ubah Produk</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui informasi produk yang dipilih.</p>
        <form class="mt-8 space-y-5" action="index.php?action=update" method="POST">
            <input type="hidden" name="id" value="<?= (int) $produk['id'] ?>">
            <div><label for="kode_produk" class="mb-2 block text-sm font-medium">Kode produk</label><input id="kode_produk" name="kode_produk" value="<?= $e($produk['kode_produk']) ?>" readonly class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-slate-500"></div>
            <div><label for="nama_produk" class="mb-2 block text-sm font-medium">Nama produk</label><input id="nama_produk" name="nama_produk" value="<?= $e($produk['nama_produk']) ?>" required maxlength="150" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div><label for="kategori" class="mb-2 block text-sm font-medium">Kategori</label><input id="kategori" name="kategori" value="<?= $e($produk['kategori']) ?>" required maxlength="100" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="harga" class="mb-2 block text-sm font-medium">Harga (Rp)</label><input id="harga" name="harga" type="number" min="0" step="0.01" value="<?= $e($produk['harga']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
                <div><label for="stok" class="mb-2 block text-sm font-medium">Stok</label><input id="stok" name="stok" type="number" min="0" step="1" value="<?= (int) $produk['stok'] ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="index.php" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Batal</a><button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button></div>
        </form>
    </div>
</main>
</body>
</html>

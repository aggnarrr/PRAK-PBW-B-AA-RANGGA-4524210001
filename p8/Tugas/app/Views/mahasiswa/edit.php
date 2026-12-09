<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<main class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
    <a href="<?= site_url('mahasiswa') ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">← Kembali ke daftar</a>
    <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Akademik</p>
        <h1 class="mt-2 text-2xl font-bold">Edit Mahasiswa</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui informasi mahasiswa.</p>
        <?php $errors = session('errors') ?? []; ?>
        <?php if ($errors): ?>
            <div role="alert" class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="mb-2 font-semibold">Periksa kembali isian berikut:</p>
                <ul class="list-inside list-disc space-y-1"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('mahasiswa/update/' . $mahasiswa['id']) ?>" method="post" class="mt-7 space-y-5">
            <?= csrf_field() ?>
            <div><label for="nim" class="mb-2 block text-sm font-medium">NIM</label><input id="nim" name="nim" value="<?= old('nim', $mahasiswa['nim']) ?>" required minlength="8" maxlength="15" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div><label for="nama" class="mb-2 block text-sm font-medium">Nama</label><input id="nama" name="nama" value="<?= old('nama', $mahasiswa['nama']) ?>" required minlength="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div><label for="prodi" class="mb-2 block text-sm font-medium">Program Studi</label><input id="prodi" name="prodi" value="<?= old('prodi', $mahasiswa['prodi']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div><label for="ipk" class="mb-2 block text-sm font-medium">IPK</label><input id="ipk" name="ipk" type="number" min="0" max="4" step="0.01" value="<?= old('ipk', $mahasiswa['ipk']) ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></div>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="<?= site_url('mahasiswa') ?>" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Batal</a><button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button></div>
        </form>
    </section>
</main>
</body>
</html>


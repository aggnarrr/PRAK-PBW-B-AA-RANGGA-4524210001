<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Akademik</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Data Mahasiswa</h1>
            <p class="mt-2 text-slate-500">Kelola informasi mahasiswa dan program studi.</p>
        </div>
        <a href="<?= site_url('mahasiswa/tambah') ?>" class="rounded-xl bg-indigo-600 px-5 py-3 text-center font-semibold text-white shadow-sm hover:bg-indigo-700">+ Tambah Mahasiswa</a>
    </header>

    <?php if (session()->getFlashdata('success')): ?>
        <div role="alert" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4 font-semibold">Daftar mahasiswa <span class="ml-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600"><?= count($mahasiswa) ?></span></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr><th class="px-5 py-4">NIM</th><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Program Studi</th><th class="px-5 py-4">IPK</th><th class="px-5 py-4 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if ($mahasiswa === []): ?>
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data mahasiswa.</td></tr>
                    <?php else: foreach ($mahasiswa as $mhs): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 font-medium"><?= esc($mhs['nim']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><?= esc($mhs['nama']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><?= esc($mhs['prodi']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><?= esc($mhs['ipk']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4"><div class="flex justify-end gap-2">
                                <a href="<?= site_url('mahasiswa/edit/' . $mhs['id']) ?>" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold hover:bg-slate-100">Edit</a>
                                <form action="<?= site_url('mahasiswa/hapus/' . $mhs['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>


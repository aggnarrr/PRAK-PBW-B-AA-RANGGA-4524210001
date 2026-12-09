<?php
require_once __DIR__ . '/../models/ProdukModel.php';

class ProdukController
{
    private ProdukModel $model;

    public function __construct(mysqli $koneksi)
    {
        $this->model = new ProdukModel($koneksi);
    }

    public function index(): void
    {
        $produk = $this->model->getAll();
        require __DIR__ . '/../views/produk/index.php';
    }

    public function create(): void
    {
        require __DIR__ . '/../views/produk/create.php';
    }

    public function store(): void
    {
        $this->requirePost();
        $data = $this->readForm();
        if ($data === null) {
            $this->redirect('create');
        }
        $this->model->insert($data['kode_produk'], $data['nama_produk'], $data['kategori'], $data['harga'], $data['stok']);
        $this->redirect();
    }

    public function edit(): void
    {
        $id = $this->readId($_GET['id'] ?? null);
        $produk = $id ? $this->model->getById($id) : null;
        if (!$produk) {
            $this->redirect();
        }
        require __DIR__ . '/../views/produk/edit.php';
    }

    public function update(): void
    {
        $this->requirePost();
        $id = $this->readId($_POST['id'] ?? null);
        $data = $this->readForm(false);
        if (!$id || $data === null) {
            $this->redirect();
        }
        $this->model->update($id, $data['nama_produk'], $data['kategori'], $data['harga'], $data['stok']);
        $this->redirect();
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = $this->readId($_POST['id'] ?? null);
        if ($id) {
            $this->model->delete($id);
        }
        $this->redirect();
    }

    private function readForm(bool $includeCode = true): ?array
    {
        $data = [
            'kode_produk' => trim($_POST['kode_produk'] ?? ''),
            'nama_produk' => trim($_POST['nama_produk'] ?? ''),
            'kategori' => trim($_POST['kategori'] ?? ''),
            'harga' => filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT),
            'stok' => filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT),
        ];
        if (($includeCode && $data['kode_produk'] === '') || $data['nama_produk'] === '' ||
            $data['kategori'] === '' || $data['harga'] === false || $data['harga'] < 0 ||
            $data['stok'] === false || $data['stok'] < 0) {
            return null;
        }
        return $data;
    }

    private function readId($value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id !== false && $id > 0 ? $id : null;
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
    }

    private function redirect(string $action = 'index'): void
    {
        header('Location: index.php?action=' . rawurlencode($action));
        exit;
    }
}

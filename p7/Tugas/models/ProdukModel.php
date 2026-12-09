<?php
class ProdukModel
{
    private mysqli $koneksi;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(): array
    {
        $result = $this->koneksi->query(
            'SELECT id, kode_produk, nama_produk, kategori, harga, stok FROM produk ORDER BY id DESC'
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            'SELECT id, kode_produk, nama_produk, kategori, harga, stok FROM produk WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $product ?: null;
    }

    public function insert(string $kodeProduk, string $namaProduk, string $kategori, float $harga, int $stok): bool
    {
        $stmt = $this->koneksi->prepare(
            'INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssdi', $kodeProduk, $namaProduk, $kategori, $harga, $stok);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function update(int $id, string $namaProduk, string $kategori, float $harga, int $stok): bool
    {
        $stmt = $this->koneksi->prepare(
            'UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?'
        );
        $stmt->bind_param('ssdii', $namaProduk, $kategori, $harga, $stok, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare('DELETE FROM produk WHERE id = ?');
        $stmt->bind_param('i', $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}

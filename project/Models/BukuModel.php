<?php

class BukuModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT b.id, b.id_kategori, b.judul, b.penulis, b.stok,
                         k.nama_kategori, k.kode_rak
                  FROM buku b
                  JOIN kategori k ON b.id_kategori = k.id
                  ORDER BY b.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_kategori, judul, penulis, stok FROM buku WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO buku (id_kategori, judul, penulis, stok)
             VALUES (:id_kategori, :judul, :penulis, :stok)'
        );
        return $stmt->execute([
            ':id_kategori' => $idKategori,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':stok' => $stok,
        ]);
    }

    public function update(int $id, int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE buku
             SET id_kategori = :id_kategori, judul = :judul, penulis = :penulis, stok = :stok
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_kategori' => $idKategori,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':stok' => $stok,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM buku WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

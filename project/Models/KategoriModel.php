<?php

class KategoriModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_kategori, kode_rak FROM kategori ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_kategori, kode_rak FROM kategori WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $namaKategori, string $kodeRak): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO kategori (nama_kategori, kode_rak) VALUES (:nama_kategori, :kode_rak)'
        );
        return $stmt->execute([
            ':nama_kategori' => $namaKategori,
            ':kode_rak' => $kodeRak,
        ]);
    }

    public function update(int $id, string $namaKategori, string $kodeRak): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE kategori SET nama_kategori = :nama_kategori, kode_rak = :kode_rak WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $namaKategori,
            ':kode_rak' => $kodeRak,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

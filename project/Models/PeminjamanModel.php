<?php

class PeminjamanModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT p.id, p.id_buku, p.id_anggota, p.tanggal_pinjam, p.lama_hari, p.status,
                         b.judul, b.penulis, k.nama_kategori, a.nama_anggota
                  FROM peminjaman p
                  JOIN buku b ON p.id_buku = b.id
                  JOIN kategori k ON b.id_kategori = k.id
                  JOIN anggota a ON p.id_anggota = a.id
                  ORDER BY p.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_buku, id_anggota, tanggal_pinjam, lama_hari, status FROM peminjaman WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(
        int $idBuku,
        int $idAnggota,
        string $tanggalPinjam,
        int $lamaHari,
        string $status
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, lama_hari, status)
             VALUES (:id_buku, :id_anggota, :tanggal_pinjam, :lama_hari, :status)'
        );
        return $stmt->execute([
            ':id_buku' => $idBuku,
            ':id_anggota' => $idAnggota,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':lama_hari' => $lamaHari,
            ':status' => $status,
        ]);
    }

    public function update(
        int $id,
        int $idBuku,
        int $idAnggota,
        string $tanggalPinjam,
        int $lamaHari,
        string $status
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE peminjaman
             SET id_buku = :id_buku, id_anggota = :id_anggota,
                 tanggal_pinjam = :tanggal_pinjam, lama_hari = :lama_hari, status = :status
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_buku' => $idBuku,
            ':id_anggota' => $idAnggota,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':lama_hari' => $lamaHari,
            ':status' => $status,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM peminjaman WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

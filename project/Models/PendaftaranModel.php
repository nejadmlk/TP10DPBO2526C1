<?php

class PendaftaranModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT df.id, df.id_beasiswa, df.id_mahasiswa, df.tanggal_daftar, df.status_seleksi,
                         b.nama_beasiswa, b.nominal_bantuan, p.nama_penyelenggara,
                         m.nim, m.nama_mahasiswa, m.program_studi
                  FROM pendaftaran df
                  JOIN program_beasiswa b ON df.id_beasiswa = b.id
                  JOIN penyelenggara p ON b.id_penyelenggara = p.id
                  JOIN mahasiswa m ON df.id_mahasiswa = m.id
                  ORDER BY df.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_beasiswa, id_mahasiswa, tanggal_daftar, status_seleksi
             FROM pendaftaran
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(int $idBeasiswa, int $idMahasiswa, string $tanggalDaftar, string $statusSeleksi): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pendaftaran (id_beasiswa, id_mahasiswa, tanggal_daftar, status_seleksi)
             VALUES (:id_beasiswa, :id_mahasiswa, :tanggal_daftar, :status_seleksi)'
        );
        return $stmt->execute([
            ':id_beasiswa' => $idBeasiswa,
            ':id_mahasiswa' => $idMahasiswa,
            ':tanggal_daftar' => $tanggalDaftar,
            ':status_seleksi' => $statusSeleksi,
        ]);
    }

    public function update(int $id, int $idBeasiswa, int $idMahasiswa, string $tanggalDaftar, string $statusSeleksi): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pendaftaran
             SET id_beasiswa = :id_beasiswa,
                 id_mahasiswa = :id_mahasiswa,
                 tanggal_daftar = :tanggal_daftar,
                 status_seleksi = :status_seleksi
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_beasiswa' => $idBeasiswa,
            ':id_mahasiswa' => $idMahasiswa,
            ':tanggal_daftar' => $tanggalDaftar,
            ':status_seleksi' => $statusSeleksi,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pendaftaran WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

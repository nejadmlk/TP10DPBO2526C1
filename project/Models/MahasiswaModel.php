<?php

class MahasiswaModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, nim, nama_mahasiswa, program_studi, ipk FROM mahasiswa ORDER BY id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nim, nama_mahasiswa, program_studi, ipk FROM mahasiswa WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $nim, string $namaMahasiswa, string $programStudi, float $ipk): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO mahasiswa (nim, nama_mahasiswa, program_studi, ipk)
             VALUES (:nim, :nama_mahasiswa, :program_studi, :ipk)'
        );
        return $stmt->execute([
            ':nim' => $nim,
            ':nama_mahasiswa' => $namaMahasiswa,
            ':program_studi' => $programStudi,
            ':ipk' => $ipk,
        ]);
    }

    public function update(int $id, string $nim, string $namaMahasiswa, string $programStudi, float $ipk): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE mahasiswa
             SET nim = :nim, nama_mahasiswa = :nama_mahasiswa, program_studi = :program_studi, ipk = :ipk
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nim' => $nim,
            ':nama_mahasiswa' => $namaMahasiswa,
            ':program_studi' => $programStudi,
            ':ipk' => $ipk,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM mahasiswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

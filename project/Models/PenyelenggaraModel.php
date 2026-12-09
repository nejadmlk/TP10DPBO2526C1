<?php

class PenyelenggaraModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, nama_penyelenggara, jenis_instansi, kontak FROM penyelenggara ORDER BY id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nama_penyelenggara, jenis_instansi, kontak FROM penyelenggara WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(string $namaPenyelenggara, string $jenisInstansi, string $kontak): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO penyelenggara (nama_penyelenggara, jenis_instansi, kontak)
             VALUES (:nama_penyelenggara, :jenis_instansi, :kontak)'
        );
        return $stmt->execute([
            ':nama_penyelenggara' => $namaPenyelenggara,
            ':jenis_instansi' => $jenisInstansi,
            ':kontak' => $kontak,
        ]);
    }

    public function update(int $id, string $namaPenyelenggara, string $jenisInstansi, string $kontak): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE penyelenggara
             SET nama_penyelenggara = :nama_penyelenggara, jenis_instansi = :jenis_instansi, kontak = :kontak
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nama_penyelenggara' => $namaPenyelenggara,
            ':jenis_instansi' => $jenisInstansi,
            ':kontak' => $kontak,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM penyelenggara WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

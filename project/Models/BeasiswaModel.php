<?php

class BeasiswaModel
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $query = 'SELECT b.id, b.id_penyelenggara, b.nama_beasiswa, b.nominal_bantuan, b.kuota,
                         p.nama_penyelenggara, p.jenis_instansi
                  FROM program_beasiswa b
                  JOIN penyelenggara p ON b.id_penyelenggara = p.id
                  ORDER BY b.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_penyelenggara, nama_beasiswa, nominal_bantuan, kuota
             FROM program_beasiswa
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(int $idPenyelenggara, string $namaBeasiswa, int $nominalBantuan, int $kuota): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO program_beasiswa (id_penyelenggara, nama_beasiswa, nominal_bantuan, kuota)
             VALUES (:id_penyelenggara, :nama_beasiswa, :nominal_bantuan, :kuota)'
        );
        return $stmt->execute([
            ':id_penyelenggara' => $idPenyelenggara,
            ':nama_beasiswa' => $namaBeasiswa,
            ':nominal_bantuan' => $nominalBantuan,
            ':kuota' => $kuota,
        ]);
    }

    public function update(int $id, int $idPenyelenggara, string $namaBeasiswa, int $nominalBantuan, int $kuota): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE program_beasiswa
             SET id_penyelenggara = :id_penyelenggara,
                 nama_beasiswa = :nama_beasiswa,
                 nominal_bantuan = :nominal_bantuan,
                 kuota = :kuota
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_penyelenggara' => $idPenyelenggara,
            ':nama_beasiswa' => $namaBeasiswa,
            ':nominal_bantuan' => $nominalBantuan,
            ':kuota' => $kuota,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM program_beasiswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

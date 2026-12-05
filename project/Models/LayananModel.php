<?php

class LayananModel{
    public function __construct(private PDO $db) {}

    public function getAll(): array{
        $stmt = $this->db->query(
            'SELECT id_layanan, nama_layanan, harga_per_kg, estimasi_hari, deskripsi
             FROM layanan
             ORDER BY id_layanan ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array{
        $stmt = $this->db->prepare(
            'SELECT id_layanan, nama_layanan, harga_per_kg, estimasi_hari, deskripsi
             FROM layanan
             WHERE id_layanan = :id_layanan'
        );
        $stmt->execute([':id_layanan' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(
        string $namaLayanan,
        float $hargaPerKg,
        int $estimasiHari,
        ?string $deskripsi
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO layanan (nama_layanan, harga_per_kg, estimasi_hari, deskripsi)
             VALUES (:nama_layanan, :harga_per_kg, :estimasi_hari, :deskripsi)'
        );

        return $stmt->execute([
            ':nama_layanan' => $namaLayanan,
            ':harga_per_kg' => $hargaPerKg,
            ':estimasi_hari' => $estimasiHari,
            ':deskripsi' => $deskripsi,
        ]);
    }

    public function update(
        int $id,
        string $namaLayanan,
        float $hargaPerKg,
        int $estimasiHari,
        ?string $deskripsi
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE layanan
             SET nama_layanan = :nama_layanan,
                 harga_per_kg = :harga_per_kg,
                 estimasi_hari = :estimasi_hari,
                 deskripsi = :deskripsi
             WHERE id_layanan = :id_layanan'
        );

        return $stmt->execute([
            ':id_layanan' => $id,
            ':nama_layanan' => $namaLayanan,
            ':harga_per_kg' => $hargaPerKg,
            ':estimasi_hari' => $estimasiHari,
            ':deskripsi' => $deskripsi,
        ]);
    }

    public function delete(int $id): bool{
        $stmt = $this->db->prepare(
            'DELETE FROM layanan WHERE id_layanan = :id_layanan'
        );

        return $stmt->execute([':id_layanan' => $id]);
    }
}

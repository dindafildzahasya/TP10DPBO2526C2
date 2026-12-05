<?php

class PesananModel{
    public function __construct(private PDO $db) {}

    public function getAll(): array{
        $query = 'SELECT p.id_pesanan, p.id_layanan, p.id_pelanggan,
                        p.berat_kg, p.tanggal_masuk, p.tanggal_selesai,
                        p.status_pesanan, p.harga_per_kg, p.total_biaya,
                        l.nama_layanan, pl.nama_pelanggan
                FROM pesanan p
                JOIN layanan l ON p.id_layanan = l.id_layanan
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                ORDER BY p.id_pesanan DESC';

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array{
        $stmt = $this->db->prepare(
            'SELECT id_pesanan, id_layanan, id_pelanggan, berat_kg,
                    tanggal_masuk, tanggal_selesai, status_pesanan,
                    harga_per_kg, total_biaya
            FROM pesanan
            WHERE id_pesanan = :id_pesanan'
        );
        $stmt->execute([':id_pesanan' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(
        int $idLayanan,
        int $idPelanggan,
        float $beratKg,
        ?string $tanggalSelesai,
        string $statusPesanan
    ): bool {
        if ($beratKg <= 0) {
            return false;
        }

        $hargaPerKg = $this->getHargaLayanan($idLayanan);
        if ($hargaPerKg === null) {
            return false;
        }

        $totalBiaya = round($beratKg * $hargaPerKg, 2);

        $stmt = $this->db->prepare(
            'INSERT INTO pesanan
                (id_layanan, id_pelanggan, berat_kg, tanggal_selesai,
                status_pesanan, harga_per_kg, total_biaya)
            VALUES
                (:id_layanan, :id_pelanggan, :berat_kg, :tanggal_selesai,
                :status_pesanan, :harga_per_kg, :total_biaya)'
        );

        return $stmt->execute([
            ':id_layanan' => $idLayanan,
            ':id_pelanggan' => $idPelanggan,
            ':berat_kg' => $beratKg,
            ':tanggal_selesai' => $tanggalSelesai !== '' ? $tanggalSelesai : null,
            ':status_pesanan' => $statusPesanan,
            ':harga_per_kg' => $hargaPerKg,
            ':total_biaya' => $totalBiaya,
        ]);
    }

    public function update(
        int $id,
        int $idLayanan,
        int $idPelanggan,
        float $beratKg,
        ?string $tanggalSelesai,
        string $statusPesanan
    ): bool {
        if ($beratKg <= 0) {
            return false;
        }

        $hargaPerKg = $this->getHargaLayanan($idLayanan);
        if ($hargaPerKg === null) {
            return false;
        }
        $totalBiaya = round($beratKg * $hargaPerKg, 2);

        $stmt = $this->db->prepare(
            'UPDATE pesanan
            SET id_layanan = :id_layanan,
                id_pelanggan = :id_pelanggan,
                berat_kg = :berat_kg,
                tanggal_selesai = :tanggal_selesai,
                status_pesanan = :status_pesanan,
                harga_per_kg = :harga_per_kg,
                total_biaya = :total_biaya
            WHERE id_pesanan = :id_pesanan'
        );

        return $stmt->execute([
            ':id_pesanan' => $id,
            ':id_layanan' => $idLayanan,
            ':id_pelanggan' => $idPelanggan,
            ':berat_kg' => $beratKg,
            ':tanggal_selesai' => $tanggalSelesai !== '' ? $tanggalSelesai : null,
            ':status_pesanan' => $statusPesanan,
            ':harga_per_kg' => $hargaPerKg,
            ':total_biaya' => $totalBiaya,
        ]);
    }

    public function delete(int $id): bool{
        $stmt = $this->db->prepare('DELETE FROM pesanan WHERE id_pesanan = :id_pesanan');
        return $stmt->execute([':id_pesanan' => $id]);
    }

    private function getHargaLayanan(int $idLayanan): ?float{
        $stmt = $this->db->prepare('SELECT harga_per_kg FROM layanan WHERE id_layanan = :id_layanan');
        $stmt->execute([':id_layanan' => $idLayanan]);
        $harga = $stmt->fetchColumn();

        return $harga !== false ? (float) $harga : null;
    }
}

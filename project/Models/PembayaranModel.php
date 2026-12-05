<?php

class PembayaranModel{
    public function __construct(private PDO $db) {}

    public function getAll(): array{
        $query = 'SELECT pb.id_pembayaran, pb.id_pesanan,
                        pb.tanggal_pembayaran, pb.jumlah_bayar,
                        pb.metode_pembayaran, pb.status_pembayaran,
                        p.total_biaya, pl.nama_pelanggan
                FROM pembayaran pb
                JOIN pesanan p ON pb.id_pesanan = p.id_pesanan
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                ORDER BY pb.id_pembayaran DESC';

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array{
        $stmt = $this->db->prepare(
            'SELECT id_pembayaran, id_pesanan, tanggal_pembayaran,
                    jumlah_bayar, metode_pembayaran, status_pembayaran
            FROM pembayaran
            WHERE id_pembayaran = :id_pembayaran'
        );
        $stmt->execute([':id_pembayaran' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(int $idPesanan, float $jumlahBayar, string $metodePembayaran): bool {
        $totalPesanan = $this->getTotalPesanan($idPesanan);

        if ($totalPesanan === null || $jumlahBayar < 0 || $jumlahBayar > $totalPesanan) {
            return false;
        }

        $statusPembayaran = $jumlahBayar >= $totalPesanan ? 'Lunas' : 'Belum Lunas';

        $stmt = $this->db->prepare(
            'INSERT INTO pembayaran (id_pesanan, jumlah_bayar, metode_pembayaran, status_pembayaran)
            VALUES (:id_pesanan, :jumlah_bayar, :metode_pembayaran, :status_pembayaran)'
        );

        return $stmt->execute([
            ':id_pesanan' => $idPesanan,
            ':jumlah_bayar' => $jumlahBayar,
            ':metode_pembayaran' => $metodePembayaran,
            ':status_pembayaran' => $statusPembayaran,
        ]);
    }

    public function update(
        int $id,
        int $idPesanan,
        float $jumlahBayar,
        string $metodePembayaran
    ): bool {
        $totalPesanan = $this->getTotalPesanan($idPesanan);

        if ($totalPesanan === null || $jumlahBayar < 0 || $jumlahBayar > $totalPesanan) {
            return false;
        }

        $statusPembayaran = $jumlahBayar >= $totalPesanan ? 'Lunas' : 'Belum Lunas';

        $stmt = $this->db->prepare(
            'UPDATE pembayaran
            SET id_pesanan = :id_pesanan,
                jumlah_bayar = :jumlah_bayar,
                metode_pembayaran = :metode_pembayaran,
                status_pembayaran = :status_pembayaran
            WHERE id_pembayaran = :id_pembayaran'
        );

        return $stmt->execute([
            ':id_pembayaran' => $id,
            ':id_pesanan' => $idPesanan,
            ':jumlah_bayar' => $jumlahBayar,
            ':metode_pembayaran' => $metodePembayaran,
            ':status_pembayaran' => $statusPembayaran,
        ]);
    }

    public function delete(int $id): bool{
        $stmt = $this->db->prepare(
            'DELETE FROM pembayaran WHERE id_pembayaran = :id_pembayaran'
        );

        return $stmt->execute([':id_pembayaran' => $id]);
    }

    private function getTotalPesanan(int $idPesanan): ?float{
        $stmt = $this->db->prepare(
            'SELECT total_biaya FROM pesanan WHERE id_pesanan = :id_pesanan'
        );
        $stmt->execute([':id_pesanan' => $idPesanan]);
        $total = $stmt->fetchColumn();

        return $total !== false ? (float) $total : null;
    }
}
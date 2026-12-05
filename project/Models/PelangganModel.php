<?php

class PelangganModel{
    public function __construct(private PDO $db) {}

    public function getAll(): array{
        $stmt = $this->db->query(
            'SELECT id_pelanggan, nama_pelanggan, kontak, alamat
            FROM pelanggan
            ORDER BY id_pelanggan ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array{
        $stmt = $this->db->prepare(
            'SELECT id_pelanggan, nama_pelanggan, kontak, alamat
            FROM pelanggan
            WHERE id_pelanggan = :id_pelanggan'
        );
        $stmt->execute([':id_pelanggan' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    public function create(
        string $namaPelanggan,
        string $kontak,
        ?string $alamat
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO pelanggan (nama_pelanggan, kontak, alamat)
            VALUES (:nama_pelanggan, :kontak, :alamat)'
        );

        return $stmt->execute([
            ':nama_pelanggan' => $namaPelanggan,
            ':kontak' => $kontak,
            ':alamat' => $alamat,
        ]);
    }

    public function update(
        int $id,
        string $namaPelanggan,
        string $kontak,
        ?string $alamat
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE pelanggan
            SET nama_pelanggan = :nama_pelanggan,
                kontak = :kontak, alamat = :alamat
            WHERE id_pelanggan = :id_pelanggan'
        );

        return $stmt->execute([
            ':id_pelanggan' => $id,
            ':nama_pelanggan' => $namaPelanggan,
            ':kontak' => $kontak,
            ':alamat' => $alamat,
        ]);
    }

    public function delete(int $id): bool{
        $stmt = $this->db->prepare(
            'DELETE FROM pelanggan WHERE id_pelanggan = :id_pelanggan'
        );

        return $stmt->execute([':id_pelanggan' => $id]);
    }
}
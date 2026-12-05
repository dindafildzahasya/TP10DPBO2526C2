<?php

class PesananViewModel
{
    private const STATUS_PESANAN = [
        'Diterima',
        'Diproses',
        'Siap Diambil',
        'Selesai',
        'Dibatalkan',
    ];

    public function __construct(
        private PesananModel $model,
        private LayananModel $layananModel,
        private PelangganModel $pelangganModel
    ) {}

    public function renderList(?string $message = null): string
    {
        $rows = '';

        foreach ($this->model->getAll() as $pesanan) {
            $id = (int) $pesanan['id_pesanan'];
            $rows .= '<tr>'
                . '<td>#' . $id . '</td>'
                . '<td>' . $this->escape($pesanan['nama_pelanggan']) . '</td>'
                . '<td>' . $this->escape($pesanan['nama_layanan']) . '</td>'
                . '<td>' . $this->formatNumber($pesanan['berat_kg']) . ' kg</td>'
                . '<td>Rp ' . $this->formatNumber($pesanan['total_biaya']) . '</td>'
                . '<td><span class="status status-' . $this->statusClass($pesanan['status_pesanan']) . '">' . $this->escape($pesanan['status_pesanan']) . '</span></td>'
                . '<td>' . $this->escape($pesanan['tanggal_masuk']) . '</td>'
                . '<td class="action-cell">'
                . '<a class="button button-small" href="?entity=pesanan&amp;action=edit&amp;id=' . $id . '">Edit</a>'
                . '<form method="post" action="?entity=pesanan&amp;action=delete" class="inline-form" onsubmit="return confirm(\'Hapus pesanan ini beserta pembayaran terkait?\')">'
                . '<input type="hidden" name="id" value="' . $id . '">'
                . '<button class="button button-small button-danger" type="submit">Hapus</button>'
                . '</form>'
                . '</td>'
                . '</tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="8" class="empty-state">Belum ada data pesanan.</td></tr>';
        }

        return $this->renderTemplate('pesanan_list.html', [
            'ROWS' => $rows,
            'MESSAGE' => $this->escape($message ?? ''),
        ]);
    }

    public function renderForm(?int $id = null, ?string $errorMessage = null): string
    {
        $pesanan = [
            'id_layanan' => '',
            'id_pelanggan' => '',
            'berat_kg' => '',
            'tanggal_selesai' => '',
            'status_pesanan' => 'Diterima',
        ];

        if ($id !== null) {
            $found = $this->model->getById($id);
            if ($found === null) {
                throw new InvalidArgumentException('Data pesanan tidak ditemukan.');
            }
            $pesanan = $found;
            $pesanan['tanggal_selesai'] = $this->toDateTimeLocal($pesanan['tanggal_selesai'] ?? '');
        }

        $layananOptions = '';
        foreach ($this->layananModel->getAll() as $layanan) {
            $selected = (string) $pesanan['id_layanan'] === (string) $layanan['id_layanan'] ? ' selected' : '';
            $layananOptions .= '<option value="' . (int) $layanan['id_layanan'] . '"' . $selected . '>'
                . $this->escape($layanan['nama_layanan'])
                . ' - Rp ' . $this->formatNumber($layanan['harga_per_kg']) . '/kg'
                . '</option>';
        }

        $pelangganOptions = '';
        foreach ($this->pelangganModel->getAll() as $pelanggan) {
            $selected = (string) $pesanan['id_pelanggan'] === (string) $pelanggan['id_pelanggan'] ? ' selected' : '';
            $pelangganOptions .= '<option value="' . (int) $pelanggan['id_pelanggan'] . '"' . $selected . '>'
                . $this->escape($pelanggan['nama_pelanggan'])
                . '</option>';
        }

        $statusOptions = '';
        foreach (self::STATUS_PESANAN as $status) {
            $selected = $pesanan['status_pesanan'] === $status ? ' selected' : '';
            $statusOptions .= '<option value="' . $this->escape($status) . '"' . $selected . '>'
                . $this->escape($status)
                . '</option>';
        }

        return $this->renderTemplate('pesanan_form.html', [
            'FORM_TITLE' => $id === null ? 'Tambah Pesanan' : 'Edit Pesanan',
            'FORM_ACTION' => $id === null
                ? '?entity=pesanan&amp;action=store'
                : '?entity=pesanan&amp;action=update&amp;id=' . $id,
            'ID_FIELD' => $id === null ? '' : '<input type="hidden" name="id" value="' . $id . '">',
            'LAYANAN_OPTIONS' => $layananOptions,
            'PELANGGAN_OPTIONS' => $pelangganOptions,
            'BERAT_KG' => $this->escape($pesanan['berat_kg']),
            'TANGGAL_SELESAI' => $this->escape($pesanan['tanggal_selesai'] ?? ''),
            'STATUS_OPTIONS' => $statusOptions,
            'ERROR_MESSAGE' => $this->escape($errorMessage ?? ''),
        ]);
    }

    public function addPesanan(array $data): bool
    {
        [$idLayanan, $idPelanggan, $berat, $tanggalSelesai, $status] = $this->validateData($data);
        return $this->model->create($idLayanan, $idPelanggan, $berat, $tanggalSelesai, $status);
    }

    public function updatePesanan(int $id, array $data): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pesanan tidak valid.');
        }

        [$idLayanan, $idPelanggan, $berat, $tanggalSelesai, $status] = $this->validateData($data);
        return $this->model->update($id, $idLayanan, $idPelanggan, $berat, $tanggalSelesai, $status);
    }

    public function deletePesanan(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pesanan tidak valid.');
        }

        return $this->model->delete($id);
    }

    private function validateData(array $data): array
    {
        $idLayanan = filter_var($data['id_layanan'] ?? null, FILTER_VALIDATE_INT);
        $idPelanggan = filter_var($data['id_pelanggan'] ?? null, FILTER_VALIDATE_INT);
        $beratInput = $data['berat_kg'] ?? null;
        $tanggalSelesai = trim((string) ($data['tanggal_selesai'] ?? ''));
        $status = trim((string) ($data['status_pesanan'] ?? 'Diterima'));

        if ($idLayanan === false || $idLayanan <= 0 || $this->layananModel->getById($idLayanan) === null) {
            throw new InvalidArgumentException('Silakan pilih layanan yang tersedia.');
        }
        if ($idPelanggan === false || $idPelanggan <= 0 || $this->pelangganModel->getById($idPelanggan) === null) {
            throw new InvalidArgumentException('Silakan pilih pelanggan yang tersedia.');
        }
        if (!is_numeric($beratInput) || (float) $beratInput <= 0) {
            throw new InvalidArgumentException('Berat laundry harus berupa angka lebih dari nol.');
        }
        if (!in_array($status, self::STATUS_PESANAN, true)) {
            throw new InvalidArgumentException('Status pesanan tidak valid.');
        }
        if ($tanggalSelesai !== '') {
            $date = DateTime::createFromFormat('Y-m-d\TH:i', $tanggalSelesai);
            if (!$date || $date->format('Y-m-d\TH:i') !== $tanggalSelesai) {
                throw new InvalidArgumentException('Format tanggal selesai tidak valid.');
            }
            $tanggalSelesai = $date->format('Y-m-d H:i:s');
        } else {
            $tanggalSelesai = null;
        }

        return [$idLayanan, $idPelanggan, (float) $beratInput, $tanggalSelesai, $status];
    }

    private function renderTemplate(string $fileName, array $bindings): string
    {
        $path = __DIR__ . '/../Views/' . basename($fileName);
        $template = file_get_contents($path);

        if ($template === false) {
            throw new RuntimeException('Template ' . $fileName . ' belum tersedia. Template akan dibuat pada tahap Views.');
        }

        foreach ($bindings as $key => $value) {
            $template = str_replace('{{' . $key . '}}', (string) $value, $template);
        }

        return $template;
    }

    private function escape(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function formatNumber(mixed $value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }

    private function statusClass(string $status): string
    {
        return strtolower(str_replace(' ', '-', $status));
    }

    private function toDateTimeLocal(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $timestamp = strtotime($value);
        return $timestamp === false ? '' : date('Y-m-d\TH:i', $timestamp);
    }
}

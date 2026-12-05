<?php

class PembayaranViewModel{
    private const METODE_PEMBAYARAN = ['Tunai', 'Transfer', 'QRIS', 'E-Wallet',];

    public function __construct(
        private PembayaranModel $model,
        private PesananModel $pesananModel
    ) {}

    public function renderList(?string $message = null): string{
        $rows = '';

        foreach ($this->model->getAll() as $pembayaran) {
            $id = (int) $pembayaran['id_pembayaran'];
            $rows .= '<tr>'
                . '<td>' . $id . '</td>'
                . '<td>#' . (int) $pembayaran['id_pesanan'] . '</td>'
                . '<td>' . $this->escape($pembayaran['nama_pelanggan']) . '</td>'
                . '<td>Rp ' . $this->formatNumber($pembayaran['total_biaya']) . '</td>'
                . '<td>Rp ' . $this->formatNumber($pembayaran['jumlah_bayar']) . '</td>'
                . '<td>' . $this->escape($pembayaran['metode_pembayaran']) . '</td>'
                . '<td><span class="status status-' . $this->statusClass($pembayaran['status_pembayaran']) . '">' . $this->escape($pembayaran['status_pembayaran']) . '</span></td>'
                . '<td>' . $this->escape($pembayaran['tanggal_pembayaran']) . '</td>'
                . '<td class="action-cell">'
                . '<a class="button button-small" href="?entity=pembayaran&amp;action=edit&amp;id=' . $id . '">Edit</a>'
                . '<form method="post" action="?entity=pembayaran&amp;action=delete" class="inline-form" onsubmit="return confirm(\'Hapus catatan pembayaran ini?\')">'
                . '<input type="hidden" name="id" value="' . $id . '">'
                . '<button class="button button-small button-danger" type="submit">Hapus</button>'
                . '</form>'
                . '</td>'
                . '</tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="9" class="empty-state">Belum ada data pembayaran.</td></tr>';
        }

        return $this->renderTemplate('pembayaran_list.html', [
            'ROWS' => $rows,
            'MESSAGE' => $this->escape($message ?? ''),
        ]);
    }

    public function renderForm(?int $id = null, ?string $errorMessage = null): string{
        $pembayaran = [
            'id_pesanan' => '',
            'jumlah_bayar' => '0',
            'metode_pembayaran' => 'Tunai',
        ];

        if ($id !== null) {
            $found = $this->model->getById($id);
            if ($found === null) {
                throw new InvalidArgumentException('Data pembayaran tidak ditemukan.');
            }
            $pembayaran = $found;
        }

        $usedOrderIds = [];
        foreach ($this->model->getAll() as $existingPayment) {
            $existingPaymentId = (int) $existingPayment['id_pembayaran'];
            if ($id !== null && $existingPaymentId === $id) {
                continue;
            }
            $usedOrderIds[] = (int) $existingPayment['id_pesanan'];
        }

        $pesananOptions = '';
        foreach ($this->pesananModel->getAll() as $pesanan) {
            $orderId = (int) $pesanan['id_pesanan'];
            $isCurrentOrder = (string) $pembayaran['id_pesanan'] === (string) $orderId;
            if (in_array($orderId, $usedOrderIds, true) && !$isCurrentOrder) {
                continue;
            }

            $selected = $isCurrentOrder ? ' selected' : '';
            $label = '#' . $orderId . ' - ' . $pesanan['nama_pelanggan']
                . ' - Rp ' . $this->formatNumber($pesanan['total_biaya']);
            $pesananOptions .= '<option value="' . $orderId . '"' . $selected . '>'
                . $this->escape($label)
                . '</option>';
        }

        $metodeOptions = '';
        foreach (self::METODE_PEMBAYARAN as $metode) {
            $selected = $pembayaran['metode_pembayaran'] === $metode ? ' selected' : '';
            $metodeOptions .= '<option value="' . $this->escape($metode) . '"' . $selected . '>'
                . $this->escape($metode)
                . '</option>';
        }

        return $this->renderTemplate('pembayaran_form.html', [
            'FORM_TITLE' => $id === null ? 'Tambah Pembayaran' : 'Edit Pembayaran',
            'FORM_ACTION' => $id === null
                ? '?entity=pembayaran&amp;action=store'
                : '?entity=pembayaran&amp;action=update&amp;id=' . $id,
            'ID_FIELD' => $id === null ? '' : '<input type="hidden" name="id" value="' . $id . '">',
            'PESANAN_OPTIONS' => $pesananOptions,
            'JUMLAH_BAYAR' => $this->escape($pembayaran['jumlah_bayar']),
            'METODE_OPTIONS' => $metodeOptions,
            'ERROR_MESSAGE' => $this->escape($errorMessage ?? ''),
        ]);
    }

    public function addPembayaran(array $data): bool{
        [$idPesanan, $jumlahBayar, $metode] = $this->validateData($data);
        return $this->model->create($idPesanan, $jumlahBayar, $metode);
    }

    public function updatePembayaran(int $id, array $data): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pembayaran tidak valid.');
        }

        [$idPesanan, $jumlahBayar, $metode] = $this->validateData($data);
        return $this->model->update($id, $idPesanan, $jumlahBayar, $metode);
    }

    public function deletePembayaran(int $id): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pembayaran tidak valid.');
        }

        return $this->model->delete($id);
    }

    private function validateData(array $data): array{
        $idPesanan = filter_var($data['id_pesanan'] ?? null, FILTER_VALIDATE_INT);
        $jumlahInput = $data['jumlah_bayar'] ?? null;
        $metode = trim((string) ($data['metode_pembayaran'] ?? ''));

        if ($idPesanan === false || $idPesanan <= 0) {
            throw new InvalidArgumentException('Silakan pilih pesanan yang valid.');
        }
        if (!is_numeric($jumlahInput) || (float) $jumlahInput < 0) {
            throw new InvalidArgumentException('Jumlah pembayaran harus berupa angka nol atau lebih.');
        }
        if (!in_array($metode, self::METODE_PEMBAYARAN, true)) {
            throw new InvalidArgumentException('Metode pembayaran tidak valid.');
        }

        $pesanan = $this->pesananModel->getById($idPesanan);
        if ($pesanan === null) {
            throw new InvalidArgumentException('Pesanan yang dipilih tidak ditemukan.');
        }
        if ((float) $jumlahInput > (float) $pesanan['total_biaya']) {
            throw new InvalidArgumentException('Jumlah pembayaran tidak boleh melebihi total biaya pesanan.');
        }

        return [$idPesanan, (float) $jumlahInput, $metode];
    }

    private function renderTemplate(string $fileName, array $bindings): string{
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

    private function escape(mixed $value): string{
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function formatNumber(mixed $value): string{
        return number_format((float) $value, 0, ',', '.');
    }

    private function statusClass(string $status): string{
        return strtolower(str_replace(' ', '-', $status));
    }
}

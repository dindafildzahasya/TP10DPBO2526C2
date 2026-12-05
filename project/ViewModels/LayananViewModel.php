<?php

class LayananViewModel{
    public function __construct(private LayananModel $model) {}

    public function renderList(?string $message = null): string{
        $rows = '';

        foreach ($this->model->getAll() as $layanan) {
            $id = (int) $layanan['id_layanan'];
            $rows .= '<tr>'
                . '<td>' . $id . '</td>'
                . '<td>' . $this->escape($layanan['nama_layanan']) . '</td>'
                . '<td>Rp ' . $this->formatNumber($layanan['harga_per_kg']) . '</td>'
                . '<td>' . (int) $layanan['estimasi_hari'] . ' hari</td>'
                . '<td>' . $this->escape($layanan['deskripsi'] ?? '-') . '</td>'
                . '<td class="action-cell">'
                . '<a class="button button-small" href="?entity=layanan&amp;action=edit&amp;id=' . $id . '">Edit</a>'
                . '<form method="post" action="?entity=layanan&amp;action=delete" class="inline-form" onsubmit="return confirm(\'Hapus layanan ini?\')">'
                . '<input type="hidden" name="id" value="' . $id . '">'
                . '<button class="button button-small button-danger" type="submit">Hapus</button>'
                . '</form>'
                . '</td>'
                . '</tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="6" class="empty-state">Belum ada data layanan.</td></tr>';
        }

        return $this->renderTemplate('layanan_list.html', [
            'ROWS' => $rows,
            'MESSAGE' => $this->escape($message ?? ''),
        ]);
    }

    public function renderForm(?int $id = null, ?string $errorMessage = null): string{
        $layanan = [
            'nama_layanan' => '',
            'harga_per_kg' => '',
            'estimasi_hari' => '1',
            'deskripsi' => '',
        ];

        if ($id !== null) {
            $found = $this->model->getById($id);
            if ($found === null) {
                throw new InvalidArgumentException('Data layanan tidak ditemukan.');
            }
            $layanan = $found;
        }

        return $this->renderTemplate('layanan_form.html', [
            'FORM_TITLE' => $id === null ? 'Tambah Layanan' : 'Edit Layanan',
            'FORM_ACTION' => $id === null
                ? '?entity=layanan&amp;action=store'
                : '?entity=layanan&amp;action=update&amp;id=' . $id,
            'ID_FIELD' => $id === null ? '' : '<input type="hidden" name="id" value="' . $id . '">',
            'NAMA_LAYANAN' => $this->escape($layanan['nama_layanan']),
            'HARGA_PER_KG' => $this->escape($layanan['harga_per_kg']),
            'ESTIMASI_HARI' => $this->escape($layanan['estimasi_hari']),
            'DESKRIPSI' => $this->escape($layanan['deskripsi'] ?? ''),
            'ERROR_MESSAGE' => $this->escape($errorMessage ?? ''),
        ]);
    }

    public function addLayanan(array $data): bool{
        [$nama, $harga, $estimasi, $deskripsi] = $this->validateData($data);
        return $this->model->create($nama, $harga, $estimasi, $deskripsi);
    }

    public function updateLayanan(int $id, array $data): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID layanan tidak valid.');
        }

        [$nama, $harga, $estimasi, $deskripsi] = $this->validateData($data);
        return $this->model->update($id, $nama, $harga, $estimasi, $deskripsi);
    }

    public function deleteLayanan(int $id): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID layanan tidak valid.');
        }

        return $this->model->delete($id);
    }

    private function validateData(array $data): array{
        $nama = trim((string) ($data['nama_layanan'] ?? ''));
        $hargaInput = $data['harga_per_kg'] ?? null;
        $estimasiInput = $data['estimasi_hari'] ?? null;
        $deskripsi = trim((string) ($data['deskripsi'] ?? ''));

        if ($nama === '') {
            throw new InvalidArgumentException('Nama layanan wajib diisi.');
        }
        if (!is_numeric($hargaInput) || (float) $hargaInput <= 0) {
            throw new InvalidArgumentException('Harga per kilogram harus berupa angka lebih dari nol.');
        }
        if (filter_var($estimasiInput, FILTER_VALIDATE_INT) === false || (int) $estimasiInput <= 0) {
            throw new InvalidArgumentException('Estimasi hari harus berupa bilangan bulat lebih dari nol.');
        }

        return [$nama, (float) $hargaInput, (int) $estimasiInput, $deskripsi !== '' ? $deskripsi : null];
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
}

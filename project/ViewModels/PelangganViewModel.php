<?php

class PelangganViewModel{
    public function __construct(private PelangganModel $model) {}

    public function renderList(?string $message = null): string{
        $rows = '';

        foreach ($this->model->getAll() as $pelanggan) {
            $id = (int) $pelanggan['id_pelanggan'];
            $rows .= '<tr>'
                . '<td>' . $id . '</td>'
                . '<td>' . $this->escape($pelanggan['nama_pelanggan']) . '</td>'
                . '<td>' . $this->escape($pelanggan['kontak']) . '</td>'
                . '<td>' . $this->escape($pelanggan['alamat'] ?? '-') . '</td>'
                . '<td class="action-cell">'
                . '<a class="button button-small" href="?entity=pelanggan&amp;action=edit&amp;id=' . $id . '">Edit</a>'
                . '<form method="post" action="?entity=pelanggan&amp;action=delete" class="inline-form" onsubmit="return confirm(\'Hapus pelanggan ini beserta pesanan terkait?\')">'
                . '<input type="hidden" name="id" value="' . $id . '">'
                . '<button class="button button-small button-danger" type="submit">Hapus</button>'
                . '</form>'
                . '</td>'
                . '</tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="5" class="empty-state">Belum ada data pelanggan.</td></tr>';
        }

        return $this->renderTemplate('pelanggan_list.html', [
            'ROWS' => $rows,
            'MESSAGE' => $this->escape($message ?? ''),
        ]);
    }

    public function renderForm(?int $id = null, ?string $errorMessage = null): string{
        $pelanggan = [
            'nama_pelanggan' => '',
            'kontak' => '',
            'alamat' => '',
        ];

        if ($id !== null) {
            $found = $this->model->getById($id);
            if ($found === null) {
                throw new InvalidArgumentException('Data pelanggan tidak ditemukan.');
            }
            $pelanggan = $found;
        }

        return $this->renderTemplate('pelanggan_form.html', [
            'FORM_TITLE' => $id === null ? 'Tambah Pelanggan' : 'Edit Pelanggan',
            'FORM_ACTION' => $id === null
                ? '?entity=pelanggan&amp;action=store'
                : '?entity=pelanggan&amp;action=update&amp;id=' . $id,
            'ID_FIELD' => $id === null ? '' : '<input type="hidden" name="id" value="' . $id . '">',
            'NAMA_PELANGGAN' => $this->escape($pelanggan['nama_pelanggan']),
            'KONTAK' => $this->escape($pelanggan['kontak']),
            'ALAMAT' => $this->escape($pelanggan['alamat'] ?? ''),
            'ERROR_MESSAGE' => $this->escape($errorMessage ?? ''),
        ]);
    }

    public function addPelanggan(array $data): bool{
        [$nama, $kontak, $alamat] = $this->validateData($data);
        return $this->model->create($nama, $kontak, $alamat);
    }

    public function updatePelanggan(int $id, array $data): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pelanggan tidak valid.');
        }

        [$nama, $kontak, $alamat] = $this->validateData($data);
        return $this->model->update($id, $nama, $kontak, $alamat);
    }

    public function deletePelanggan(int $id): bool{
        if ($id <= 0) {
            throw new InvalidArgumentException('ID pelanggan tidak valid.');
        }

        return $this->model->delete($id);
    }

    private function validateData(array $data): array{
        $nama = trim((string) ($data['nama_pelanggan'] ?? ''));
        $kontak = trim((string) ($data['kontak'] ?? ''));
        $alamat = trim((string) ($data['alamat'] ?? ''));

        if ($nama === '') {
            throw new InvalidArgumentException('Nama pelanggan wajib diisi.');
        }
        if ($kontak === '') {
            throw new InvalidArgumentException('Kontak pelanggan wajib diisi.');
        }
        if (mb_strlen($nama) > 100) {
            throw new InvalidArgumentException('Nama pelanggan maksimal 100 karakter.');
        }
        if (mb_strlen($kontak) > 50) {
            throw new InvalidArgumentException('Kontak pelanggan maksimal 50 karakter.');
        }

        return [$nama, $kontak, $alamat !== '' ? $alamat : null];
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
}

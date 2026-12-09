<?php

require_once __DIR__ . '/BaseViewModel.php';

class BukuViewModel extends BaseViewModel
{
    public function __construct(
        private BukuModel $bukuModel,
        private KategoriModel $kategoriModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $bukus = $this->bukuModel->getAll();
        $rowsHtml = '';

        foreach ($bukus as $item) {
            $id = (int) $item['id'];
            $judul = $this->escape((string) $item['judul']);
            $penulis = $this->escape((string) $item['penulis']);
            $kategori = $this->escape((string) $item['nama_kategori']);
            $kodeRak = $this->escape((string) $item['kode_rak']);
            $stok = (int) $item['stok'];
            $actions = $this->buildRowActions('buku', $id, 'Yakin ingin menghapus buku ini?');

            $rowsHtml .= "<tr>
                <td>{$judul}</td>
                <td>{$penulis}</td>
                <td>{$kategori} <span class=\"badge badge-rak\">{$kodeRak}</span></td>
                <td>{$stok} eks.</td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Koleksi Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{buku_rows}}' => $rowsHtml ?: '<tr><td colspan="5" class="empty-row">Data buku masih kosong.</td></tr>',
        ], 'buku');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $buku = $id !== null ? $this->bukuModel->getById($id) : null;
        $isEdit = $buku !== null;

        $selectedKategoriId = $isEdit ? (int) $buku['id_kategori'] : null;
        $kategoriOptions = '';

        foreach ($this->kategoriModel->getAll() as $kategori) {
            $kategoriId = (int) $kategori['id'];
            $selected = $kategoriId === $selectedKategoriId ? ' selected' : '';
            $label = $this->escape((string) $kategori['nama_kategori'])
                . ' (' . $this->escape((string) $kategori['kode_rak']) . ')';
            $kategoriOptions .= "<option value=\"{$kategoriId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Buku' : 'Tambah Buku';
        $formAction = $isEdit
            ? 'index.php?entity=buku&action=update&id=' . (int) $buku['id']
            : 'index.php?entity=buku&action=save';
        $judul = $isEdit ? $this->escape((string) $buku['judul']) : '';
        $penulis = $isEdit ? $this->escape((string) $buku['penulis']) : '';
        $stok = $isEdit ? $this->escape((string) $buku['stok']) : '1';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{kategori_options}}' => $kategoriOptions,
            '{{judul}}' => $judul,
            '{{penulis}}' => $penulis,
            '{{stok}}' => $stok,
        ], 'buku');
    }

    public function addBuku(int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        return $this->bukuModel->create($idKategori, $judul, $penulis, $stok);
    }

    public function updateBuku(int $id, int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        return $this->bukuModel->update($id, $idKategori, $judul, $penulis, $stok);
    }

    public function deleteBuku(int $id): bool
    {
        return $this->bukuModel->delete($id);
    }
}

<?php

require_once __DIR__ . '/BaseViewModel.php';

class KategoriViewModel extends BaseViewModel
{
    public function __construct(private KategoriModel $model) {}

    public function renderList(string $viewPath): string
    {
        $kategoris = $this->model->getAll();
        $rowsHtml = '';

        foreach ($kategoris as $item) {
            $id = (int) $item['id'];
            $namaKategori = $this->escape((string) $item['nama_kategori']);
            $kodeRak = $this->escape((string) $item['kode_rak']);
            $actions = $this->buildRowActions('kategori', $id, 'Yakin ingin menghapus kategori ini?');

            $rowsHtml .= "<tr>
                <td>{$namaKategori}</td>
                <td><span class=\"badge badge-rak\">{$kodeRak}</span></td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Kategori Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kategori_rows}}' => $rowsHtml ?: '<tr><td colspan="3" class="empty-row">Data kategori masih kosong.</td></tr>',
        ], 'kategori');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $kategori = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $kategori !== null;

        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        $formAction = $isEdit
            ? 'index.php?entity=kategori&action=update&id=' . (int) $kategori['id']
            : 'index.php?entity=kategori&action=save';
        $namaKategori = $isEdit ? $this->escape((string) $kategori['nama_kategori']) : '';
        $kodeRak = $isEdit ? $this->escape((string) $kategori['kode_rak']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_kategori}}' => $namaKategori,
            '{{kode_rak}}' => $kodeRak,
        ], 'kategori');
    }

    public function addKategori(string $namaKategori, string $kodeRak): bool
    {
        return $this->model->create($namaKategori, $kodeRak);
    }

    public function updateKategori(int $id, string $namaKategori, string $kodeRak): bool
    {
        return $this->model->update($id, $namaKategori, $kodeRak);
    }

    public function deleteKategori(int $id): bool
    {
        return $this->model->delete($id);
    }
}

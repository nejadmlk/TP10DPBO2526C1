<?php

require_once __DIR__ . '/BaseViewModel.php';

class PenyelenggaraViewModel extends BaseViewModel
{
    private const JENIS_LIST = ['Pemerintah', 'Lembaga Negara', 'BUMN', 'Swasta', 'Universitas'];

    public function __construct(private PenyelenggaraModel $model) {}

    public function renderList(string $viewPath): string
    {
        $penyelenggaras = $this->model->getAll();
        $rowsHtml = '';

        foreach ($penyelenggaras as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_penyelenggara']);
            $jenis = $this->escape((string) $item['jenis_instansi']);
            $kontak = $this->escape((string) $item['kontak']);
            $actions = $this->buildRowActions('penyelenggara', $id, 'Yakin ingin menghapus penyelenggara ini?');

            $rowsHtml .= "<tr>
                <td>{$nama}</td>
                <td><span class=\"badge\">{$jenis}</span></td>
                <td>{$kontak}</td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Penyelenggara';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{penyelenggara_rows}}' => $rowsHtml ?: '<tr><td colspan="4" class="empty-row">Data penyelenggara masih kosong.</td></tr>',
        ], 'penyelenggara');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $penyelenggara = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $penyelenggara !== null;

        $selectedJenis = $isEdit ? (string) $penyelenggara['jenis_instansi'] : '';
        $jenisOptions = '';
        foreach (self::JENIS_LIST as $jenisOption) {
            $selected = $jenisOption === $selectedJenis ? ' selected' : '';
            $safeJenis = $this->escape($jenisOption);
            $jenisOptions .= "<option value=\"{$safeJenis}\"{$selected}>{$safeJenis}</option>";
        }

        $formTitle = $isEdit ? 'Edit Penyelenggara' : 'Tambah Penyelenggara';
        $formAction = $isEdit
            ? 'index.php?entity=penyelenggara&action=update&id=' . (int) $penyelenggara['id']
            : 'index.php?entity=penyelenggara&action=save';
        $namaPenyelenggara = $isEdit ? $this->escape((string) $penyelenggara['nama_penyelenggara']) : '';
        $kontak = $isEdit ? $this->escape((string) $penyelenggara['kontak']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_penyelenggara}}' => $namaPenyelenggara,
            '{{jenis_options}}' => $jenisOptions,
            '{{kontak}}' => $kontak,
        ], 'penyelenggara');
    }

    public function addPenyelenggara(string $namaPenyelenggara, string $jenisInstansi, string $kontak): bool
    {
        return $this->model->create($namaPenyelenggara, $jenisInstansi, $kontak);
    }

    public function updatePenyelenggara(int $id, string $namaPenyelenggara, string $jenisInstansi, string $kontak): bool
    {
        return $this->model->update($id, $namaPenyelenggara, $jenisInstansi, $kontak);
    }

    public function deletePenyelenggara(int $id): bool
    {
        return $this->model->delete($id);
    }
}

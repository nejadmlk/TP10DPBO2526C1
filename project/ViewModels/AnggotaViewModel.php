<?php

require_once __DIR__ . '/BaseViewModel.php';

class AnggotaViewModel extends BaseViewModel
{
    public function __construct(private AnggotaModel $model) {}

    public function renderList(string $viewPath): string
    {
        $anggotas = $this->model->getAll();
        $rowsHtml = '';

        foreach ($anggotas as $item) {
            $id = (int) $item['id'];
            $namaAnggota = $this->escape((string) $item['nama_anggota']);
            $email = $this->escape((string) $item['email']);
            $noTelepon = $this->escape((string) $item['no_telepon']);
            $actions = $this->buildRowActions('anggota', $id, 'Yakin ingin menghapus anggota ini?');

            $rowsHtml .= "<tr>
                <td>{$namaAnggota}</td>
                <td>{$email}</td>
                <td>{$noTelepon}</td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Anggota Perpustakaan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{anggota_rows}}' => $rowsHtml ?: '<tr><td colspan="4" class="empty-row">Data anggota masih kosong.</td></tr>',
        ], 'anggota');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $anggota = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $anggota !== null;

        $formTitle = $isEdit ? 'Edit Anggota' : 'Tambah Anggota';
        $formAction = $isEdit
            ? 'index.php?entity=anggota&action=update&id=' . (int) $anggota['id']
            : 'index.php?entity=anggota&action=save';
        $namaAnggota = $isEdit ? $this->escape((string) $anggota['nama_anggota']) : '';
        $email = $isEdit ? $this->escape((string) $anggota['email']) : '';
        $noTelepon = $isEdit ? $this->escape((string) $anggota['no_telepon']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_anggota}}' => $namaAnggota,
            '{{email}}' => $email,
            '{{no_telepon}}' => $noTelepon,
        ], 'anggota');
    }

    public function addAnggota(string $namaAnggota, string $email, string $noTelepon): bool
    {
        return $this->model->create($namaAnggota, $email, $noTelepon);
    }

    public function updateAnggota(int $id, string $namaAnggota, string $email, string $noTelepon): bool
    {
        return $this->model->update($id, $namaAnggota, $email, $noTelepon);
    }

    public function deleteAnggota(int $id): bool
    {
        return $this->model->delete($id);
    }
}

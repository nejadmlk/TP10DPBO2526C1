<?php

require_once __DIR__ . '/BaseViewModel.php';

class MahasiswaViewModel extends BaseViewModel
{
    public function __construct(private MahasiswaModel $model) {}

    public function renderList(string $viewPath): string
    {
        $mahasiswas = $this->model->getAll();
        $rowsHtml = '';

        foreach ($mahasiswas as $item) {
            $id = (int) $item['id'];
            $nim = $this->escape((string) $item['nim']);
            $nama = $this->escape((string) $item['nama_mahasiswa']);
            $prodi = $this->escape((string) $item['program_studi']);
            $ipk = number_format((float) $item['ipk'], 2, '.', '');
            $actions = $this->buildRowActions('mahasiswa', $id, 'Yakin ingin menghapus data mahasiswa ini?');

            $rowsHtml .= "<tr>
                <td>{$nim}</td>
                <td>{$nama}</td>
                <td>{$prodi}</td>
                <td>{$ipk}</td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Mahasiswa';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{mahasiswa_rows}}' => $rowsHtml ?: '<tr><td colspan="5" class="empty-row">Data mahasiswa masih kosong.</td></tr>',
        ], 'mahasiswa');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $mahasiswa = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $mahasiswa !== null;

        $formTitle = $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
        $formAction = $isEdit
            ? 'index.php?entity=mahasiswa&action=update&id=' . (int) $mahasiswa['id']
            : 'index.php?entity=mahasiswa&action=save';
        $nim = $isEdit ? $this->escape((string) $mahasiswa['nim']) : '';
        $namaMahasiswa = $isEdit ? $this->escape((string) $mahasiswa['nama_mahasiswa']) : '';
        $programStudi = $isEdit ? $this->escape((string) $mahasiswa['program_studi']) : '';
        $ipk = $isEdit ? $this->escape(number_format((float) $mahasiswa['ipk'], 2, '.', '')) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nim}}' => $nim,
            '{{nama_mahasiswa}}' => $namaMahasiswa,
            '{{program_studi}}' => $programStudi,
            '{{ipk}}' => $ipk,
        ], 'mahasiswa');
    }

    public function addMahasiswa(string $nim, string $namaMahasiswa, string $programStudi, float $ipk): bool
    {
        return $this->model->create($nim, $namaMahasiswa, $programStudi, $ipk);
    }

    public function updateMahasiswa(int $id, string $nim, string $namaMahasiswa, string $programStudi, float $ipk): bool
    {
        return $this->model->update($id, $nim, $namaMahasiswa, $programStudi, $ipk);
    }

    public function deleteMahasiswa(int $id): bool
    {
        return $this->model->delete($id);
    }
}

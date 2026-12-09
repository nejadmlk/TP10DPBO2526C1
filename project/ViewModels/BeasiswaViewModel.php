<?php

require_once __DIR__ . '/BaseViewModel.php';

class BeasiswaViewModel extends BaseViewModel
{
    public function __construct(
        private BeasiswaModel $beasiswaModel,
        private PenyelenggaraModel $penyelenggaraModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $beasiswas = $this->beasiswaModel->getAll();
        $rowsHtml = '';

        foreach ($beasiswas as $item) {
            $id = (int) $item['id'];
            $namaBeasiswa = $this->escape((string) $item['nama_beasiswa']);
            $penyelenggara = $this->escape((string) $item['nama_penyelenggara']);
            $nominal = 'Rp ' . number_format((int) $item['nominal_bantuan'], 0, ',', '.');
            $kuota = (int) $item['kuota'];
            $actions = $this->buildRowActions('beasiswa', $id, 'Yakin ingin menghapus program beasiswa ini?');

            $rowsHtml .= "<tr>
                <td>{$namaBeasiswa}</td>
                <td>{$penyelenggara}</td>
                <td>{$nominal}</td>
                <td>{$kuota} orang</td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Program Beasiswa';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{beasiswa_rows}}' => $rowsHtml ?: '<tr><td colspan="5" class="empty-row">Data program beasiswa masih kosong.</td></tr>',
        ], 'beasiswa');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $beasiswa = $id !== null ? $this->beasiswaModel->getById($id) : null;
        $isEdit = $beasiswa !== null;

        $selectedPenyelenggaraId = $isEdit ? (int) $beasiswa['id_penyelenggara'] : null;
        $penyelenggaraOptions = '';

        foreach ($this->penyelenggaraModel->getAll() as $penyelenggara) {
            $penyelenggaraId = (int) $penyelenggara['id'];
            $selected = $penyelenggaraId === $selectedPenyelenggaraId ? ' selected' : '';
            $label = $this->escape((string) $penyelenggara['nama_penyelenggara'])
                . ' (' . $this->escape((string) $penyelenggara['jenis_instansi']) . ')';
            $penyelenggaraOptions .= "<option value=\"{$penyelenggaraId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Program Beasiswa' : 'Tambah Program Beasiswa';
        $formAction = $isEdit
            ? 'index.php?entity=beasiswa&action=update&id=' . (int) $beasiswa['id']
            : 'index.php?entity=beasiswa&action=save';
        $namaBeasiswa = $isEdit ? $this->escape((string) $beasiswa['nama_beasiswa']) : '';
        $nominalBantuan = $isEdit ? $this->escape((string) $beasiswa['nominal_bantuan']) : '';
        $kuota = $isEdit ? $this->escape((string) $beasiswa['kuota']) : '10';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{penyelenggara_options}}' => $penyelenggaraOptions,
            '{{nama_beasiswa}}' => $namaBeasiswa,
            '{{nominal_bantuan}}' => $nominalBantuan,
            '{{kuota}}' => $kuota,
        ], 'beasiswa');
    }

    public function addBeasiswa(int $idPenyelenggara, string $namaBeasiswa, int $nominalBantuan, int $kuota): bool
    {
        return $this->beasiswaModel->create($idPenyelenggara, $namaBeasiswa, $nominalBantuan, $kuota);
    }

    public function updateBeasiswa(int $id, int $idPenyelenggara, string $namaBeasiswa, int $nominalBantuan, int $kuota): bool
    {
        return $this->beasiswaModel->update($id, $idPenyelenggara, $namaBeasiswa, $nominalBantuan, $kuota);
    }

    public function deleteBeasiswa(int $id): bool
    {
        return $this->beasiswaModel->delete($id);
    }
}

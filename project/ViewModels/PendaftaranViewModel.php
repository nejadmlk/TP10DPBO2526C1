<?php

require_once __DIR__ . '/BaseViewModel.php';

class PendaftaranViewModel extends BaseViewModel
{
    private const STATUS_LIST = ['Menunggu', 'Lolos', 'Ditolak'];

    public function __construct(
        private PendaftaranModel $pendaftaranModel,
        private BeasiswaModel $beasiswaModel,
        private MahasiswaModel $mahasiswaModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $pendaftarans = $this->pendaftaranModel->getAll();
        $rowsHtml = '';

        foreach ($pendaftarans as $item) {
            $id = (int) $item['id'];
            $mahasiswa = $this->escape((string) $item['nama_mahasiswa'])
                . ' <span class="text-muted">(' . $this->escape((string) $item['nim']) . ')</span>';
            $beasiswa = $this->escape((string) $item['nama_beasiswa'])
                . ' <span class="text-muted">- ' . $this->escape((string) $item['nama_penyelenggara']) . '</span>';
            $tanggalDaftar = $this->escape((string) $item['tanggal_daftar']);
            $status = (string) $item['status_seleksi'];
            $statusEscaped = $this->escape($status);
            $statusClass = match ($status) {
                'Lolos' => 'badge-dark',
                'Ditolak' => 'badge-muted',
                default => 'badge',
            };
            $actions = $this->buildRowActions('pendaftaran', $id, 'Yakin ingin menghapus data pendaftaran ini?');

            $rowsHtml .= "<tr>
                <td>{$mahasiswa}</td>
                <td>{$beasiswa}</td>
                <td>{$tanggalDaftar}</td>
                <td><span class=\"{$statusClass}\">{$statusEscaped}</span></td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Pendaftaran Beasiswa';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pendaftaran_rows}}' => $rowsHtml ?: '<tr><td colspan="5" class="empty-row">Data pendaftaran masih kosong.</td></tr>',
        ], 'pendaftaran');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $pendaftaran = $id !== null ? $this->pendaftaranModel->getById($id) : null;
        $isEdit = $pendaftaran !== null;

        $selectedMahasiswaId = $isEdit ? (int) $pendaftaran['id_mahasiswa'] : null;
        $selectedBeasiswaId = $isEdit ? (int) $pendaftaran['id_beasiswa'] : null;
        $selectedStatus = $isEdit ? (string) $pendaftaran['status_seleksi'] : 'Menunggu';

        $mahasiswaOptions = '';
        foreach ($this->mahasiswaModel->getAll() as $mahasiswa) {
            $mahasiswaId = (int) $mahasiswa['id'];
            $selected = $mahasiswaId === $selectedMahasiswaId ? ' selected' : '';
            $label = $this->escape((string) $mahasiswa['nim']) . ' - ' . $this->escape((string) $mahasiswa['nama_mahasiswa']);
            $mahasiswaOptions .= "<option value=\"{$mahasiswaId}\"{$selected}>{$label}</option>";
        }

        $beasiswaOptions = '';
        foreach ($this->beasiswaModel->getAll() as $beasiswa) {
            $beasiswaId = (int) $beasiswa['id'];
            $selected = $beasiswaId === $selectedBeasiswaId ? ' selected' : '';
            $label = $this->escape((string) $beasiswa['nama_beasiswa'])
                . ' (' . $this->escape((string) $beasiswa['nama_penyelenggara']) . ')';
            $beasiswaOptions .= "<option value=\"{$beasiswaId}\"{$selected}>{$label}</option>";
        }

        $statusOptions = '';
        foreach (self::STATUS_LIST as $statusOption) {
            $selected = $statusOption === $selectedStatus ? ' selected' : '';
            $safeStatus = $this->escape($statusOption);
            $statusOptions .= "<option value=\"{$safeStatus}\"{$selected}>{$safeStatus}</option>";
        }

        $formTitle = $isEdit ? 'Edit Pendaftaran' : 'Tambah Pendaftaran';
        $formAction = $isEdit
            ? 'index.php?entity=pendaftaran&action=update&id=' . (int) $pendaftaran['id']
            : 'index.php?entity=pendaftaran&action=save';
        $tanggalDaftar = $isEdit ? $this->escape((string) $pendaftaran['tanggal_daftar']) : date('Y-m-d');

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{mahasiswa_options}}' => $mahasiswaOptions,
            '{{beasiswa_options}}' => $beasiswaOptions,
            '{{tanggal_daftar}}' => $tanggalDaftar,
            '{{status_options}}' => $statusOptions,
        ], 'pendaftaran');
    }

    public function addPendaftaran(int $idBeasiswa, int $idMahasiswa, string $tanggalDaftar, string $statusSeleksi): bool
    {
        return $this->pendaftaranModel->create($idBeasiswa, $idMahasiswa, $tanggalDaftar, $statusSeleksi);
    }

    public function updatePendaftaran(int $id, int $idBeasiswa, int $idMahasiswa, string $tanggalDaftar, string $statusSeleksi): bool
    {
        return $this->pendaftaranModel->update($id, $idBeasiswa, $idMahasiswa, $tanggalDaftar, $statusSeleksi);
    }

    public function deletePendaftaran(int $id): bool
    {
        return $this->pendaftaranModel->delete($id);
    }
}

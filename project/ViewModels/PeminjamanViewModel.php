<?php

require_once __DIR__ . '/BaseViewModel.php';

class PeminjamanViewModel extends BaseViewModel
{
    private const STATUS_LIST = ['Dipinjam', 'Dikembalikan'];

    public function __construct(
        private PeminjamanModel $peminjamanModel,
        private BukuModel $bukuModel,
        private AnggotaModel $anggotaModel
    ) {}

    public function renderList(string $viewPath): string
    {
        $peminjamans = $this->peminjamanModel->getAll();
        $rowsHtml = '';

        foreach ($peminjamans as $item) {
            $id = (int) $item['id'];
            $anggota = $this->escape((string) $item['nama_anggota']);
            $judul = $this->escape((string) $item['judul']);
            $kategori = $this->escape((string) $item['nama_kategori']);
            $tanggalPinjam = $this->escape((string) $item['tanggal_pinjam']);
            $lamaHari = (int) $item['lama_hari'];
            $status = (string) $item['status'];
            $statusEscaped = $this->escape($status);
            $statusClass = $status === 'Dikembalikan' ? 'badge-returned' : 'badge-borrowed';
            $actions = $this->buildRowActions('peminjaman', $id, 'Yakin ingin menghapus data peminjaman ini?');

            $rowsHtml .= "<tr>
                <td>{$anggota}</td>
                <td>{$judul} <span class=\"text-muted\">({$kategori})</span></td>
                <td>{$tanggalPinjam}</td>
                <td>{$lamaHari} hari</td>
                <td><span class=\"badge {$statusClass}\">{$statusEscaped}</span></td>
                <td>{$actions}</td>
            </tr>";
        }

        $pageTitle = 'Daftar Peminjaman Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{peminjaman_rows}}' => $rowsHtml ?: '<tr><td colspan="6" class="empty-row">Data peminjaman masih kosong.</td></tr>',
        ], 'peminjaman');
    }

    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $peminjaman = $id !== null ? $this->peminjamanModel->getById($id) : null;
        $isEdit = $peminjaman !== null;

        $selectedAnggotaId = $isEdit ? (int) $peminjaman['id_anggota'] : null;
        $selectedBukuId = $isEdit ? (int) $peminjaman['id_buku'] : null;
        $selectedStatus = $isEdit ? (string) $peminjaman['status'] : 'Dipinjam';

        $anggotaOptions = '';
        foreach ($this->anggotaModel->getAll() as $anggota) {
            $anggotaId = (int) $anggota['id'];
            $selected = $anggotaId === $selectedAnggotaId ? ' selected' : '';
            $label = $this->escape((string) $anggota['nama_anggota']);
            $anggotaOptions .= "<option value=\"{$anggotaId}\"{$selected}>{$label}</option>";
        }

        $bukuOptions = '';
        foreach ($this->bukuModel->getAll() as $buku) {
            $bukuId = (int) $buku['id'];
            $selected = $bukuId === $selectedBukuId ? ' selected' : '';
            $label = $this->escape((string) $buku['judul']) . ' - ' . $this->escape((string) $buku['penulis']);
            $bukuOptions .= "<option value=\"{$bukuId}\"{$selected}>{$label}</option>";
        }

        $statusOptions = '';
        foreach (self::STATUS_LIST as $statusOption) {
            $selected = $statusOption === $selectedStatus ? ' selected' : '';
            $safeStatus = $this->escape($statusOption);
            $statusOptions .= "<option value=\"{$safeStatus}\"{$selected}>{$safeStatus}</option>";
        }

        $formTitle = $isEdit ? 'Edit Peminjaman' : 'Tambah Peminjaman';
        $formAction = $isEdit
            ? 'index.php?entity=peminjaman&action=update&id=' . (int) $peminjaman['id']
            : 'index.php?entity=peminjaman&action=save';
        $tanggalPinjam = $isEdit ? $this->escape((string) $peminjaman['tanggal_pinjam']) : date('Y-m-d');
        $lamaHari = $isEdit ? $this->escape((string) $peminjaman['lama_hari']) : '7';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{anggota_options}}' => $anggotaOptions,
            '{{buku_options}}' => $bukuOptions,
            '{{tanggal_pinjam}}' => $tanggalPinjam,
            '{{lama_hari}}' => $lamaHari,
            '{{status_options}}' => $statusOptions,
        ], 'peminjaman');
    }

    public function addPeminjaman(
        int $idBuku,
        int $idAnggota,
        string $tanggalPinjam,
        int $lamaHari,
        string $status
    ): bool {
        return $this->peminjamanModel->create($idBuku, $idAnggota, $tanggalPinjam, $lamaHari, $status);
    }

    public function updatePeminjaman(
        int $id,
        int $idBuku,
        int $idAnggota,
        string $tanggalPinjam,
        int $lamaHari,
        string $status
    ): bool {
        return $this->peminjamanModel->update($id, $idBuku, $idAnggota, $tanggalPinjam, $lamaHari, $status);
    }

    public function deletePeminjaman(int $id): bool
    {
        return $this->peminjamanModel->delete($id);
    }
}

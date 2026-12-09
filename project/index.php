<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/PenyelenggaraModel.php';
require_once __DIR__ . '/Models/BeasiswaModel.php';
require_once __DIR__ . '/Models/MahasiswaModel.php';
require_once __DIR__ . '/Models/PendaftaranModel.php';
require_once __DIR__ . '/ViewModels/PenyelenggaraViewModel.php';
require_once __DIR__ . '/ViewModels/BeasiswaViewModel.php';
require_once __DIR__ . '/ViewModels/MahasiswaViewModel.php';
require_once __DIR__ . '/ViewModels/PendaftaranViewModel.php';

/**
 * Dispatch standard CRUD actions for an entity using its ViewModel and pure HTML views.
 */
function dispatchEntity(
    string $entity,
    string $action,
    BaseViewModel $vm,
    string $listView,
    string $formView,
    callable $onSave,
    callable $onUpdate,
    callable $onDelete
): void {
    $id = (int) ($_GET['id'] ?? 0);

    switch ($action) {
        case 'list':
            echo $vm->renderList($listView);
            break;
        case 'add':
            echo $vm->renderForm($formView);
            break;
        case 'edit':
            echo $vm->renderForm($formView, $id);
            break;
        case 'save':
            $onSave();
            header("Location: index.php?entity={$entity}&action=list");
            exit;
        case 'update':
            $onUpdate($id);
            header("Location: index.php?entity={$entity}&action=list");
            exit;
        case 'delete':
            $onDelete($id);
            header("Location: index.php?entity={$entity}&action=list");
            exit;
        default:
            http_response_code(400);
            echo 'Invalid action.';
            break;
    }
}

$entity = $_GET['entity'] ?? 'beasiswa';
$action = $_GET['action'] ?? 'list';

if ($entity === 'penyelenggara') {
    $vm = new PenyelenggaraViewModel(new PenyelenggaraModel($pdo));
    dispatchEntity(
        $entity,
        $action,
        $vm,
        __DIR__ . '/Views/penyelenggara_list.html',
        __DIR__ . '/Views/penyelenggara_form.html',
        fn () => $vm->addPenyelenggara(
            trim((string) ($_POST['nama_penyelenggara'] ?? '')),
            trim((string) ($_POST['jenis_instansi'] ?? '')),
            trim((string) ($_POST['kontak'] ?? ''))
        ),
        fn (int $id) => $vm->updatePenyelenggara(
            $id,
            trim((string) ($_POST['nama_penyelenggara'] ?? '')),
            trim((string) ($_POST['jenis_instansi'] ?? '')),
            trim((string) ($_POST['kontak'] ?? ''))
        ),
        fn (int $id) => $vm->deletePenyelenggara($id)
    );
} elseif ($entity === 'beasiswa') {
    $vm = new BeasiswaViewModel(new BeasiswaModel($pdo), new PenyelenggaraModel($pdo));
    dispatchEntity(
        $entity,
        $action,
        $vm,
        __DIR__ . '/Views/beasiswa_list.html',
        __DIR__ . '/Views/beasiswa_form.html',
        fn () => $vm->addBeasiswa(
            (int) ($_POST['id_penyelenggara'] ?? 0),
            trim((string) ($_POST['nama_beasiswa'] ?? '')),
            (int) ($_POST['nominal_bantuan'] ?? 0),
            (int) ($_POST['kuota'] ?? 1)
        ),
        fn (int $id) => $vm->updateBeasiswa(
            $id,
            (int) ($_POST['id_penyelenggara'] ?? 0),
            trim((string) ($_POST['nama_beasiswa'] ?? '')),
            (int) ($_POST['nominal_bantuan'] ?? 0),
            (int) ($_POST['kuota'] ?? 1)
        ),
        fn (int $id) => $vm->deleteBeasiswa($id)
    );
} elseif ($entity === 'mahasiswa') {
    $vm = new MahasiswaViewModel(new MahasiswaModel($pdo));
    dispatchEntity(
        $entity,
        $action,
        $vm,
        __DIR__ . '/Views/mahasiswa_list.html',
        __DIR__ . '/Views/mahasiswa_form.html',
        fn () => $vm->addMahasiswa(
            trim((string) ($_POST['nim'] ?? '')),
            trim((string) ($_POST['nama_mahasiswa'] ?? '')),
            trim((string) ($_POST['program_studi'] ?? '')),
            (float) ($_POST['ipk'] ?? 0)
        ),
        fn (int $id) => $vm->updateMahasiswa(
            $id,
            trim((string) ($_POST['nim'] ?? '')),
            trim((string) ($_POST['nama_mahasiswa'] ?? '')),
            trim((string) ($_POST['program_studi'] ?? '')),
            (float) ($_POST['ipk'] ?? 0)
        ),
        fn (int $id) => $vm->deleteMahasiswa($id)
    );
} elseif ($entity === 'pendaftaran') {
    $vm = new PendaftaranViewModel(
        new PendaftaranModel($pdo),
        new BeasiswaModel($pdo),
        new MahasiswaModel($pdo)
    );
    dispatchEntity(
        $entity,
        $action,
        $vm,
        __DIR__ . '/Views/pendaftaran_list.html',
        __DIR__ . '/Views/pendaftaran_form.html',
        fn () => $vm->addPendaftaran(
            (int) ($_POST['id_beasiswa'] ?? 0),
            (int) ($_POST['id_mahasiswa'] ?? 0),
            trim((string) ($_POST['tanggal_daftar'] ?? date('Y-m-d'))),
            trim((string) ($_POST['status_seleksi'] ?? 'Menunggu'))
        ),
        fn (int $id) => $vm->updatePendaftaran(
            $id,
            (int) ($_POST['id_beasiswa'] ?? 0),
            (int) ($_POST['id_mahasiswa'] ?? 0),
            trim((string) ($_POST['tanggal_daftar'] ?? date('Y-m-d'))),
            trim((string) ($_POST['status_seleksi'] ?? 'Menunggu'))
        ),
        fn (int $id) => $vm->deletePendaftaran($id)
    );
} else {
    http_response_code(404);
    echo 'Invalid entity.';
}

# Janji
Saya Nezhad Ahmad Maliki dengan NIM 2503880 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

# Struktur File

```
C:.
│   README.md
│
├───dokumentasi
│       .gitkeep
│       uml_beasiswaku.drawio
│
└───project
    │   index.php
    │
    ├───config
    │       database.php
    │
    ├───database
    │       beasiswaku.sql
    │
    ├───Models
    │       BeasiswaModel.php
    │       MahasiswaModel.php
    │       PendaftaranModel.php
    │       PenyelenggaraModel.php
    │
    ├───ViewModels
    │       BaseViewModel.php
    │       BeasiswaViewModel.php
    │       MahasiswaViewModel.php
    │       PendaftaranViewModel.php
    │       PenyelenggaraViewModel.php
    │
    └───Views
            beasiswa_form.html
            beasiswa_list.html
            layout.html
            mahasiswa_form.html
            mahasiswa_list.html
            pendaftaran_form.html
            pendaftaran_list.html
            penyelenggara_form.html
            penyelenggara_list.html
```

# Fungsi program & Alur Program
Program pengelolaan data **BeasiswaKu** dibuat untuk membantu pengguna dalam mendata informasi beasiswa melalui sebuah website. Program ini menyediakan fitur untuk menampilkan, menambahkan, mengubah, dan menghapus data (CRUD) yang tersimpan di dalam database.

Program ini memiliki empat bagian utama, yaitu pengelolaan data **Penyelenggara**, **Program Beasiswa**, **Mahasiswa**, dan **Pendaftaran**. Pada bagian Penyelenggara, pengguna dapat mengelola instansi pemberi beasiswa beserta jenis instansi dan kontaknya. Pada bagian Beasiswa, pengguna dapat mengelola daftar program beasiswa yang terhubung dengan penyelenggara beserta nominal bantuan dan kuotanya. Pada bagian Mahasiswa, pengguna dapat mengelola data NIM, nama mahasiswa, program studi, dan IPK. Sementara itu, pada bagian Pendaftaran, pengguna dapat mencatat pengajuan beasiswa oleh mahasiswa lengkap dengan tanggal daftar dan status seleksi (`Menunggu`, `Lolos`, `Ditolak`).

Program ini dibuat menggunakan bahasa pemrograman PHP Native dengan konsep Object-Oriented Programming (OOP), menerapkan pola arsitektur **Model-View-ViewModel (MVVM)** dengan **Pure HTML View** (template `.html` murni tanpa tag `<?php ... ?>`), serta menggunakan database **MySQL** (`beasiswaku`) sebagai tempat penyimpanan seluruh data.

### Desain Class
Program ini menggunakan beberapa class yang memiliki tugas dan tanggung jawab masing-masing. Setiap komponen dipisahkan ke dalam folder berdasarkan lapisannya agar kode program lebih terstruktur dan mudah dikelola.

Berikut merupakan penjelasan file dan class yang digunakan:

## Folder config & database :

`config/database.php`: Bertugas mengatur koneksi antara program PHP dengan database MySQL (`beasiswaku`) menggunakan `PDO` (`$pdo`) dengan mode error exception dan default fetch associative array.

`database/beasiswaku.sql`: Berisi script SQL untuk membuat database `beasiswaku`, 4 tabel beserta relasi Primary Key - Foreign Key, serta data awal.

## Folder Models :

`Class PenyelenggaraModel`: Bertugas mengelola query CRUD pada tabel `penyelenggara` (`getAll`, `getById`, `create`, `update`, `delete`) menggunakan PDO prepared statements.

`Class BeasiswaModel`: Bertugas mengelola query CRUD pada tabel `program_beasiswa`, termasuk melakukan `JOIN` dengan tabel `penyelenggara` pada `getAll()` untuk menampilkan nama dan jenis instansi penyelenggara.

`Class MahasiswaModel`: Bertugas mengelola query CRUD pada tabel `mahasiswa` (`nim`, `nama_mahasiswa`, `program_studi`, `ipk`).

`Class PendaftaranModel`: Bertugas mengelola query CRUD pada tabel `pendaftaran`, termasuk melakukan `JOIN` dengan tabel `program_beasiswa`, `penyelenggara`, dan `mahasiswa` untuk menampilkan ringkasan pendaftaran secara lengkap.

## Folder ViewModels :

`Abstract Class BaseViewModel`: Bertugas sebagai kelas induk abstrak bagi seluruh ViewModel. Kelas ini mendefinisikan kontrak method `renderList()` dan `renderForm()`, serta menyediakan helper bersama `renderView()` (data binding menggunakan `file_get_contents()` dan `str_replace()`), `escape()` (sanitasi XSS dengan `htmlspecialchars()`), dan `buildRowActions()`.

`Class PenyelenggaraViewModel`: Turunan `BaseViewModel` yang menjadi mediator antara `PenyelenggaraModel` dan template `penyelenggara_list.html` / `penyelenggara_form.html`.

`Class BeasiswaViewModel`: Turunan `BaseViewModel` yang menghubungkan `BeasiswaModel` dan `PenyelenggaraModel` dengan template `beasiswa_list.html` / `beasiswa_form.html` (termasuk menyusun opsi `<select>` penyelenggara).

`Class MahasiswaViewModel`: Turunan `BaseViewModel` yang menghubungkan `MahasiswaModel` dengan template `mahasiswa_list.html` / `mahasiswa_form.html`.

`Class PendaftaranViewModel`: Turunan `BaseViewModel` yang menghubungkan `PendaftaranModel`, `BeasiswaModel`, dan `MahasiswaModel` dengan template `pendaftaran_list.html` / `pendaftaran_form.html` (termasuk menyusun opsi mahasiswa, beasiswa, dan status seleksi).

## Folder Views (Pure HTML) :

Berisi template HTML murni tanpa logika PHP (`<?php ... ?>`) dengan gaya visual simpel bernuansa abu-abu dan warm white:

`layout.html`: Kerangka utama halaman web (navbar dan container konten) dengan placeholder `{{page_title}}`, `{{content}}`, serta penanda menu aktif `{{nav_*_active}}`.

`penyelenggara_list.html` & `penyelenggara_form.html`: Tampilan tabel daftar dan form input/edit data penyelenggara.

`beasiswa_list.html` & `beasiswa_form.html`: Tampilan tabel daftar dan form input/edit program beasiswa.

`mahasiswa_list.html` & `mahasiswa_form.html`: Tampilan tabel daftar dan form input/edit data mahasiswa.

`pendaftaran_list.html` & `pendaftaran_form.html`: Tampilan tabel daftar dan form input/edit pendaftaran beasiswa.

### Alur Program (Flow Kode), Alur Design

Alur program dimulai ketika pengguna membuka website melalui file `project/index.php`. File tersebut berfungsi sebagai *entry point* dan router yang membaca parameter `entity` (`penyelenggara`, `beasiswa`, `mahasiswa`, atau `pendaftaran`) dan `action` (`list`, `add`, `edit`, `save`, `update`, atau `delete`). Selanjutnya, `index.php` menginisialisasi koneksi `$pdo`, objek Model, dan objek ViewModel yang sesuai, lalu memanggil fungsi `dispatchEntity()`.

Pada setiap halaman entitas, pengguna dapat melakukan tindakan CRUD sebagai berikut:

1. **Menampilkan data (Read)**
   Saat `action=list`, `index.php` memanggil `renderList()` pada ViewModel terkait. ViewModel mengambil data dari Model, memformat dan mengamankan setiap nilai dengan `htmlspecialchars()`, kemudian mengikat hasilnya ke placeholder `{{...}}` pada template `Views/*_list.html` dan `Views/layout.html` melalui `file_get_contents()` dan `str_replace()`.

2. **Menambahkan data (Create)**
   Saat pengguna menekan tombol Tambah (`action=add`), ViewModel merender `Views/*_form.html`. Setelah pengguna mengisi form dan menekan tombol Simpan, data dikirim via method `POST` ke `index.php?entity=...&action=save`. ViewModel meneruskan input ke method `create()` pada Model untuk disimpan ke MySQL, lalu pengguna diarahkan kembali ke halaman list.

3. **Mengubah data (Update)**
   Saat pengguna menekan tombol Edit (`action=edit&id=...`), ViewModel mengambil data berdasarkan ID melalui `getById()` pada Model dan mengisi placeholder form edit. Setelah pengguna menekan Simpan pada form update (`action=update&id=...`), ViewModel memanggil method `update()` pada Model dan mengarahkan kembali ke halaman list.

4. **Menghapus data (Delete)**
   Saat pengguna menekan tombol Hapus (`action=delete&id=...`) dan mengonfirmasi dialog, `index.php` memanggil method hapus pada ViewModel yang meneruskannya ke `delete()` pada Model, lalu mengarahkan kembali ke halaman list.

Program ini menggunakan database MySQL dengan nama **`beasiswaku`** yang memiliki **4 tabel** dan **3 relasi Foreign Key**:

- Tabel **`penyelenggara`**: `id` (PK), `nama_penyelenggara`, `jenis_instansi`, `kontak`.
- Tabel **`program_beasiswa`**: `id` (PK), `id_penyelenggara` (FK → `penyelenggara.id`), `nama_beasiswa`, `nominal_bantuan`, `kuota`.
- Tabel **`mahasiswa`**: `id` (PK), `nim`, `nama_mahasiswa`, `program_studi`, `ipk`.
- Tabel **`pendaftaran`**: `id` (PK), `id_beasiswa` (FK → `program_beasiswa.id`), `id_mahasiswa` (FK → `mahasiswa.id`), `tanggal_daftar`, `status_seleksi`.

### Desain Framework

File sumber diagram UML Draw.io tersedia di [`dokumentasi/uml_beasiswaku.drawio`](dokumentasi/uml_beasiswaku.drawio).

<img src="dokumentasi/Diagram.png" width="100%">


# Dokumentasi

## Page Penyelenggara
<img src="dokumentasi/Page Penyelenggara.gif" width="100%">

## Page Beasiswa
<img src="dokumentasi/Page Beasiswa.gif" width="100%">

## Page Mahasiswa
<img src="dokumentasi/Page Mahasiswa.gif" width="100%">

## Page Pendaftaran
<img src="dokumentasi/Page Pendaftaran.gif" width="100%">

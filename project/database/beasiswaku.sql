CREATE DATABASE IF NOT EXISTS beasiswaku;
USE beasiswaku;

DROP TABLE IF EXISTS `pendaftaran`;
DROP TABLE IF EXISTS `program_beasiswa`;
DROP TABLE IF EXISTS `mahasiswa`;
DROP TABLE IF EXISTS `penyelenggara`;

CREATE TABLE `penyelenggara` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_penyelenggara` varchar(120) NOT NULL,
  `jenis_instansi` varchar(60) NOT NULL,
  `kontak` varchar(80) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `program_beasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_penyelenggara` int(11) NOT NULL,
  `nama_beasiswa` varchar(150) NOT NULL,
  `nominal_bantuan` int(11) NOT NULL,
  `kuota` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_beasiswa_penyelenggara` (`id_penyelenggara`),
  CONSTRAINT `fk_beasiswa_penyelenggara` FOREIGN KEY (`id_penyelenggara`) REFERENCES `penyelenggara` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(30) NOT NULL,
  `nama_mahasiswa` varchar(120) NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `ipk` decimal(3,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_beasiswa` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `status_seleksi` varchar(30) NOT NULL DEFAULT 'Menunggu',
  PRIMARY KEY (`id`),
  KEY `fk_pendaftaran_beasiswa` (`id_beasiswa`),
  KEY `fk_pendaftaran_mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `fk_pendaftaran_beasiswa` FOREIGN KEY (`id_beasiswa`) REFERENCES `program_beasiswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_mahasiswa` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `penyelenggara` (`id`, `nama_penyelenggara`, `jenis_instansi`, `kontak`) VALUES
(1, 'Kemendikbudristek', 'Pemerintah', 'beasiswa@kemdikbud.go.id'),
(2, 'LPDP Kemenkeu', 'Pemerintah', 'layanan@lpdp.kemenkeu.go.id'),
(3, 'Bank Indonesia', 'Lembaga Negara', 'genbi@bi.go.id'),
(4, 'Djarum Foundation', 'Swasta', 'info@djarumbeasiswaplus.org');

INSERT INTO `program_beasiswa` (`id`, `id_penyelenggara`, `nama_beasiswa`, `nominal_bantuan`, `kuota`) VALUES
(1, 1, 'Beasiswa Unggulan Masyarakat Berprestasi', 6000000, 25),
(2, 2, 'Beasiswa LPDP Reguler', 12000000, 15),
(3, 3, 'Beasiswa Generasi Baru Indonesia (GenBI)', 4500000, 40),
(4, 4, 'Djarum Beasiswa Plus', 5000000, 30);

INSERT INTO `mahasiswa` (`id`, `nim`, `nama_mahasiswa`, `program_studi`, `ipk`) VALUES
(1, '2401001', 'Alya Putri', 'Ilmu Komputer', 3.85),
(2, '2401002', 'Raka Pratama', 'Pendidikan Ilmu Komputer', 3.72),
(3, '2401003', 'Nadia Kusuma', 'Sistem Informasi', 3.91);

INSERT INTO `pendaftaran` (`id`, `id_beasiswa`, `id_mahasiswa`, `tanggal_daftar`, `status_seleksi`) VALUES
(1, 1, 1, '2026-12-01', 'Lolos'),
(2, 3, 2, '2026-12-03', 'Menunggu'),
(3, 4, 3, '2026-12-05', 'Menunggu'),
(4, 2, 1, '2026-12-06', 'Ditolak');

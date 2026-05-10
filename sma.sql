-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Sep 2025 pada 13.59
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sma`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kriteria`
--

CREATE TABLE `data_kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `mtk` double NOT NULL,
  `inggris` double NOT NULL,
  `indonesia` double NOT NULL,
  `kimia` double NOT NULL,
  `biologi` double NOT NULL,
  `fisika` double NOT NULL,
  `mtk_skala` double NOT NULL,
  `inggris_skala` double NOT NULL,
  `indo_skala` double NOT NULL,
  `kimia_skala` double NOT NULL,
  `biologi_skala` double NOT NULL,
  `fisika_skala` double NOT NULL,
  `normalisasi_mtk` double DEFAULT NULL,
  `normalisasi_inggris` double DEFAULT NULL,
  `normalisasi_indonesia` double DEFAULT NULL,
  `normalisasi_kimia` double DEFAULT NULL,
  `normalisasi_biologi` double DEFAULT NULL,
  `normalisasi_fisika` double DEFAULT NULL,
  `id_siswa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_kriteria`
--

INSERT INTO `data_kriteria` (`id_kriteria`, `mtk`, `inggris`, `indonesia`, `kimia`, `biologi`, `fisika`, `mtk_skala`, `inggris_skala`, `indo_skala`, `kimia_skala`, `biologi_skala`, `fisika_skala`, `normalisasi_mtk`, `normalisasi_inggris`, `normalisasi_indonesia`, `normalisasi_kimia`, `normalisasi_biologi`, `normalisasi_fisika`, `id_siswa`) VALUES
(127, 81, 83, 85, 82, 87, 90, 3, 3, 3, 3, 4, 4, 0.15, 0.15, 0.15, 0.15, 0.2, 0.2, 235),
(128, 82, 83, 79, 79, 80, 78, 3, 3, 2, 2, 2, 2, 0.21428571428571427, 0.21428571428571427, 0.14285714285714285, 0.14285714285714285, 0.14285714285714285, 0.14285714285714285, 234),
(129, 64, 66, 60, 63, 62, 67, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 233),
(130, 90, 90, 89, 90, 88, 89, 4, 4, 4, 4, 4, 4, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 232),
(131, 73, 77, 74, 72, 76, 70, 1, 2, 1, 1, 2, 1, 0.125, 0.25, 0.125, 0.125, 0.25, 0.125, 231),
(132, 65, 72, 67, 65, 68, 63, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 230),
(133, 86, 81, 86, 88, 87, 82, 4, 3, 4, 4, 4, 3, 0.18181818181818182, 0.13636363636363635, 0.18181818181818182, 0.18181818181818182, 0.18181818181818182, 0.13636363636363635, 229),
(134, 80, 69, 71, 78, 75, 74, 2, 1, 1, 2, 1, 1, 0.25, 0.125, 0.125, 0.25, 0.125, 0.125, 228),
(135, 68, 67, 65, 70, 64, 71, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 227),
(136, 79, 84, 81, 80, 83, 85, 2, 3, 3, 2, 3, 3, 0.125, 0.1875, 0.1875, 0.125, 0.1875, 0.1875, 226),
(137, 71, 70, 66, 73, 67, 69, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 225),
(138, 84, 86, 83, 82, 85, 87, 3, 4, 3, 3, 3, 4, 0.15, 0.2, 0.15, 0.15, 0.15, 0.2, 224),
(139, 73, 79, 78, 74, 80, 76, 1, 2, 2, 1, 2, 2, 0.1, 0.2, 0.2, 0.1, 0.2, 0.2, 223),
(140, 67, 65, 69, 66, 72, 64, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 222),
(141, 89, 88, 87, 85, 86, 84, 4, 4, 4, 3, 4, 3, 0.18181818181818182, 0.18181818181818182, 0.18181818181818182, 0.13636363636363635, 0.18181818181818182, 0.13636363636363635, 221),
(142, 76, 82, 79, 75, 70, 73, 2, 3, 2, 1, 1, 1, 0.2, 0.3, 0.2, 0.1, 0.1, 0.1, 220),
(143, 81, 73, 74, 76, 78, 80, 3, 1, 1, 2, 2, 2, 0.2727272727272727, 0.09090909090909091, 0.09090909090909091, 0.18181818181818182, 0.18181818181818182, 0.18181818181818182, 219),
(144, 70, 75, 68, 72, 66, 70, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 218),
(145, 77, 87, 85, 83, 84, 88, 2, 4, 3, 3, 3, 4, 0.10526315789473684, 0.21052631578947367, 0.15789473684210525, 0.15789473684210525, 0.15789473684210525, 0.21052631578947367, 217),
(146, 72, 71, 73, 68, 69, 66, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 216),
(147, 83, 78, 80, 79, 82, 75, 3, 2, 2, 2, 3, 1, 0.23076923076923078, 0.15384615384615385, 0.15384615384615385, 0.15384615384615385, 0.23076923076923078, 0.07692307692307693, 215),
(148, 74, 66, 70, 77, 79, 72, 1, 1, 1, 2, 2, 1, 0.125, 0.125, 0.125, 0.25, 0.25, 0.125, 214),
(149, 87, 85, 88, 89, 90, 86, 4, 3, 4, 4, 4, 4, 0.17391304347826086, 0.13043478260869565, 0.17391304347826086, 0.17391304347826086, 0.17391304347826086, 0.17391304347826086, 213),
(150, 69, 74, 72, 70, 73, 68, 1, 1, 1, 1, 1, 1, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 0.16666666666666666, 212),
(151, 85, 68, 75, 84, 88, 79, 3, 1, 1, 3, 4, 2, 0.21428571428571427, 0.07142857142857142, 0.07142857142857142, 0.21428571428571427, 0.2857142857142857, 0.14285714285714285, 211),
(152, 78, 89, 82, 81, 74, 77, 2, 4, 3, 3, 1, 2, 0.13333333333333333, 0.26666666666666666, 0.2, 0.2, 0.06666666666666667, 0.13333333333333333, 210),
(153, 66, 80, 76, 71, 68, 73, 1, 2, 2, 1, 1, 1, 0.125, 0.25, 0.25, 0.125, 0.125, 0.125, 209),
(154, 88, 72, 84, 86, 79, 81, 4, 1, 3, 4, 2, 3, 0.23529411764705882, 0.058823529411764705, 0.17647058823529413, 0.23529411764705882, 0.11764705882352941, 0.17647058823529413, 208),
(155, 75, 83, 77, 74, 71, 69, 1, 3, 2, 1, 1, 1, 0.1111111111111111, 0.3333333333333333, 0.2222222222222222, 0.1111111111111111, 0.1111111111111111, 0.1111111111111111, 207),
(156, 82, 76, 70, 78, 85, 80, 3, 2, 1, 2, 3, 2, 0.23076923076923078, 0.15384615384615385, 0.07692307692307693, 0.15384615384615385, 0.23076923076923078, 0.15384615384615385, 206);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_vector_s`
--

CREATE TABLE `hasil_vector_s` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `vector_s` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_vector_s`
--

INSERT INTO `hasil_vector_s` (`id`, `id_siswa`, `jurusan`, `vector_s`) VALUES
(14931, 206, 'Teknik Kimia', 77.1131),
(14932, 206, 'Teknik Sipil', 76.661),
(14933, 206, 'Informatika', 76.5702),
(14934, 206, 'Teknik Mesin', 77.4873),
(14935, 206, 'Teknik Elektro', 77.5189),
(14936, 207, 'Teknik Kimia', 75.549),
(14937, 207, 'Teknik Sipil', 76.6049),
(14938, 207, 'Informatika', 78.0092),
(14939, 207, 'Teknik Mesin', 75.4526),
(14940, 207, 'Teknik Elektro', 73.7252),
(14941, 208, 'Teknik Kimia', 77.1332),
(14942, 208, 'Teknik Sipil', 76.2782),
(14943, 208, 'Informatika', 75.8288),
(14944, 208, 'Teknik Mesin', 77.0133),
(14945, 208, 'Teknik Elektro', 77.9135),
(14946, 209, 'Teknik Kimia', 75.2481),
(14947, 209, 'Teknik Sipil', 76.4323),
(14948, 209, 'Informatika', 77.4068),
(14949, 209, 'Teknik Mesin', 75.8956),
(14950, 209, 'Teknik Elektro', 74.612),
(14951, 210, 'Teknik Kimia', 76.6766),
(14952, 210, 'Teknik Sipil', 76.1624),
(14953, 210, 'Informatika', 76.9971),
(14954, 210, 'Teknik Mesin', 75.1898),
(14955, 210, 'Teknik Elektro', 74.5941),
(14956, 211, 'Teknik Kimia', 77.2086),
(14957, 211, 'Teknik Sipil', 75.4941),
(14958, 211, 'Informatika', 75.0771),
(14959, 211, 'Teknik Mesin', 77.1263),
(14960, 211, 'Teknik Elektro', 78.1806),
(14961, 212, 'Teknik Kimia', 76.2604),
(14962, 212, 'Teknik Sipil', 76.4147),
(14963, 212, 'Informatika', 76.4147),
(14964, 212, 'Teknik Mesin', 76.7167),
(14965, 212, 'Teknik Elektro', 76.4147),
(14966, 213, 'Teknik Kimia', 76.1857),
(14967, 213, 'Teknik Sipil', 76.3465),
(14968, 213, 'Informatika', 76.1405),
(14969, 213, 'Teknik Mesin', 76.9287),
(14970, 213, 'Teknik Elektro', 76.8527),
(14971, 214, 'Teknik Kimia', 76.7482),
(14972, 214, 'Teknik Sipil', 74.612),
(14973, 214, 'Informatika', 74.612),
(14974, 214, 'Teknik Mesin', 75.5855),
(14975, 214, 'Teknik Elektro', 76.4323),
(14976, 215, 'Teknik Kimia', 76.4469),
(14977, 215, 'Teknik Sipil', 75.9265),
(14978, 215, 'Informatika', 76.8016),
(14979, 215, 'Teknik Mesin', 76.6758),
(14980, 215, 'Teknik Elektro', 76.6758),
(14981, 216, 'Teknik Kimia', 76.2604),
(14982, 216, 'Teknik Sipil', 76.4147),
(14983, 216, 'Informatika', 76.4147),
(14984, 216, 'Teknik Mesin', 76.7167),
(14985, 216, 'Teknik Elektro', 76.4147),
(14986, 217, 'Teknik Kimia', 75.9933),
(14987, 217, 'Teknik Sipil', 76.5932),
(14988, 217, 'Informatika', 76.2439),
(14989, 217, 'Teknik Mesin', 76.5557),
(14990, 217, 'Teknik Elektro', 75.7926),
(14991, 218, 'Teknik Kimia', 76.2604),
(14992, 218, 'Teknik Sipil', 76.4147),
(14993, 218, 'Informatika', 76.4147),
(14994, 218, 'Teknik Mesin', 76.7167),
(14995, 218, 'Teknik Elektro', 76.4147),
(14996, 219, 'Teknik Kimia', 77.5149),
(14997, 219, 'Teknik Sipil', 76.9782),
(14998, 219, 'Informatika', 76.4374),
(14999, 219, 'Teknik Mesin', 77.9596),
(15000, 219, 'Teknik Elektro', 78.5093),
(15001, 220, 'Teknik Kimia', 76.1706),
(15002, 220, 'Teknik Sipil', 77.2216),
(15003, 220, 'Informatika', 78.6816),
(15004, 220, 'Teknik Mesin', 76.2666),
(15005, 220, 'Teknik Elektro', 74.7818),
(15006, 221, 'Teknik Kimia', 75.9428),
(15007, 221, 'Teknik Sipil', 76.5016),
(15008, 221, 'Informatika', 76.938),
(15009, 221, 'Teknik Mesin', 76.7907),
(15010, 221, 'Teknik Elektro', 76.1928),
(15011, 222, 'Teknik Kimia', 76.2604),
(15012, 222, 'Teknik Sipil', 76.4147),
(15013, 222, 'Informatika', 76.4147),
(15014, 222, 'Teknik Mesin', 76.7167),
(15015, 222, 'Teknik Elektro', 76.4147),
(15016, 223, 'Teknik Kimia', 74.8921),
(15017, 223, 'Teknik Sipil', 76.7886),
(15018, 223, 'Informatika', 76.606),
(15019, 223, 'Teknik Mesin', 77.0607),
(15020, 223, 'Teknik Elektro', 75.7467),
(15021, 224, 'Teknik Kimia', 76.2829),
(15022, 224, 'Teknik Sipil', 76.9015),
(15023, 224, 'Informatika', 76.6595),
(15024, 224, 'Teknik Mesin', 76.9118),
(15025, 224, 'Teknik Elektro', 76.2284),
(15026, 225, 'Teknik Kimia', 76.2604),
(15027, 225, 'Teknik Sipil', 76.4147),
(15028, 225, 'Informatika', 76.4147),
(15029, 225, 'Teknik Mesin', 76.7167),
(15030, 225, 'Teknik Elektro', 76.4147),
(15031, 226, 'Teknik Kimia', 75.4023),
(15032, 226, 'Teknik Sipil', 76.6482),
(15033, 226, 'Informatika', 76.5342),
(15034, 226, 'Teknik Mesin', 76.9315),
(15035, 226, 'Teknik Elektro', 75.9965),
(15036, 227, 'Teknik Kimia', 76.2604),
(15037, 227, 'Teknik Sipil', 76.4147),
(15038, 227, 'Informatika', 76.4147),
(15039, 227, 'Teknik Mesin', 76.7167),
(15040, 227, 'Teknik Elektro', 76.4147),
(15041, 228, 'Teknik Kimia', 78.0061),
(15042, 228, 'Teknik Sipil', 75.9498),
(15043, 228, 'Informatika', 76.1762),
(15044, 228, 'Teknik Mesin', 76.289),
(15045, 228, 'Teknik Elektro', 77.2578),
(15046, 229, 'Teknik Kimia', 76.24),
(15047, 229, 'Teknik Sipil', 75.9748),
(15048, 229, 'Informatika', 76.1928),
(15049, 229, 'Teknik Mesin', 76.5399),
(15050, 229, 'Teknik Elektro', 76.5844),
(15051, 230, 'Teknik Kimia', 76.2604),
(15052, 230, 'Teknik Sipil', 76.4147),
(15053, 230, 'Informatika', 76.4147),
(15054, 230, 'Teknik Mesin', 76.7167),
(15055, 230, 'Teknik Elektro', 76.4147),
(15056, 231, 'Teknik Kimia', 75.9282),
(15057, 231, 'Teknik Sipil', 76.0433),
(15058, 231, 'Informatika', 76.6362),
(15059, 231, 'Teknik Mesin', 76.2686),
(15060, 231, 'Teknik Elektro', 75.3622),
(15061, 232, 'Teknik Kimia', 76.2604),
(15062, 232, 'Teknik Sipil', 76.4147),
(15063, 232, 'Informatika', 76.4147),
(15064, 232, 'Teknik Mesin', 76.7167),
(15065, 232, 'Teknik Elektro', 76.4147),
(15066, 233, 'Teknik Kimia', 76.2604),
(15067, 233, 'Teknik Sipil', 76.4147),
(15068, 233, 'Informatika', 76.4147),
(15069, 233, 'Teknik Mesin', 76.7167),
(15070, 233, 'Teknik Elektro', 76.4147),
(15071, 234, 'Teknik Kimia', 76.7803),
(15072, 234, 'Teknik Sipil', 76.98),
(15073, 234, 'Informatika', 77.454),
(15074, 234, 'Teknik Mesin', 76.8662),
(15075, 234, 'Teknik Elektro', 76.2783),
(15076, 235, 'Teknik Kimia', 75.9782),
(15077, 235, 'Teknik Sipil', 76.5943),
(15078, 235, 'Informatika', 76.1165),
(15079, 235, 'Teknik Mesin', 77.2202),
(15080, 235, 'Teknik Elektro', 76.81);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `tahun` varchar(50) NOT NULL,
  `jenis_kelamin` enum('Laki - Laki','Perempuan') NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama`, `nisn`, `kelas`, `tahun`, `jenis_kelamin`, `alamat`) VALUES
(206, 'Agna Pratiwi', '2300000001', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Melati No. 12'),
(207, 'Ahmad Faujan', '2300000002', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Kenanga No. 45'),
(208, 'Amar Yakuf', '2300000003', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Dahlia No. 33'),
(209, 'Arneza Dwi Indriyanti', '2300000004', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Cemara No. 14'),
(210, 'Asma Nabilah', '2300000005', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Sawo No. 25'),
(211, 'Aulia Fitri Sabrina', '2300000006', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Merpati No. 7'),
(212, 'Batara Cahya', '2300000007', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Anggrek No. 28'),
(213, 'Citra Ratu Wulandari', '2300000008', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Teratai No. 17'),
(214, 'Cristin Oktavia', '2300000009', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Mawar No. 9'),
(215, 'Dwi Khaerunnisa', '2300000010', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Nangka No. 22'),
(216, 'Faedulloh', '2300000011', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Pinang No. 34'),
(217, 'Firda Aini', '2300000012', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Cemara No. 8'),
(218, 'Haetami', '2300000013', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Durian No. 10'),
(219, 'Hayati', '2300000014', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Srikaya No. 29'),
(220, 'Imanuel Ramdani Naibaho', '2300000015', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Rambutan No. 11'),
(221, 'Istianah', '2300000016', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Alpukat No. 5'),
(222, 'Joheri', '2300000017', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Manggis No. 31'),
(223, 'Julianti', '2300000018', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Belimbing No. 27'),
(224, 'Kharisma Ayu Purwandhani', '2300000019', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Pisang No. 21'),
(225, 'Khoirul Dwi Hakiki', '2300000020', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Kamboja No. 13'),
(226, 'Kurotul Uyun', '2300000021', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Beringin No. 18'),
(227, 'Maria Cindi Ferantika Sidabalok', '2300000022', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Jambu No. 15'),
(228, 'Misbahul Anam', '2300000023', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Kemuning No. 20'),
(229, 'Mohamad Rizky Ramadhan', '2300000024', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Tanjung No. 24'),
(230, 'Muawiyah', '2300000025', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Palem No. 6'),
(231, 'Muhamad Hamdan', '2300000026', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Sawo No. 19'),
(232, 'Muhamad Ilham Saputra', '2300000027', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Salak No. 2'),
(233, 'Muhammad Idris', '2300000028', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Kapuk No. 30'),
(234, 'Nabila Aisyah Rohman', '2300000029', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Semangka No. 4'),
(235, 'Nabilah Nurrahima', '2300000030', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Mangga No. 3'),
(239, 'Niko Ardiansah', '2300000031', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Melati No. 40'),
(240, 'Nofijah', '2300000032', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Mawar No. 27'),
(241, 'Rasya Alfarulli', '2300000033', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Kenanga No. 19'),
(242, 'Ratu Nur Fatimah', '2300000034', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Anggrek No. 8'),
(243, 'Rihadatul Aisy Ramadhani', '2300000035', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Teratai No. 16'),
(244, 'Rokhilah', '2300000036', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Cemara No. 21'),
(245, 'Satrio Cipta Sasmito', '2300000037', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Nangka No. 13'),
(246, 'Siti Munawaroh', '2300000038', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Jambu No. 5'),
(247, 'Sofwan Andizian Wahyu', '2300000039', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Rambutan No. 23'),
(248, 'Purnomo', '2300000040', 'XII IPA 4', '2025', 'Laki - Laki', 'Jl. Pisang No. 11'),
(249, 'Windi Rahmawati', '2300000041', 'XII IPA 4', '2025', 'Perempuan', 'Jl. Durian No. 29'),
(250, 'AFITA AWALIA', '2300000042', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Melati No. 12'),
(251, 'AGRYA ATALLA ILYAS’SA', '2300000043', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Kenanga No. 45'),
(252, 'ALLENA LINTANG PERTIWI', '2300000044', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Dahlia No. 33'),
(253, 'ARIND AULIA WIJAYA', '2300000045', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Cemara No. 14'),
(254, 'AULIA CAHYA NINGRUM', '2300000046', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Sawo No. 25'),
(255, 'Bagus Aji Wirayuda', '2300000047', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Merpati No. 7'),
(256, 'BUNGA AULIA', '2300000048', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Anggrek No. 28'),
(257, 'BUNGA THERESIA CLARA', '2300000049', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Teratai No. 17'),
(258, 'DEA MULYA MAHARANI', '2300000050', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Mawar No. 9'),
(259, 'Dini Anggraeni', '2300000051', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Nangka No. 22'),
(260, 'DITA MUSTIKA DAMAYANTI', '2300000052', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Pinang No. 34'),
(261, 'Farah Az Zahra', '2300000053', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Cemara No. 8'),
(262, 'FARIZ FATHUR RAHMAN', '2300000054', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Durian No. 10'),
(263, 'Feby Febriyanti', '2300000055', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Srikaya No. 29'),
(264, 'FERLI NOFRIANSYAH', '2300000056', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Rambutan No. 11'),
(265, 'GILANG SETIADI', '2300000057', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Alpukat No. 5'),
(266, 'Hanifah', '2300000058', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Manggis No. 31'),
(267, 'HASBI FIDAI PRADISTAWAN', '2300000059', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Belimbing No. 27'),
(268, 'HERLINAWATI', '2300000060', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Pisang No. 21'),
(269, 'INDAH SITA AZAHRA', '2300000061', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Kamboja No. 13'),
(270, 'KHAILA EKA PUTRI', '2300000062', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Beringin No. 18'),
(271, 'LIA SOLIHATUN NISAH', '2300000063', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Jambu No. 15'),
(272, 'MOHAMMAD SALAHUDIN AZIKRI', '2300000064', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Kemuning No. 20'),
(273, 'MOZZA NUR HANDAYANI', '2300000065', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Tanjung No. 24'),
(274, 'MUHAMAD ISKANDAR', '2300000066', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Palem No. 6'),
(275, 'Muhammad Hafy Afnandhiasera', '2300000067', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Sawo No. 19'),
(276, 'MUHAMMAD HANAFI', '2300000068', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Salak No. 2'),
(277, 'NABILA YULIYANTI', '2300000069', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Kapuk No. 30'),
(278, 'NINIS ANASTASYA', '2300000070', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Semangka No. 4'),
(279, 'Nurhajijah', '2300000071', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Mangga No. 3'),
(280, 'Randy Dirgantara Siregar', '2300000072', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Melati No. 40'),
(281, 'RATNA SARI', '2300000073', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Mawar No. 27'),
(282, 'RIYANA NOVITA DEVI', '2300000074', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Kenanga No. 19'),
(283, 'RIZKY NUR SAPUTRA', '2300000075', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Anggrek No. 8'),
(284, 'ROHIMI', '2300000076', 'XII IPA 3', '2025', 'Laki - Laki', 'Jl. Teratai No. 16'),
(285, 'SARAH KHANSA NABILA', '2300000077', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Cemara No. 21'),
(286, 'SHYNTYA ZAHRA AWALYA', '2300000078', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Nangka No. 13'),
(287, 'SILMI NURFALLAH', '2300000079', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Jambu No. 5'),
(288, 'SITI MAYSAROH', '2300000080', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Rambutan No. 23'),
(289, 'SOFATUL ULUWIYAH', '2300000081', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Pisang No. 11'),
(290, 'VIVIA MEILANI', '2300000082', 'XII IPA 3', '2025', 'Perempuan', 'Jl. Durian No. 29'),
(291, 'ADISTY YASMIN AZ-ZAHRA', '2300000083', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Melati No. 12'),
(292, 'AGIS AMIN NUGRAHA', '2300000084', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Kenanga No. 21'),
(293, 'ALFAHRI ZACHRI FAELANI', '2300000085', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Cempaka No. 34'),
(294, 'ANISAH', '2300000086', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Mawar No. 17'),
(295, 'ARYA MAULANA', '2300000087', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Anggrek No. 45'),
(296, 'AULIA ANANDA', '2300000088', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Flamboyan No. 29'),
(297, 'BANDIYAH', '2300000089', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Teratai No. 56'),
(298, 'CHYNTIA DELA HAPSARI', '2300000090', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Melur No. 32'),
(299, 'CINDY YULIA RAHMAN', '2300000091', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Dahlia No. 8'),
(300, 'DEA ELSOVIA', '2300000092', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Soka No. 19'),
(301, 'DIMAS FAJAR', '2300000093', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Anyelir No. 22'),
(302, 'DINA FITRIANSYAH', '2300000094', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Kamboja No. 15'),
(303, 'DIVA AURIEL NOVA HARIANJA', '2300000095', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Wijaya Kusuma No. 44'),
(304, 'FAUJIAH', '2300000096', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Bougenville No. 20'),
(305, 'FERLI SAFRINA', '2300000097', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Seruni No. 28'),
(306, 'GALIH WISNU PRATAMA', '2300000098', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Kenari No. 13'),
(307, 'GERY ESTRADA', '2300000099', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Merpati No. 9'),
(308, 'HANAH', '2300000100', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Rajawali No. 25'),
(309, 'HILDA', '2300000101', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Nuri No. 40'),
(310, 'ILA HASILAH', '2300000102', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Cendrawasih No. 31'),
(311, 'KHAERUNNISA', '2300000103', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Kutilang No. 12'),
(312, 'KRISNA', '2300000104', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Gelatik No. 38'),
(313, 'KRISTIN PATRISIA SIMATUPANG', '2300000105', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Elang No. 26'),
(314, 'LATIFATUL MAFTUHAH', '2300000106', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Cemara No. 41'),
(315, 'M. FATONI', '2300000107', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Jati No. 23'),
(316, 'MUHAMAD HAIKAL RAMADAN', '2300000108', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Pinus No. 14'),
(317, 'MUHAMMAD RASYA HANDERA', '2300000109', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Mangga No. 39'),
(318, 'NABILA HAJIDAH', '2300000110', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Jeruk No. 37'),
(319, 'NURDIANTI', '2300000111', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Rambutan No. 18'),
(320, 'RAKHA ABDI BIZIKRILLAH', '2300000112', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Durian No. 42'),
(321, 'RANINDA ASTIANTI', '2300000113', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Apel No. 33'),
(322, 'RIKA UMAMI', '2300000114', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Manggis No. 24'),
(323, 'RIZKY FAUZAN', '2300000115', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Salak No. 11'),
(324, 'SAEMAH', '2300000116', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Pepaya No. 30'),
(325, 'SANTI', '2300000117', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Kedondong No. 27'),
(326, 'SENDA DERA ATMAJA', '2300000118', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Angsana No. 35'),
(327, 'SHEVA PRATAMA RAMADHANI', '2300000119', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Mahoni No. 16'),
(328, 'SITI ATU AMALIA', '2300000120', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Beringin No. 43'),
(329, 'SITI ROSILAYANTI', '2300000121', 'XII IPA 2', '2024', 'Perempuan', 'Jl. Teras No. 36'),
(330, 'TONIYAH', '2300000122', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Belimbing No. 10'),
(331, 'WILLY SIANTURI', '2300000123', 'XII IPA 2', '2024', 'Laki - Laki', 'Jl. Alpukat No. 7'),
(332, 'ADELLA AZALEA NURHALIZAH', '2300000125', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Melati No.25'),
(333, 'AGIP SAPUTRA', '2300000126', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Mawar No.17'),
(334, 'AHYAR RIPAN', '2300000127', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Kenanga No.32'),
(335, 'AIDIL FIKRI', '2300000128', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Merpati No.19'),
(336, 'AMELIYAWATI', '2300000129', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Cempaka No.22'),
(337, 'ANISAH', '2300000130', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Anggrek No.11'),
(338, 'ANISAH MAESAROH', '2300000131', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Teratai No.14'),
(339, 'Arjuna Sastra Wijaya', '2300000132', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Merak No.28'),
(340, 'Assifah', '2300000133', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Melur No.18'),
(341, 'AYU VERA', '2300000134', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Flamboyan No.21'),
(342, 'CHINTA', '2300000135', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Anyelir No.15'),
(343, 'DEDE FADLI', '2300000136', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Bougenville No.27'),
(344, 'DHEA LAURA ANDRIYANI', '2300000137', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Cemara No.23'),
(345, 'FITRA HOSIANI', '2300000138', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Pinus No.30'),
(346, 'GAGAH SATRIA', '2300000139', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Melati No.20'),
(347, 'GRACELYN TITANIA MELATI', '2300000140', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Mawar No.26'),
(348, 'I GEDE EVAN SUWARDANA', '2300000141', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Kenanga No.29'),
(349, 'Iis Mardotin', '2300000142', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Dahlia No.13'),
(350, 'Jahra Fatimah', '2300000143', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Anggrek No.16'),
(351, 'Juan Aditya Christanto', '2300000144', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Merpati No.24'),
(352, 'KEISYA AULIA ROHMAD', '2300000145', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Cempaka No.33'),
(353, 'LAELA MARWAH', '2300000146', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Melur No.31'),
(354, 'MEICCA ADISYA RATIH', '2300000147', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Flamboyan No.12'),
(355, 'MOCHAMAD SARIFUDIN', '2300000148', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Anyelir No.19'),
(356, 'MUHAMAD BASYAR', '2300000149', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Cemara No.35'),
(357, 'Muhamad Hasanudin', '2300000150', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Pinus No.25'),
(358, 'MUHAMMAD AVIS SENA', '2300000151', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Merak No.37'),
(359, 'Muhammad Fajri', '2300000152', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Melati No.14'),
(360, 'MUHAMMAD NURUL JAMALUDIN', '2300000153', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Mawar No.36'),
(361, 'Nazwatun Nasuha', '2300000154', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Kenanga No.38'),
(362, 'NURALI', '2300000155', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Dahlia No.40'),
(363, 'RAFI EMRALDI', '2300000156', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Melur No.28'),
(364, 'RAMAH MAULANA', '2300000157', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Flamboyan No.41'),
(365, 'REVA NAYLA ZAHRA', '2300000158', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Anyelir No.42'),
(366, 'RIZKI DERMAWAN', '2300000159', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Cemara No.39'),
(367, 'SAHRENDI', '2300000160', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Pinus No.34'),
(368, 'SALWAH', '2300000161', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Merak No.43'),
(369, 'SYIFA AKMALIA', '2300000162', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Melati No.44'),
(370, 'WAHYUDIN', '2300000163', 'XII IPA 1', '2025', 'Laki - Laki', 'Jl. Mawar No.46'),
(371, 'ZAHRA YUMNIATI SA’DIYAH', '2300000164', 'XII IPA 1', '2025', 'Perempuan', 'Jl. Kenanga No.47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `std_jurusan`
--

CREATE TABLE `std_jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `std_mtk` float NOT NULL,
  `std_inggris` float NOT NULL,
  `std_indonesia` float NOT NULL,
  `std_kimia` float NOT NULL,
  `std_biologi` float NOT NULL,
  `std_fisika` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `std_jurusan`
--

INSERT INTO `std_jurusan` (`id_jurusan`, `jurusan`, `std_mtk`, `std_inggris`, `std_indonesia`, `std_kimia`, `std_biologi`, `std_fisika`) VALUES
(1, 'Teknik Kimia', 82, 78, 67, 85, 72, 75),
(2, 'Teknik Sipil', 83, 78, 75, 67, 72, 85),
(5, 'Informatika', 85, 83, 78, 67, 72, 75),
(6, 'Teknik Mesin', 84, 72, 75, 67, 78, 86),
(7, 'Teknik Elektro', 85, 67, 72, 75, 78, 83);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `nama_lengkap`, `email`, `password`) VALUES
(1, 'admin', 'Geyza Falihy', 'bau@gmail.com', '$2y$10$Bgfr1bnkyGvBb1doqn78lOCxHMQ7q/iivUKyR23KVnt0m2dQ1YEZu');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `data_kriteria`
--
ALTER TABLE `data_kriteria`
  ADD PRIMARY KEY (`id_kriteria`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `hasil_vector_s`
--
ALTER TABLE `hasil_vector_s`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_vector_s_ibfk_1` (`id_siswa`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indeks untuk tabel `std_jurusan`
--
ALTER TABLE `std_jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `data_kriteria`
--
ALTER TABLE `data_kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT untuk tabel `hasil_vector_s`
--
ALTER TABLE `hasil_vector_s`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15086;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=372;

--
-- AUTO_INCREMENT untuk tabel `std_jurusan`
--
ALTER TABLE `std_jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `data_kriteria`
--
ALTER TABLE `data_kriteria`
  ADD CONSTRAINT `data_kriteria_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_vector_s`
--
ALTER TABLE `hasil_vector_s`
  ADD CONSTRAINT `hasil_vector_s_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

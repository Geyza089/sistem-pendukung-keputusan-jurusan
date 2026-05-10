<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include '../function.php';

if (!isset($conn) || !$conn) {
    echo json_encode(['error' => 'Koneksi database gagal']);
    exit;
}

// Jika tidak ada parameter siswa, tampilkan daftar siswa
if (!isset($_GET['siswa'])) {
    $result = $conn->query("
        SELECT s.id_siswa, s.nama 
        FROM siswa s
        INNER JOIN data_kriteria dk ON dk.id_siswa = s.id_siswa
    ");

    $siswa = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $siswa[] = $row;
        }
    }

    echo json_encode(['data' => $siswa]);
    exit;
}

$selectedSiswa = intval($_GET['siswa']);
$kriteria = ['mtk', 'inggris', 'indonesia', 'kimia', 'biologi', 'fisika'];

// Ambil data normalisasi siswa
$sql = "SELECT " . implode(", ", array_map(fn($k) => "normalisasi_$k", $kriteria)) . " FROM data_kriteria WHERE id_siswa = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $selectedSiswa);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Data normalisasi siswa tidak ditemukan']);
    exit;
}

$data = $result->fetch_assoc();
$nilai = [];
foreach ($kriteria as $k) {
    $nilai[$k] = floatval($data["normalisasi_$k"]);
}

// Ambil data standar jurusan
$jurusanResult = $conn->query("SELECT jurusan, " . implode(", ", array_map(fn($k) => "std_$k", $kriteria)) . " FROM std_jurusan");

$hasil = [];

if ($jurusanResult && $jurusanResult->num_rows > 0) {

    // Kosongkan hasil sebelumnya (optional)
    $conn->query("DELETE FROM hasil_vector_s WHERE id_siswa = $selectedSiswa");

    while ($jurusan = $jurusanResult->fetch_assoc()) {
        $vector_s = 1;
        foreach ($kriteria as $k) {
            $std = floatval($jurusan["std_$k"]);
            $normalisasi = $nilai[$k];
            if ($std > 0 && $normalisasi > 0) {
                $vector_s *= pow($std, $normalisasi);
            }
        }

        $vector_s = round($vector_s, 6);

        // Simpan ke database
        $jurusan_nama = $conn->real_escape_string($jurusan['jurusan']);
        $conn->query("INSERT INTO hasil_vector_s (id_siswa, jurusan, vector_s) VALUES ($selectedSiswa, '$jurusan_nama', $vector_s)");

        // Tambahkan ke hasil tampilan
        $hasil[] = [
            'jurusan' => $jurusan['jurusan'],
            'vector_s' => $vector_s
        ];
    }
}

ob_end_clean();
echo json_encode(['data' => $hasil]);

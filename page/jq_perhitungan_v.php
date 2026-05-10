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

if (!isset($_GET['siswa'])) {
    echo json_encode(['error' => 'Parameter siswa tidak diberikan']);
    exit;
}

$id_siswa = intval($_GET['siswa']);

// Query gabungan antara hasil_vector_s dan std_jurusan
$sql = "SELECT hv.jurusan, hv.vector_s,
               sj.std_mtk, sj.std_inggris, sj.std_indonesia,
               sj.std_kimia, sj.std_biologi, sj.std_fisika
        FROM hasil_vector_s hv
        JOIN std_jurusan sj ON hv.jurusan = sj.jurusan
        WHERE hv.id_siswa = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_siswa);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Data vector_s tidak ditemukan untuk siswa ini']);
    exit;
}

$rows = [];
$total_vector_s = 0.0;

while ($row = $result->fetch_assoc()) {
    $row['vector_s'] = floatval($row['vector_s']);
    $total_vector_s += $row['vector_s'];
    $rows[] = $row;
}

$data = [];
foreach ($rows as $row) {
    $nilai_v = $row['vector_s'] / $total_vector_s;
    $data[] = [
        'jurusan' => $row['jurusan'],
        'vector_s' => round($row['vector_s'], 6),
        'nilai_v' => round($nilai_v, 6),
        // Tambah data standar jurusan
        'std_mtk' => floatval($row['std_mtk']),
        'std_inggris' => floatval($row['std_inggris']),
        'std_indonesia' => floatval($row['std_indonesia']),
        'std_kimia' => floatval($row['std_kimia']),
        'std_biologi' => floatval($row['std_biologi']),
        'std_fisika' => floatval($row['std_fisika']),
    ];
}

// Urutkan descending berdasarkan nilai_v
usort($data, function ($a, $b) {
    return $b['nilai_v'] <=> $a['nilai_v'];
});

// Tambahkan ranking
foreach ($data as $index => &$item) {
    $item['ranking'] = $index + 1;
}

ob_end_clean();
echo json_encode(['data' => $data]);

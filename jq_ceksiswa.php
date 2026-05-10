<?php
include 'function.php';

if (!isset($_POST['nisn'])) {
    echo json_encode(['status' => 'error', 'message' => 'NISN tidak dikirim.']);
    exit;
}

$nisn = trim($_POST['nisn']);
$data_v = [];
$rekomendasi_terbaik = '';

// Ambil data siswa berdasarkan NISN
$query = $conn->prepare("SELECT * FROM siswa WHERE nisn = ?");
$query->bind_param("s", $nisn);
$query->execute();
$result = $query->get_result();

if ($result && $result->num_rows > 0) {
    $data_siswa = $result->fetch_assoc();
    $id_siswa = $data_siswa['id_siswa'];

    // Ambil data hasil_vector_s untuk siswa ini
    $sql = "SELECT hv.jurusan, hv.vector_s,
                   sj.std_mtk, sj.std_inggris, sj.std_indonesia,
                   sj.std_kimia, sj.std_biologi, sj.std_fisika
            FROM hasil_vector_s hv
            JOIN std_jurusan sj ON hv.jurusan = sj.jurusan
            WHERE hv.id_siswa = ?";
    $stmt2 = $conn->prepare($sql);
    if (!$stmt2) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mempersiapkan query hasil_vector_s.'
        ]);
        exit;
    }

    $stmt2->bind_param("i", $id_siswa);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if (!$result2) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengambil data hasil_vector_s.'
        ]);
        exit;
    }

    if ($result2->num_rows === 0) {
        echo json_encode([
            'status' => 'no_values',
            'message' => 'Nilai siswa atas nama <strong>' . htmlspecialchars($data_siswa['nama']) . '</strong> belum dilakukan penginputan.'
        ]);
        exit;
    }

    $rows = [];
    $total_vector_s = 0.0;

    while ($row = $result2->fetch_assoc()) {
        $row['vector_s'] = floatval($row['vector_s']);
        $total_vector_s += $row['vector_s'];
        $rows[] = $row;
    }

    // Hitung nilai V dan simpan ke array
    foreach ($rows as $row) {
        $nilai_v = $row['vector_s'] / $total_vector_s;
        $data_v[] = [
            'jurusan' => $row['jurusan'],
            'vector_s' => round($row['vector_s'], 6),
            'nilai_v' => round($nilai_v, 6)
        ];
    }

    // Urutkan berdasarkan nilai V
    usort($data_v, fn($a, $b) => $b['nilai_v'] <=> $a['nilai_v']);

    foreach ($data_v as $i => &$item) {
        $item['ranking'] = $i + 1;
        if ($i === 0)
            $rekomendasi_terbaik = $item['jurusan'];
    }

    // Bangun HTML hasil
    $html = "<h5 class='fw-bold'>Data Siswa</h5><ul class='list-group list-group-flush mb-4'>";
    $html .= "<li class='list-group-item'><strong>Nama:</strong> " . htmlspecialchars($data_siswa['nama']) . "</li>";
    $html .= "<li class='list-group-item'><strong>NISN:</strong> " . htmlspecialchars($data_siswa['nisn']) . "</li>";
    $html .= "<li class='list-group-item'><strong>Kelas:</strong> " . htmlspecialchars($data_siswa['kelas']) . "</li>";
    $html .= "<li class='list-group-item'><strong>Tahun:</strong> " . htmlspecialchars($data_siswa['tahun']) . "</li>";
    $html .= "<li class='list-group-item'><strong>Jenis Kelamin:</strong> " . htmlspecialchars($data_siswa['jenis_kelamin']) . "</li>";
    $html .= "<li class='list-group-item'><strong>Alamat:</strong> " . htmlspecialchars($data_siswa['alamat']) . "</li>";
    $html .= "</ul>";

    $html .= "<h5 class='fw-bold'>Hasil Rekomendasi Jurusan</h5>
    <div class='table-responsive'>
        <table class='table table-striped table-hover table-bordered'>
            <thead class='table-light text-center'>
                <tr>
                    <th>Ranking</th>
                    <th>Jurusan</th>
                    <th>Vector S</th>
                    <th>Nilai V</th>
                </tr>
            </thead>
            <tbody>";

    foreach ($data_v as $row) {
        $badge = ($row['ranking'] === 1) ? "<span class='badge bg-success ms-2'>Terbaik</span>" : "";
        $html .= "<tr class='text-center'>
            <td><strong>{$row['ranking']}</strong></td>
            <td>{$row['jurusan']} $badge</td>
            <td>" . number_format($row['vector_s'], 4) . "</td>
            <td>" . number_format($row['nilai_v'], 6) . "</td>
        </tr>";
    }

    $html .= "</tbody></table></div>";

    $html .= "<div class='alert alert-success mt-4'>
        <strong>Rekomendasi Terbaik:</strong> {$rekomendasi_terbaik}
    </div>";

    echo json_encode([
        'status' => 'success',
        'rekomendasi_terbaik' => $rekomendasi_terbaik,
        'nama' => $data_siswa['nama'],
        'html' => $html
    ]);
} else {
    echo json_encode([
        'status' => 'not_found',
        'message' => 'NISN tidak ditemukan dalam data siswa.'
    ]);
}

$query->close();
?>
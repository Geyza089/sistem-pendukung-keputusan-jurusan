<?php
include 'function.php';

$sql = "
    SELECT 
        s.nama,
        hv.jurusan AS rekomendasi_jurusan
    FROM siswa s
    LEFT JOIN (
        SELECT id_siswa, jurusan
        FROM hasil_vector_v
        WHERE rekomendasi_jurusan = 1
    ) hv ON s.id_siswa = hv.id_siswa
";

$result = $conn->query($sql);
?>

<div class="table-responsive mt-4">
    <table class="table table-bordered align-middle text-center">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Rekomendasi Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0):
                $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <?= $row['rekomendasi_jurusan']
                                ? '<strong>' . $row['rekomendasi_jurusan'] . '</strong>'
                                : '<span class="text-muted">Belum ada</span>' ?>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="3" class="text-center">Data tidak tersedia.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
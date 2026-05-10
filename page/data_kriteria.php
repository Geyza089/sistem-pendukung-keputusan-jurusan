<?php
include 'function.php';

function hitung_vector_s($conn, $id_siswa)
{
    $kriteria = ['mtk', 'inggris', 'indonesia', 'kimia', 'biologi', 'fisika'];

    // Ambil data normalisasi siswa
    $sql = "SELECT " . implode(", ", array_map(fn($k) => "normalisasi_$k", $kriteria)) . " FROM data_kriteria WHERE id_siswa = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_siswa);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0)
        return;
    $data = $result->fetch_assoc();

    $nilai = [];
    foreach ($kriteria as $k) {
        $nilai[$k] = floatval($data["normalisasi_$k"]);
    }

    // Ambil data standar jurusan
    $jurusanResult = $conn->query("SELECT jurusan, " . implode(", ", array_map(fn($k) => "std_$k", $kriteria)) . " FROM std_jurusan");

    if ($jurusanResult && $jurusanResult->num_rows > 0) {
        $conn->query("DELETE FROM hasil_vector_s WHERE id_siswa = $id_siswa");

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
            $jurusan_nama = $conn->real_escape_string($jurusan['jurusan']);

            $conn->query("INSERT INTO hasil_vector_s (id_siswa, jurusan, vector_s) VALUES ($id_siswa, '$jurusan_nama', $vector_s)");
        }
    }
}

$swal = '';

// Pagination setup
$limit = 6;
$page = isset($_GET['halaman']) ? (int) $_GET['halaman'] : 1;
$offset = ($page - 1) * $limit;

$total_result = $conn->query("SELECT COUNT(*) AS total FROM data_kriteria");
$total_data = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);

// Tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['id_kriteria'])) {
    $id_siswa = $_POST['id_siswa'] ?? '';
    $mtk = $_POST['mtk'] ?? '';
    $inggris = $_POST['inggris'] ?? '';
    $indonesia = $_POST['indonesia'] ?? '';
    $kimia = $_POST['kimia'] ?? '';
    $biologi = $_POST['biologi'] ?? '';
    $fisika = $_POST['fisika'] ?? '';

    if (!$mtk || !$inggris || !$indonesia || !$kimia || !$biologi || !$fisika || !$id_siswa) {
        $swal = "<script>Swal.fire({ icon: 'warning', title: 'Gagal!', text: 'Semua field wajib diisi!' });</script>";
    } else {
        // Konversi nilai ke skala
        $skala = [
            'mtk' => konversiSkala($mtk),
            'inggris' => konversiSkala($inggris),
            'indonesia' => konversiSkala($indonesia),
            'kimia' => konversiSkala($kimia),
            'biologi' => konversiSkala($biologi),
            'fisika' => konversiSkala($fisika)
        ];

        $total_skala = array_sum($skala);
        $normalisasi = array_map(fn($s) => $s / $total_skala, $skala);

        $stmt = $conn->prepare("INSERT INTO data_kriteria (
            mtk, inggris, indonesia, kimia, biologi, fisika,
            mtk_skala, inggris_skala, indo_skala, kimia_skala, biologi_skala, fisika_skala,
            normalisasi_mtk, normalisasi_inggris, normalisasi_indonesia,
            normalisasi_kimia, normalisasi_biologi, normalisasi_fisika,
            id_siswa
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "ddddddddddddddddddi",
            $mtk,
            $inggris,
            $indonesia,
            $kimia,
            $biologi,
            $fisika,
            $skala['mtk'],
            $skala['inggris'],
            $skala['indonesia'],
            $skala['kimia'],
            $skala['biologi'],
            $skala['fisika'],
            $normalisasi['mtk'],
            $normalisasi['inggris'],
            $normalisasi['indonesia'],
            $normalisasi['kimia'],
            $normalisasi['biologi'],
            $normalisasi['fisika'],
            $id_siswa
        );

        if ($stmt->execute()) {
            hitung_vector_s($conn, $id_siswa); // <== Hitung vector_s
            $swal = "<script>
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data Nilai Berhasil Dihitung.' })
                .then(() => { window.location.href = 'index.php?page=data_kriteria'; });
            </script>";
        } else {
            $error = addslashes($stmt->error);
            $swal = "<script>Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Kesalahan: $error' });</script>";
        }
        $stmt->close();
    }
}

// Edit data
// Proses Edit Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id_kriteria'])) {
    $id_kriteria = intval($_POST['id_kriteria']);
    $mtk = $_POST['mtk'] ?? '';
    $inggris = $_POST['inggris'] ?? '';
    $indonesia = $_POST['indonesia'] ?? '';
    $kimia = $_POST['kimia'] ?? '';
    $biologi = $_POST['biologi'] ?? '';
    $fisika = $_POST['fisika'] ?? '';

    if (!$mtk || !$inggris || !$indonesia || !$kimia || !$biologi || !$fisika) {
        $swal = "<script>
            Swal.fire({ icon: 'warning', title: 'Gagal!', text: 'Semua field wajib diisi!' });
        </script>";
    } else {
        // Konversi ke skala
        $mtk_skala = konversiSkala($mtk);
        $inggris_skala = konversiSkala($inggris);
        $indonesia_skala = konversiSkala($indonesia);
        $kimia_skala = konversiSkala($kimia);
        $biologi_skala = konversiSkala($biologi);
        $fisika_skala = konversiSkala($fisika);

        // Hitung total skala
        $total_skala = $mtk_skala + $inggris_skala + $indonesia_skala + $kimia_skala + $biologi_skala + $fisika_skala;

        // Hitung normalisasi
        $normalisasi_mtk = $mtk_skala / $total_skala;
        $normalisasi_inggris = $inggris_skala / $total_skala;
        $normalisasi_indonesia = $indonesia_skala / $total_skala;
        $normalisasi_kimia = $kimia_skala / $total_skala;
        $normalisasi_biologi = $biologi_skala / $total_skala;
        $normalisasi_fisika = $fisika_skala / $total_skala;

        // Query Update lengkap
        $stmt = $conn->prepare("UPDATE data_kriteria SET 
            mtk = ?, mtk_skala = ?,
            inggris = ?, inggris_skala = ?,
            indonesia = ?, indo_skala = ?,

            kimia = ?, kimia_skala = ?,
            biologi = ?, biologi_skala = ?,
            fisika = ?, fisika_skala = ?,
            normalisasi_mtk = ?, normalisasi_inggris = ?, normalisasi_indonesia = ?,
            normalisasi_kimia = ?, normalisasi_biologi = ?, normalisasi_fisika = ?
            WHERE id_kriteria = ?");

        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }


        $stmt->bind_param(
            "ddddddddddddddddddi", // ← 18 'd' dan 1 'i' (total 19)
            $mtk,
            $mtk_skala,
            $inggris,
            $inggris_skala,
            $indonesia,
            $indonesia_skala,
            $kimia,
            $kimia_skala,
            $biologi,
            $biologi_skala,
            $fisika,
            $fisika_skala,
            $normalisasi_mtk,
            $normalisasi_inggris,
            $normalisasi_indonesia,
            $normalisasi_kimia,
            $normalisasi_biologi,
            $normalisasi_fisika,
            $id_kriteria
        );


        if ($stmt->execute()) {
            // Ambil semua id_siswa yang memiliki data kriteria
            $resultSiswa = $conn->query("SELECT id_siswa FROM data_kriteria");
            if ($resultSiswa && $resultSiswa->num_rows > 0) {
                while ($row = $resultSiswa->fetch_assoc()) {
                    $id_siswa = $row['id_siswa'];
                    hitung_vector_s($conn, $id_siswa); // Hitung ulang untuk setiap siswa
                }
            }

            $swal = "<script>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: 'Data Nilai Berhasil Diperbarui',
            confirmButtonColor: '#10b981'
        }).then(() => { 
            window.location.href = window.location.href; 
        });
    </script>";
        }

        $stmt->close();
    }
}


// Hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_hapus'])) {
    $id = intval($_POST['id_hapus']);
    $res = $conn->query("SELECT id_siswa FROM data_kriteria WHERE id_kriteria = $id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $id_siswa = $row['id_siswa'];
        $conn->query("DELETE FROM hasil_vector_s WHERE id_siswa = $id_siswa");
        $conn->query("DELETE FROM data_kriteria WHERE id_kriteria = $id");
        $swal = "<script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data berhasil Dihapus.' })
            .then(() => { window.location.href = 'index.php?page=data_kriteria'; });
        </script>";
    } else {
        $swal = "<script>Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Data tidak ditemukan.' });</script>";
    }
}
?>


<!-- HTML -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    *{
        font-family: 'Poppins', sans-serif;
    }

    body{
        background:
            linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%);
        color:#1e293b;
    }

    .container{
        animation:fadeIn .4s ease;
    }

    @keyframes fadeIn{
        from{
            opacity:0;
            transform:translateY(10px);
        }
        to{
            opacity:1;
            transform:translateY(0);
        }
    }

    h2{
        color:#0f172a;
        font-weight:700;
        font-size:2rem;
        letter-spacing:.3px;
    }

    /* BUTTON */
    .btn{
        border-radius:14px;
        font-weight:600;
        transition:all .25s ease;
        border:none;
    }

    .btn:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 20px rgba(0,0,0,.08);
    }

    .btn-primary{
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
    }

    .btn-success{
        background:linear-gradient(135deg,#22c55e,#16a34a);
    }

    .btn-warning{
        background:linear-gradient(135deg,#facc15,#eab308);
        color:#111827;
    }

    .btn-danger{
        background:linear-gradient(135deg,#ef4444,#dc2626);
    }

    .btn-outline-secondary{
        border:1px solid #d1d5db;
    }

    /* TABLE */
    .table-responsive{
        background:#fff;
        border-radius:24px;
        overflow:hidden;
        box-shadow:
            0 10px 30px rgba(0,0,0,.06),
            0 2px 10px rgba(0,0,0,.03);
    }

    table.table{
        margin-bottom:0;
        border-collapse:separate;
        border-spacing:0;
        min-width:1000px;
    }

    .table thead{
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
    }

    .table thead th{
        color:#fff;
        border:none;
        padding:18px 14px;
        font-size:.9rem;
        font-weight:600;
        white-space:nowrap;
        text-transform:uppercase;
        letter-spacing:.3px;
    }

    .table tbody td{
        padding:18px 14px;
        vertical-align:middle;
        border-color:#eef2f7;
        font-size:.92rem;
        font-weight:500;
        background:#fff;
    }

    .table tbody tr{
        transition:all .25s ease;
    }

    .table tbody tr:hover{
        background:#f8fbff;
    }

    .table tbody tr:hover td{
        background:#f8fbff;
    }

    .table td small{
        display:block;
        margin-top:3px;
        font-size:.72rem;
        color:#64748b !important;
    }

    /* AKSI BUTTON */
    td .btn-sm{
        width:38px;
        height:38px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border-radius:12px;
    }

    /* FORM */
    .form-label{
        font-weight:600;
        color:#334155;
        margin-bottom:6px;
    }

    .form-control,
    .form-select{
        border-radius:14px;
        border:1px solid #dbeafe;
        padding:12px 14px;
        transition:.2s ease;
        background:#fff;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:#2563eb;
        box-shadow:0 0 0 .15rem rgba(37,99,235,.15);
    }

    /* MODAL */
    .modal-content{
        border:none;
        border-radius:28px;
        overflow:hidden;
        box-shadow:0 20px 50px rgba(0,0,0,.15);
    }

    .modal-header{
        border:none;
        padding:20px 24px;
    }

    .modal-title{
        font-weight:700;
    }

    .modal-body{
        padding:24px;
        background:#fff;
    }

    .modal-footer{
        border:none;
        padding:18px 24px;
        background:#f8fafc;
    }

    /* PAGINATION */
    .pagination{
        gap:6px;
    }

    .pagination .page-link{
        border:none;
        min-width:42px;
        height:42px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:600;
        color:#334155;
        transition:.2s ease;
        background:#fff;
        box-shadow:0 2px 6px rgba(0,0,0,.05);
    }

    .pagination .page-link:hover{
        background:#2563eb;
        color:#fff;
        transform:translateY(-1px);
    }

    .pagination .active .page-link{
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
        color:#fff;
    }

    .pagination .disabled .page-link{
        background:#f1f5f9;
        color:#94a3b8;
        box-shadow:none;
    }

    /* SCROLLBAR */
    .table-responsive::-webkit-scrollbar{
        height:8px;
    }

    .table-responsive::-webkit-scrollbar-thumb{
        background:#cbd5e1;
        border-radius:20px;
    }

    .table-responsive::-webkit-scrollbar-track{
        background:#f8fafc;
    }

    /* MOBILE */
    @media(max-width:768px){

        .container{
            padding-left:12px;
            padding-right:12px;
        }

        h2{
            font-size:1.45rem;
        }

        .d-flex.justify-content-between{
            flex-direction:column;
            gap:12px;
        }

        .btn-primary{
            width:100%;
        }

        .table thead th{
            font-size:.75rem;
            padding:14px 10px;
        }

        .table tbody td{
            font-size:.78rem;
            padding:14px 10px;
        }

        .table td small{
            font-size:.65rem;
        }

        .modal-dialog{
            margin:12px;
        }

        .modal-content{
            border-radius:22px;
        }

        .modal-body{
            padding:18px;
        }

        .pagination{
            justify-content:center;
            flex-wrap:wrap;
        }

        .pagination .page-link{
            min-width:36px;
            height:36px;
            font-size:.8rem;
        }
    }
</style>

<div class="container my-3">
    <h2 class="mb-4 text-center">Data Nilai Siswa dan Skala</h2>

    <div class="d-flex justify-content-between mb-3">
        <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
        </button>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahSiswaModal" tabindex="-1" aria-labelledby="tambahSiswaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form method="POST" class="modal-content shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="tambahSiswaLabel"><i
                            class="bi bi-person-plus-fill me-2"></i>Tambah Data
                        Kriteria</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Pilih Siswa -->
                        <div class="col-md-6">
                            <label for="id_siswa" class="form-label fw-semibold">Pilih Siswa</label>
                            <select name="id_siswa" id="id_siswa" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php
                                $siswa = $conn->query("SELECT id_siswa, nama FROM siswa ORDER BY nama ASC");
                                while ($row = $siswa->fetch_assoc()):
                                    ?>
                                    <option value="<?= $row['id_siswa'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Input Nilai -->
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Matematika</label>
                            <input type="number" name="mtk" class="form-control" placeholder="Contoh: 80" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">B. Inggris</label>
                            <input type="number" name="inggris" class="form-control" placeholder="Contoh: 78" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">B. Indonesia</label>
                            <input type="number" name="indonesia" class="form-control" placeholder="Contoh: 85"
                                required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kimia</label>
                            <input type="number" name="kimia" class="form-control" placeholder="Contoh: 70" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Biologi</label>
                            <input type="number" name="biologi" class="form-control" placeholder="Contoh: 88" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Fisika</label>
                            <input type="number" name="fisika" class="form-control" placeholder="Contoh: 75" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditSiswa" tabindex="-1" aria-labelledby="editSiswaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form method="POST" id="formEditSiswa" class="modal-content shadow">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title text-black" id="editSiswaLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Kriteria
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id_kriteria" id="edit-id">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="edit-mtk" class="form-label fw-semibold">Matematika</label>
                            <input type="number" name="mtk" id="edit-mtk" class="form-control" placeholder="Contoh: 80"
                                required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit-inggris" class="form-label fw-semibold">B. Inggris</label>
                            <input type="number" name="inggris" id="edit-inggris" class="form-control"
                                placeholder="Contoh: 78" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit-indonesia" class="form-label fw-semibold">B. Indonesia</label>
                            <input type="number" name="indonesia" id="edit-indonesia" class="form-control"
                                placeholder="Contoh: 85" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit-kimia" class="form-label fw-semibold">Kimia</label>
                            <input type="number" name="kimia" id="edit-kimia" class="form-control"
                                placeholder="Contoh: 70" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit-biologi" class="form-label fw-semibold">Biologi</label>
                            <input type="number" name="biologi" id="edit-biologi" class="form-control"
                                placeholder="Contoh: 88" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit-fisika" class="form-label fw-semibold">Fisika</label>
                            <input type="number" name="fisika" id="edit-fisika" class="form-control"
                                placeholder="Contoh: 75" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Matematika</th>
                    <th>B. Inggris</th>
                    <th>B. Indonesia</th>
                    <th>Kimia</th>
                    <th>Biologi</th>
                    <th>Fisika</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = $offset + 1;
                $query = "
            SELECT 
                data_kriteria.*, 
                siswa.nama 
            FROM data_kriteria 
            INNER JOIN siswa ON data_kriteria.id_siswa = siswa.id_siswa 
            ORDER BY data_kriteria.id_kriteria DESC
            LIMIT $limit OFFSET $offset
            ";

                $result = $conn->query($query);

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['mtk'] ?> <small class="text-muted">(<?= $row['mtk_skala'] ?>)</small></td>
                            <td><?= $row['inggris'] ?> <small class="text-muted">(<?= $row['inggris_skala'] ?>)</small></td>
                            <td><?= $row['indonesia'] ?> <small class="text-muted">(<?= $row['indo_skala'] ?>)</small></td>
                            <td><?= $row['kimia'] ?> <small class="text-muted">(<?= $row['kimia_skala'] ?>)</small></td>
                            <td><?= $row['biologi'] ?> <small class="text-muted">(<?= $row['biologi_skala'] ?>)</small></td>
                            <td><?= $row['fisika'] ?> <small class="text-muted">(<?= $row['fisika_skala'] ?>)</small></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $row['id_kriteria'] ?>"
                                    data-mtk="<?= htmlspecialchars($row['mtk']) ?>"
                                    data-inggris="<?= htmlspecialchars($row['inggris']) ?>"
                                    data-indonesia="<?= htmlspecialchars($row['indonesia']) ?>"
                                    data-kimia="<?= htmlspecialchars($row['kimia']) ?>"
                                    data-biologi="<?= htmlspecialchars($row['biologi']) ?>"
                                    data-fisika="<?= htmlspecialchars($row['fisika']) ?>" data-bs-toggle="modal"
                                    data-bs-target="#modalEditSiswa">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                    <input type="hidden" name="id_hapus" value="<?= $row['id_kriteria'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data kriteria.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Container -->
    <div class="pagination-nav d-flex justify-content-end mt-3">
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Navigation halaman">
                <ul class="pagination">
                    <!-- Tombol Previous -->
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="index.php?page=data_kriteria&halaman=<?= $page - 1 ?>"
                                aria-label="Previous">
                                <i class="bi bi-chevron-left">Sebelumnya</i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link" aria-label="Previous">
                                <i class="bi bi-chevron-left">Sebelumnya</i>
                            </span>
                        </li>
                    <?php endif; ?>

                    <!-- Nomor Halaman -->
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);

                    // Tampilkan halaman pertama jika tidak termasuk dalam range
                    if ($start_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="index.php?page=data_kriteria&halaman=1">1</a>
                        </li>
                        <?php if ($start_page > 2): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Halaman di sekitar halaman aktif -->
                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=data_kriteria&halaman=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Tampilkan halaman terakhir jika tidak termasuk dalam range -->
                    <?php if ($end_page < $total_pages): ?>
                        <?php if ($end_page < $total_pages - 1): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link"
                                href="index.php?page=data_kriteria&halaman=<?= $total_pages ?>"><?= $total_pages ?></a>
                        </li>
                    <?php endif; ?>

                    <!-- Tombol Next -->
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="index.php?page=data_kriteria&halaman=<?= $page + 1 ?>" aria-label="Next">
                                <i class="bi bi-chevron-right">Selanjutnya</i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link" aria-label="Next">
                                <i class="bi bi-chevron-right">Selanjutnya</i>
                            </span>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Script -->
    <?= $swal ?>
    <script>
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-mtk').value = this.dataset.mtk;
                document.getElementById('edit-inggris').value = this.dataset.inggris;
                document.getElementById('edit-indonesia').value = this.dataset.indonesia;
                document.getElementById('edit-kimia').value = this.dataset.kimia;
                document.getElementById('edit-biologi').value = this.dataset.biologi;
                document.getElementById('edit-fisika').value = this.dataset.fisika;
            });
        });

        function confirmDelete(form) {
            return confirm('Yakin ingin menghapus data ini?');
        }
    </script>
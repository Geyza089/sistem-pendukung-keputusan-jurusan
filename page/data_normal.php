<?php
include 'function.php';

$swal = '';
// Proses Input dan Normalisasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_normalisasi'])) {
    $id_kriteria = $_POST['id_kriteria'];

    // Ambil data kriteria
    $q = $conn->query("SELECT * FROM data_kriteria WHERE id_kriteria = $id_kriteria");
    if ($q && $q->num_rows > 0) {
        $data = $q->fetch_assoc();

        // Hitung total skala untuk normalisasi (jumlah semua nilai)
        $total = $data['mtk'] + $data['inggris'] + $data['indonesia'] + $data['kimia'] + $data['biologi'] + $data['fisika'];

        // Normalisasi nilai masing-masing
        $normal = [
            'mtk' => $data['mtk'] / $total,
            'inggris' => $data['inggris'] / $total,
            'indonesia' => $data['indonesia'] / $total,
            'kimia' => $data['kimia'] / $total,
            'biologi' => $data['biologi'] / $total,
            'fisika' => $data['fisika'] / $total
        ];

        // Insert ke data_normalisasi
        $stmt = $conn->prepare("INSERT INTO data_normalisasi (id_kriteria, normalisasi_mtk, normalisasi_inggris, normalisasi_indonesia, normalisasi_kimia, normalisasi_biologi, normalisasi_fisika) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "idddddd",
            $id_kriteria,
            $normal['mtk'],
            $normal['inggris'],
            $normal['indonesia'],
            $normal['kimia'],
            $normal['biologi'],
            $normal['fisika']
        );

        if ($stmt->execute()) {
            $swal = "<script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data normalisasi berhasil disimpan.' })
        .then(() => { window.location.href = window.location.href; });
    </script>";
        } else {
            $error = addslashes($stmt->error);
            $swal = "<script>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Gagal menyimpan data normalisasi: {$error}' });
    </script>";
        }

        $stmt->close();
    }
}
?>


<!-- HTML dan Bootstrap -->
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
        background: #f1f5f9;
    }

    .container{
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn{
        from{
            opacity:0;
            transform: translateY(10px);
        }
        to{
            opacity:1;
            transform: translateY(0);
        }
    }

    h2{
        color:#0f172a;
        font-weight:700;
        font-size:2rem;
        letter-spacing:0.5px;
    }

    /* TABLE */
    .table-responsive{
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:
            0 4px 12px rgba(0,0,0,0.05),
            0 2px 4px rgba(0,0,0,0.03);
    }

    table.table{
        margin-bottom:0;
        border-collapse:separate;
        border-spacing:0;
        min-width:900px;
    }

    .table thead{
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
    }

    .table thead th{
        color:white;
        font-weight:600;
        font-size:0.92rem;
        border:none;
        padding:18px 14px;
        white-space:nowrap;
        text-transform:uppercase;
        letter-spacing:0.3px;
    }

    .table tbody tr{
        transition:all 0.25s ease;
    }

    .table tbody tr:hover{
        background:#eff6ff;
        transform:scale(1.001);
    }

    .table td{
        padding:16px 14px;
        border-color:#e2e8f0;
        font-size:0.92rem;
        color:#334155;
        font-weight:500;
        background:white;
    }

    .table tbody tr:last-child td{
        border-bottom:none;
    }

    /* BADGE NILAI */
    .table td:not(:nth-child(2)){
        font-weight:600;
    }

    /* BUTTON */
    .btn-primary,
    .btn-success,
    .btn-warning,
    .btn-danger{
        border:none;
        border-radius:12px;
        padding:10px 18px;
        font-weight:600;
        transition:all 0.25s ease;
        box-shadow:0 3px 8px rgba(0,0,0,0.08);
    }

    .btn-primary:hover,
    .btn-success:hover,
    .btn-warning:hover,
    .btn-danger:hover{
        transform:translateY(-2px);
        box-shadow:0 8px 18px rgba(0,0,0,0.12);
    }

    /* FORM */
    .form-control,
    .form-select{
        border-radius:12px;
        padding:10px 14px;
        border:1px solid #dbeafe;
        transition:0.2s;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:#2563eb;
        box-shadow:0 0 0 0.15rem rgba(37,99,235,0.15);
    }

    .form-label{
        font-weight:600;
        color:#334155;
    }

    /* MODAL */
    .modal-content{
        border:none;
        border-radius:22px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,0.12);
    }

    .modal-header{
        border-bottom:1px solid #e2e8f0;
        background:#f8fafc;
    }

    .modal-title{
        font-weight:700;
        color:#0f172a;
    }

    .modal-footer{
        border-top:1px solid #e2e8f0;
        background:#f8fafc;
    }

    /* MOBILE */
    @media (max-width: 768px){

        .container{
            padding-left:12px;
            padding-right:12px;
        }

        h2{
            font-size:1.4rem;
        }

        .table thead th{
            font-size:0.78rem;
            padding:14px 10px;
        }

        .table td{
            font-size:0.8rem;
            padding:13px 10px;
        }

        .btn-primary,
        .btn-success,
        .btn-warning,
        .btn-danger{
            padding:9px 14px;
            font-size:0.85rem;
        }

        .modal-content{
            border-radius:16px;
        }
    }

    /* SCROLLBAR */
    .table-responsive::-webkit-scrollbar{
        height:8px;
    }

    .table-responsive::-webkit-scrollbar-thumb{
        background:#cbd5e1;
        border-radius:10px;
    }

    .table-responsive::-webkit-scrollbar-track{
        background:#f1f5f9;
    }
</style>

<div class="container my-3">
    <h2 class="mb-4 text-center">Data Hasil Normalisasi</h2>
    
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
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = "SELECT 
  dk.id_kriteria,
  dn.normalisasi_mtk,
  dn.normalisasi_inggris,
  dn.normalisasi_indonesia,
  dn.normalisasi_kimia,
  dn.normalisasi_biologi,
  dn.normalisasi_fisika,
  dk.id_siswa,
  s.nama
FROM data_kriteria dk
LEFT JOIN data_kriteria dn ON dk.id_kriteria = dn.id_kriteria
JOIN siswa s ON dk.id_siswa = s.id_siswa
ORDER BY dk.id_kriteria DESC
";
                $result = $conn->query($query);

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                        ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= number_format($row['normalisasi_mtk'], 4) ?></td>
                            <td><?= number_format($row['normalisasi_inggris'], 4) ?></td>
                            <td><?= number_format($row['normalisasi_indonesia'], 4) ?></td>
                            <td><?= number_format($row['normalisasi_kimia'], 4) ?></td>
                            <td><?= number_format($row['normalisasi_biologi'], 4) ?></td>
                            <td><?= number_format($row['normalisasi_fisika'], 4) ?></td>
                        </tr>
                        <?php
                    endwhile;
                else:
                    ?>
                    <tr>
                        <td colspan="10" class="text-center">Belum ada data normalisasi.</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?= $swal ?>

<script>
    // Kalau perlu fungsi confirm delete bisa ditambahkan di sini
</script>
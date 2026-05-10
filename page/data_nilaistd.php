<?php
include 'function.php';

$swal = '';

// Proses Tambah Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['id_jurusan'])) {
    $jurusan = $_POST['jurusan'] ?? '';
    $std_mtk = $_POST['std_mtk'] ?? '';
    $std_inggris = $_POST['std_inggris'] ?? '';
    $std_indonesia = $_POST['std_indonesia'] ?? '';
    $std_kimia = $_POST['std_kimia'] ?? '';
    $std_biologi = $_POST['std_biologi'] ?? '';
    $std_fisika = $_POST['std_fisika'] ?? '';

    // Validasi: Pastikan semua field terisi
    if (!$jurusan || !$std_mtk || !$std_inggris || !$std_indonesia || !$std_kimia || !$std_biologi || !$std_fisika) {
        $swal = "<script>
            Swal.fire({ 
                icon: 'warning', 
                title: 'Gagal!', 
                text: 'Semua field wajib diisi!',
                confirmButtonColor: '#3b82f6'
            });
        </script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO std_jurusan (jurusan, std_mtk, std_inggris, std_indonesia, std_kimia, std_biologi, std_fisika) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $jurusan, $std_mtk, $std_inggris, $std_indonesia, $std_kimia, $std_biologi, $std_fisika);

        if ($stmt->execute()) {
            // Panggil fungsi hitung vector_s
            hitungVectorS($conn);

            $swal = "<script>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: 'Data Jurusan Berhasil Ditambahkan',
            confirmButtonColor: '#10b981'
        }).then(() => { 
            window.location.href = window.location.href; 
        });
    </script>";
        } else {
            $error = addslashes($stmt->error);
            $swal = "<script>
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Gagal!', 
                    text: 'Gagal menambahkan data: {$error}',
                    confirmButtonColor: '#ef4444'
                });
            </script>";
        }
        $stmt->close();
    }
}

// Proses Hapus Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $id = $_POST['hapus_id'];

    $stmt = $conn->prepare("DELETE FROM std_jurusan WHERE id_jurusan = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $swal = "<script>
            Swal.fire({ 
                icon: 'success', 
                title: 'Berhasil!', 
                text: 'Data Jurusan Berhasil Dihapus.',
                confirmButtonColor: '#10b981'
            }).then(() => { 
                window.location.href = window.location.href; 
            });
        </script>";
    } else {
        $swal = "<script>
            Swal.fire({ 
                icon: 'error', 
                title: 'Gagal!', 
                text: 'Gagal menghapus data.',
                confirmButtonColor: '#ef4444'
            });
        </script>";
    }
    $stmt->close();
}

// Proses Edit Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id_jurusan'])) {
    $id_jurusan = $_POST['id_jurusan'];
    $jurusan = $_POST['jurusan'] ?? '';
    $std_mtk = $_POST['std_mtk'] ?? '';
    $std_inggris = $_POST['std_inggris'] ?? '';
    $std_indonesia = $_POST['std_indonesia'] ?? '';
    $std_kimia = $_POST['std_kimia'] ?? '';
    $std_biologi = $_POST['std_biologi'] ?? '';
    $std_fisika = $_POST['std_fisika'] ?? '';

    $stmt = $conn->prepare("UPDATE std_jurusan SET jurusan=?, std_mtk=?, std_inggris=?, std_indonesia=?, std_kimia=?, std_biologi=?, std_fisika=? WHERE id_jurusan=?");
    $stmt->bind_param("sssssssi", $jurusan, $std_mtk, $std_inggris, $std_indonesia, $std_kimia, $std_biologi, $std_fisika, $id_jurusan);

    if ($stmt->execute()) {
        // Panggil ulang perhitungan vector S
        hitungVectorS($conn);

        $swal = "<script>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: 'Data Nilai Jurusan Berhasil Diperbarui',
            confirmButtonColor: '#10b981'
        }).then(() => { 
            window.location.href = window.location.href; 
        });
    </script>";
    } else {
        $swal = "<script>
            Swal.fire({ 
                icon: 'error', 
                title: 'Gagal!', 
                text: 'Gagal memperbarui data.',
                confirmButtonColor: '#ef4444'
            });
        </script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Standar Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.9.0/dist/sweetalert2.all.min.js"></script>

    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--gray-700);
            line-height: 1.6;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 2.5rem 0;
            margin: -2rem -1rem 2rem -1rem;
            border-radius: 0 0 24px 24px;
            box-shadow: var(--shadow-lg);
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .page-subtitle {
            text-align: center;
            opacity: 0.9;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1.5rem 0;
        }

        .btn-modern {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            text-decoration: none;
            cursor: pointer;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary-modern {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-success-modern {
            background: var(--success-color);
            color: white;
        }

        .btn-success-modern:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-warning-modern {
            background: var(--warning-color);
            color: white;
        }

        .btn-warning-modern:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-danger-modern {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger-modern:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-secondary-modern {
            background: var(--gray-100);
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
        }

        .btn-secondary-modern:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }

        .btn-sm-modern {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }

        .card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .card-modern:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
        }

        .table-modern {
            margin-bottom: 0;
        }

        .table-modern thead th {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            color: var(--gray-800);
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem;
            border: none;
            border-bottom: 2px solid var(--gray-200);
        }

        .table-modern tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-700);
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .table-modern tbody tr:hover {
            background: var(--gray-50);
        }

        .badge-modern {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-primary {
            background: #dbeafe;
            color: var(--primary-color);
        }

        .modal-modern .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .modal-modern .modal-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 1.5rem 2rem;
            border: none;
        }

        .modal-modern .modal-header.warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .modal-modern .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-modern .modal-body {
            padding: 2rem;
        }

        .modal-modern .modal-footer {
            padding: 1.5rem 2rem;
            border: none;
            background: var(--gray-50);
        }

        .form-modern {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group-modern {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label-modern {
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.875rem;
        }

        .form-control-modern {
            padding: 0.75rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            background: white;
        }

        .form-control-modern:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray-600);
        }

        .empty-state-icon {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 1rem;
        }

        .empty-state-text {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .empty-state-subtext {
            font-size: 0.9rem;
            color: var(--gray-500);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            align-items: center;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .action-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .table-container {
                border-radius: 12px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="bi bi-mortarboard-fill me-3"></i>
                Nilai Standar Jurusan
            </h1>
            <p class="page-subtitle">Kelola standar nilai minimum untuk setiap jurusan</p>
        </div>

        <!-- Action Bar -->
        <div class="action-bar">
            <div>
                <h3 class="text-gray-800 fw-semibold">Daftar Jurusan</h3>
                <p class="text-muted mb-0">Kelola nilai standar minimum untuk setiap mata pelajaran</p>
            </div>
            <button type="button" class="btn-modern btn-primary-modern" data-bs-toggle="modal"
                data-bs-target="#modalTambahSiswa">
                <i class="bi bi-plus-circle"></i>
                Tambah Jurusan
            </button>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" style="width: 60px;">No</th>
                            <th scope="col" class="text-center">Jurusan</th>
                            <th scope="col" class="text-center">Matematika</th>
                            <th scope="col" class="text-center">B. Inggris</th>
                            <th scope="col" class="text-center">B. Indonesia</th>
                            <th scope="col" class="text-center">Kimia</th>
                            <th scope="col" class="text-center">Biologi</th>
                            <th scope="col" class="text-center">Fisika</th>
                            <th scope="col" class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = "SELECT * FROM std_jurusan ORDER BY id_jurusan DESC";
                        $result = $conn->query($query);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center fw-medium"><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                                <i class="bi bi-book text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium"><?= htmlspecialchars($row['jurusan']) ?></div>
                                                <div class="text-muted small">Program Studi</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-modern badge-primary"><?= htmlspecialchars($row['std_mtk']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-modern badge-primary"><?= htmlspecialchars($row['std_inggris']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-modern badge-primary"><?= htmlspecialchars($row['std_indonesia']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-modern badge-primary"><?= htmlspecialchars($row['std_kimia']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-modern badge-primary"><?= htmlspecialchars($row['std_biologi']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-modern badge-primary"><?= htmlspecialchars($row['std_fisika']) ?></span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-modern btn-warning-modern btn-sm-modern btn-edit"
                                                data-id_jurusan="<?= $row['id_jurusan'] ?>"
                                                data-jurusan="<?= htmlspecialchars($row['jurusan']) ?>"
                                                data-std_mtk="<?= htmlspecialchars($row['std_mtk']) ?>"
                                                data-std_inggris="<?= htmlspecialchars($row['std_inggris']) ?>"
                                                data-std_indonesia="<?= htmlspecialchars($row['std_indonesia']) ?>"
                                                data-std_kimia="<?= htmlspecialchars($row['std_kimia']) ?>"
                                                data-std_biologi="<?= htmlspecialchars($row['std_biologi']) ?>"
                                                data-std_fisika="<?= htmlspecialchars($row['std_fisika']) ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalEditSiswa">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <form method="POST" style="display:inline;" onsubmit="return confirmDelete(this);">
                                                <input type="hidden" name="hapus_id" value="<?= $row['id_jurusan'] ?>">
                                                <button type="submit" class="btn-modern btn-danger-modern btn-sm-modern">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile;
                        else: ?>
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-folder2-open"></i>
                                    </div>
                                    <div class="empty-state-text">Belum ada data jurusan</div>
                                    <div class="empty-state-subtext">Tambahkan jurusan baru untuk memulai</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade modal-modern" id="modalTambahSiswa" tabindex="-1" aria-labelledby="modalTambahLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST" class="form-modern">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Nilai Standar Jurusan
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group-modern">
                                <label class="form-label-modern">Nama Jurusan</label>
                                <input type="text" name="jurusan" class="form-control-modern"
                                    placeholder="Contoh: Teknik Informatika" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Matematika</label>
                                    <input type="number" name="std_mtk" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Bahasa Inggris</label>
                                    <input type="number" name="std_inggris" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Bahasa Indonesia</label>
                                    <input type="number" name="std_indonesia" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Kimia</label>
                                    <input type="number" name="std_kimia" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Biologi</label>
                                    <input type="number" name="std_biologi" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Fisika</label>
                                    <input type="number" name="std_fisika" class="form-control-modern"
                                        placeholder="Nilai minimum" required>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-modern btn-secondary-modern" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle"></i>
                                Batal
                            </button>
                            <button type="submit" class="btn-modern btn-success-modern">
                                <i class="bi bi-check-circle"></i>
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade modal-modern" id="modalEditSiswa" tabindex="-1" aria-labelledby="modalEditLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST" id="formEditSiswa" class="form-modern">
                        <div class="modal-header warning">
                            <h5 class="modal-title">
                                <i class="bi bi-pencil-square"></i>
                                Edit Nilai Standar Jurusan
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="id_jurusan" id="edit-id">

                            <div class="form-group-modern">
                                <label class="form-label-modern">Nama Jurusan</label>
                                <input type="text" name="jurusan" id="edit-jurusan" class="form-control-modern"
                                    placeholder="Contoh: Teknik Kimia" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Matematika</label>
                                    <input type="number" name="std_mtk" id="edit-std_mtk" class="form-control-modern"
                                        placeholder="Nilai standar" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Bahasa Inggris</label>
                                    <input type="number" name="std_inggris" id="edit-std_inggris"
                                        class="form-control-modern" placeholder="Nilai standar" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Bahasa Indonesia</label>
                                    <input type="number" name="std_indonesia" id="edit-std_indonesia"
                                        class="form-control-modern" placeholder="Nilai standar" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Kimia</label>
                                    <input type="number" name="std_kimia" id="edit-std_kimia"
                                        class="form-control-modern" placeholder="Nilai standar" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Biologi</label>
                                    <input type="number" name="std_biologi" id="edit-std_biologi"
                                        class="form-control-modern" placeholder="Nilai standar" required>
                                </div>
                                <div class="form-group-modern">
                                    <label class="form-label-modern">Fisika</label>
                                    <input type="number" name="std_fisika" id="edit-std_fisika"
                                        class="form-control-modern" placeholder="Nilai standar" required>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn-modern btn-secondary-modern" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle"></i>
                                Batal
                            </button>
                            <button type="submit" class="btn-modern btn-warning-modern">
                                <i class="bi bi-check2-circle"></i>
                                Perbarui Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit button event listener
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit-id').value = this.dataset.id_jurusan;
                document.getElementById('edit-jurusan').value = this.dataset.jurusan;
                document.getElementById('edit-std_mtk').value = this.dataset.std_mtk;
                document.getElementById('edit-std_inggris').value = this.dataset.std_inggris;
                document.getElementById('edit-std_indonesia').value = this.dataset.std_indonesia;
                document.getElementById('edit-std_kimia').value = this.dataset.std_kimia;
                document.getElementById('edit-std_biologi').value = this.dataset.std_biologi;
                document.getElementById('edit-std_fisika').value = this.dataset.std_fisika;
            });
        });

        // Delete confirmation
        function confirmDelete(form) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Apakah Anda yakin Ingin Menghapus Jurusan ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-modern',
                    title: 'swal-title',
                    content: 'swal-content'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        // Form validation enhancement
        document.querySelectorAll('.form-control-modern').forEach(input => {
            input.addEventListener('blur', function () {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = 'var(--danger-color)';
                    this.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                } else {
                    this.style.borderColor = 'var(--success-color)';
                    this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                }
            });

            input.addEventListener('input', function () {
                if (this.value.trim()) {
                    this.style.borderColor = 'var(--success-color)';
                    this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                } else {
                    this.style.borderColor = 'var(--gray-200)';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // Add loading state to buttons
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function () {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
                    submitBtn.disabled = true;

                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 2000);
                }
            });
        });

        // Custom SweetAlert2 styles
        const style = document.createElement('style');
        style.textContent = `
            .swal-modern {
                border-radius: 16px !important;
                font-family: 'Inter', sans-serif !important;
            }
            .swal-title {
                font-weight: 600 !important;
                color: var(--gray-800) !important;
            }
            .swal-content {
                color: var(--gray-600) !important;
            }
        `;
        document.head.appendChild(style);

        // Smooth scroll for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <?php if (!empty($swal))
        echo $swal; ?>
</body>

</html>

<?php
function hitungVectorS($conn)
{
    $kriteria = ['mtk', 'inggris', 'indonesia', 'kimia', 'biologi', 'fisika'];

    // Ambil semua siswa yang punya data normalisasi
    $resultSiswa = $conn->query("
        SELECT s.id_siswa, dk.normalisasi_mtk, dk.normalisasi_inggris, dk.normalisasi_indonesia, 
               dk.normalisasi_kimia, dk.normalisasi_biologi, dk.normalisasi_fisika
        FROM siswa s
        JOIN data_kriteria dk ON dk.id_siswa = s.id_siswa
    ");

    // Ambil semua jurusan dan standarnya
    $resultJurusan = $conn->query("
        SELECT * FROM std_jurusan
    ");

    if ($resultSiswa && $resultJurusan) {
        while ($siswa = $resultSiswa->fetch_assoc()) {
            $id_siswa = $siswa['id_siswa'];

            // Kosongkan dulu hasil vector_s untuk siswa ini
            $conn->query("DELETE FROM hasil_vector_s WHERE id_siswa = $id_siswa");

            // Hitung vector S untuk setiap jurusan
            $resultJurusan->data_seek(0); // Reset pointer hasil
            while ($jurusan = $resultJurusan->fetch_assoc()) {
                $vector_s = 1;
                foreach ($kriteria as $k) {
                    $std = floatval($jurusan["std_$k"]);
                    $normalisasi = floatval($siswa["normalisasi_$k"]);
                    if ($std > 0 && $normalisasi > 0) {
                        $vector_s *= pow($std, $normalisasi);
                    }
                }

                $vector_s = round($vector_s, 6);
                $jurusan_nama = $conn->real_escape_string($jurusan['jurusan']);

                $conn->query("INSERT INTO hasil_vector_s (id_siswa, jurusan, vector_s) 
                              VALUES ($id_siswa, '$jurusan_nama', $vector_s)");
            }
        }
    }
}

?>
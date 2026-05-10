<?php
include 'function.php';

$swal = '';

/* =========================
   TAMBAH DATA SISWA
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_siswa'])) {

    $nama = trim($_POST['nama'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if (!$nama || !$nisn || !$kelas || !$tahun || !$jenis_kelamin || !$alamat) {

        $swal = "
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Gagal!',
                text: 'Semua field wajib diisi!'
            });
        </script>";

    } else {

        $stmt = $conn->prepare("INSERT INTO siswa (nama, nisn, kelas, tahun, jenis_kelamin, alamat) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama, $nisn, $kelas, $tahun, $jenis_kelamin, $alamat);

        if ($stmt->execute()) {

            $swal = "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data siswa berhasil ditambahkan.'
                }).then(() => {
                    window.location.href='index.php?page=data_siswa';
                });
            </script>";

        } else {

            $error = addslashes($stmt->error);

            $swal = "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Error : {$error}'
                });
            </script>";
        }

        $stmt->close();
    }
}

/* =========================
   EDIT DATA SISWA
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_siswa'])) {

    $id = intval($_POST['id']);

    $nama = trim($_POST['nama'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tahun = trim($_POST['tahun'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    $stmt = $conn->prepare("UPDATE siswa SET nama=?, nisn=?, kelas=?, tahun=?, jenis_kelamin=?, alamat=? WHERE id_siswa=?");

    $stmt->bind_param("ssssssi", $nama, $nisn, $kelas, $tahun, $jenis_kelamin, $alamat, $id);

    if ($stmt->execute()) {

        $swal = "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data siswa berhasil diperbarui.'
            }).then(() => {
                window.location.href='index.php?page=data_siswa';
            });
        </script>";

    } else {

        $swal = "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memperbarui data.'
            });
        </script>";
    }

    $stmt->close();
}

/* =========================
   HAPUS DATA SISWA
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_hapus'])) {

    $id = intval($_POST['id_hapus']);

    $stmt = $conn->prepare("DELETE FROM siswa WHERE id_siswa=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $swal = "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data siswa berhasil dihapus.'
            }).then(() => {
                window.location.href='index.php?page=data_siswa';
            });
        </script>";

    } else {

        $swal = "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Data gagal dihapus.'
            });
        </script>";
    }

    $stmt->close();
}

/* =========================
   PAGINATION
========================= */

$limit = 5;

$pageNow = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$pageNow = max($pageNow, 1);

$offset = ($pageNow - 1) * $limit;

$filterTahun = $_GET['tahun'] ?? '';

$where = "";
$params = [];
$types = "";

if (!empty($filterTahun)) {

    $where = "WHERE tahun=?";
    $params[] = $filterTahun;
    $types .= "s";
}

/* TOTAL DATA */

$countQuery = "SELECT COUNT(*) as total FROM siswa $where";

if (!empty($params)) {

    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();

    $countResult = $countStmt->get_result();

} else {

    $countResult = $conn->query($countQuery);
}

$totalData = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalData / $limit);

/* AMBIL DATA */

$query = "SELECT * FROM siswa $where ORDER BY id_siswa DESC LIMIT ? OFFSET ?";

$paramsData = $params;
$paramsData[] = $limit;
$paramsData[] = $offset;

$typesData = $types . "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($typesData, ...$paramsData);
$stmt->execute();

$result = $stmt->get_result();

?>

<!-- CDN -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

:root{
    --primary:#2563eb;
    --primary2:#1d4ed8;
    --bg:#f5f7fb;
    --card:#ffffff;
    --text:#1e293b;
    --muted:#64748b;
    --border:#e2e8f0;
}

body{
    font-family:'Poppins',sans-serif;
    background:var(--bg);
}

.page-title{
    font-size:28px;
    font-weight:700;
    color:var(--text);
}

.top-card{
    background:#fff;
    border-radius:20px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    border:none;
}

.btn-modern{
    border:none;
    border-radius:14px;
    padding:12px 18px;
    font-weight:600;
    transition:.3s;
}

.btn-primary-modern{
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    color:#fff;
}

.btn-primary-modern:hover{
    transform:translateY(-2px);
    opacity:.95;
}

.search-box{
    position:relative;
}

.search-box i{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#94a3b8;
}

.search-input{
    padding-left:45px;
    height:50px;
    border-radius:14px;
    border:1px solid var(--border);
}

.search-input:focus{
    border-color:var(--primary);
    box-shadow:none;
}

.table-card{
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.table{
    margin-bottom:0;
}

.table thead{
    background:linear-gradient(135deg,var(--primary),#3b82f6);
    color:#fff;
}

.table th{
    padding:18px;
    font-size:14px;
    font-weight:600;
    border:none;
    white-space:nowrap;
}

.table td{
    padding:16px;
    vertical-align:middle;
    border-color:#f1f5f9;
    font-size:14px;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.btn-action{
    width:38px;
    height:38px;
    border:none;
    border-radius:12px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:.3s;
}

.btn-edit{
    background:#facc15;
    color:#111827;
}

.btn-delete{
    background:#ef4444;
    color:#fff;
}

.btn-action:hover{
    transform:scale(1.06);
}

.pagination-modern{
    display:flex;
    justify-content:center;
    gap:8px;
    flex-wrap:wrap;
    margin-top:30px;
}

.pagination-modern a,
.pagination-modern span{
    min-width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    border:1px solid var(--border);
    background:#fff;
    color:#334155;
    transition:.3s;
}

.pagination-modern a:hover{
    background:var(--primary);
    color:#fff;
}

.pagination-modern .active{
    background:var(--primary);
    color:#fff;
    border-color:var(--primary);
}

.modal-content{
    border:none;
    border-radius:24px;
    overflow:hidden;
}

.modal-header{
    background:linear-gradient(135deg,var(--primary),#3b82f6);
    color:#fff;
    border:none;
    padding:20px 24px;
}

.modal-title{
    font-weight:700;
}

.modal-body{
    padding:24px;
}

.form-label{
    font-weight:600;
    margin-bottom:8px;
    color:#334155;
}

.form-control,
.form-select{
    border-radius:14px;
    min-height:50px;
    border:1px solid var(--border);
}

.form-control:focus,
.form-select:focus{
    border-color:var(--primary);
    box-shadow:none;
}

textarea.form-control{
    min-height:120px;
}

.modal-footer{
    border:none;
    padding:20px 24px;
}

.empty-state{
    padding:50px 20px;
}

.empty-state i{
    font-size:60px;
    color:#cbd5e1;
}

.empty-state p{
    color:#64748b;
    margin-top:10px;
}

@media(max-width:768px){

    .page-title{
        font-size:22px;
    }

    .top-card{
        padding:16px;
    }

    .table th,
    .table td{
        white-space:nowrap;
        font-size:13px;
    }

    .btn-modern{
        width:100%;
    }

    .filter-box{
        width:100%;
    }

    .search-box{
        width:100%;
    }
}

</style>

<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="top-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="page-title mb-1">
                    Manajemen Data Siswa
                </h2>

                <small class="text-muted">
                    Kelola data siswa dengan mudah & modern
                </small>
            </div>

            <button class="btn btn-modern btn-primary-modern"
                    data-bs-toggle="modal"
                    data-bs-target="#tambahSiswaModal">

                <i class="bi bi-plus-circle me-2"></i>
                Tambah Siswa
            </button>

        </div>

        <div class="row mt-4 g-3">

            <!-- SEARCH -->
            <div class="col-lg-8">

                <div class="search-box">

                    <i class="bi bi-search"></i>

                    <input type="text"
                           id="searchInput"
                           class="form-control search-input"
                           placeholder="Cari nama siswa...">

                </div>

            </div>

            <!-- FILTER -->
            <div class="col-lg-4">

                <form method="GET">

                    <input type="hidden" name="page" value="data_siswa">

                    <select name="tahun"
                            class="form-select search-input"
                            onchange="this.form.submit()">

                        <option value="">Semua Tahun Ajaran</option>

                        <?php
                        $tahunQuery = $conn->query("SELECT DISTINCT tahun FROM siswa ORDER BY tahun DESC");

                        while($t = $tahunQuery->fetch_assoc()) :

                            $selected = ($filterTahun == $t['tahun']) ? 'selected' : '';
                        ?>

                        <option value="<?= $t['tahun']; ?>" <?= $selected; ?>>
                            <?= htmlspecialchars($t['tahun']); ?>
                        </option>

                        <?php endwhile; ?>

                    </select>

                </form>

            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="table-responsive">

            <table class="table align-middle" id="tabelSiswa">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if($result && $result->num_rows > 0): ?>

                        <?php
                        $no = $offset + 1;

                        while($row = $result->fetch_assoc()):
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($row['nama']); ?>
                                </strong>
                            </td>

                            <td><?= htmlspecialchars($row['nisn']); ?></td>

                            <td><?= htmlspecialchars($row['kelas']); ?></td>

                            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>

                            <td><?= htmlspecialchars($row['alamat']); ?></td>

                            <td class="text-center">

                                <!-- EDIT -->

                                <button
                                    type="button"
                                    class="btn-action btn-edit btn-open-edit"

                                    data-id="<?= $row['id_siswa']; ?>"
                                    data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                    data-nisn="<?= htmlspecialchars($row['nisn']); ?>"
                                    data-kelas="<?= htmlspecialchars($row['kelas']); ?>"
                                    data-tahun="<?= htmlspecialchars($row['tahun']); ?>"
                                    data-jk="<?= htmlspecialchars($row['jenis_kelamin']); ?>"
                                    data-alamat="<?= htmlspecialchars($row['alamat']); ?>"

                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditSiswa"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <!-- DELETE -->

                                <form method="POST"
                                      class="d-inline form-delete">

                                    <input type="hidden"
                                           name="id_hapus"
                                           value="<?= $row['id_siswa']; ?>">

                                    <button type="submit"
                                            class="btn-action btn-delete">

                                        <i class="bi bi-trash3"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7">

                                <div class="empty-state text-center">

                                    <i class="bi bi-inbox"></i>

                                    <p>
                                        Data siswa tidak ditemukan
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- PAGINATION -->
    <?php if($totalPages > 1): ?>

    <div class="pagination-modern">

        <!-- PREV -->
        <?php if($pageNow > 1): ?>

            <a href="index.php?page=data_siswa&halaman=<?= $pageNow - 1; ?><?= !empty($filterTahun) ? '&tahun='.$filterTahun : ''; ?>">

                <i class="bi bi-chevron-left"></i>

            </a>

        <?php endif; ?>

        <!-- NUMBER -->
        <?php for($i=1; $i <= $totalPages; $i++): ?>

            <?php if($i == $pageNow): ?>

                <span class="active">
                    <?= $i; ?>
                </span>

            <?php else: ?>

                <a href="index.php?page=data_siswa&halaman=<?= $i; ?><?= !empty($filterTahun) ? '&tahun='.$filterTahun : ''; ?>">

                    <?= $i; ?>

                </a>

            <?php endif; ?>

        <?php endfor; ?>

        <!-- NEXT -->
        <?php if($pageNow < $totalPages): ?>

            <a href="index.php?page=data_siswa&halaman=<?= $pageNow + 1; ?><?= !empty($filterTahun) ? '&tahun='.$filterTahun : ''; ?>">

                <i class="bi bi-chevron-right"></i>

            </a>

        <?php endif; ?>

    </div>

    <?php endif; ?>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahSiswaModal" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form method="POST" class="modal-content">

            <input type="hidden" name="tambah_siswa">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Tambah Data Siswa
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            NISN
                        </label>

                        <input type="text"
                               name="nisn"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Kelas
                        </label>

                        <input type="text"
                               name="kelas"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Tahun Ajaran
                        </label>

                        <input type="text"
                               name="tahun"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Jenis Kelamin
                        </label>

                        <select name="jenis_kelamin"
                                class="form-select"
                                required>

                            <option value="">Pilih</option>

                            <option value="Laki - laki">
                                Laki - laki
                            </option>

                            <option value="Perempuan">
                                Perempuan
                            </option>

                        </select>

                    </div>

                    <div class="col-12">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  class="form-control"
                                  required></textarea>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary rounded-4"
                        data-bs-dismiss="modal">

                    Batal

                </button>

                <button type="submit"
                        class="btn btn-primary rounded-4 px-4">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEditSiswa" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form method="POST" class="modal-content">

            <input type="hidden" name="edit_siswa">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Data Siswa
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <input type="hidden"
                       name="id"
                       id="edit-id">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="nama"
                               id="edit-nama"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            NISN
                        </label>

                        <input type="text"
                               name="nisn"
                               id="edit-nisn"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Kelas
                        </label>

                        <input type="text"
                               name="kelas"
                               id="edit-kelas"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Tahun Ajaran
                        </label>

                        <input type="text"
                               name="tahun"
                               id="edit-tahun"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Jenis Kelamin
                        </label>

                        <select name="jenis_kelamin"
                                id="edit-jk"
                                class="form-select"
                                required>

                            <option value="">Pilih</option>

                            <option value="Laki - laki">
                                Laki - laki
                            </option>

                            <option value="Perempuan">
                                Perempuan
                            </option>

                        </select>

                    </div>

                    <div class="col-12">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  id="edit-alamat"
                                  class="form-control"
                                  required></textarea>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary rounded-4"
                        data-bs-dismiss="modal">

                    Batal

                </button>

                <button type="submit"
                        class="btn btn-warning rounded-4 px-4">

                    Update

                </button>

            </div>

        </form>

    </div>

</div>

<script>

/* =========================
   SEARCH
========================= */

const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

    const keyword = this.value.toLowerCase();

    const rows = document.querySelectorAll('#tabelSiswa tbody tr');

    rows.forEach(row => {

        const namaCell = row.children[1];

        if(!namaCell) return;

        const nama = namaCell.textContent.toLowerCase();

        if(nama.includes(keyword)){

            row.style.display = '';

        }else{

            row.style.display = 'none';
        }
    });

});

/* =========================
   EDIT MODAL
========================= */

document.querySelectorAll('.btn-open-edit').forEach(btn => {

    btn.addEventListener('click', function(){

        document.getElementById('edit-id').value = this.dataset.id;
        document.getElementById('edit-nama').value = this.dataset.nama;
        document.getElementById('edit-nisn').value = this.dataset.nisn;
        document.getElementById('edit-kelas').value = this.dataset.kelas;
        document.getElementById('edit-tahun').value = this.dataset.tahun;
        document.getElementById('edit-jk').value = this.dataset.jk;
        document.getElementById('edit-alamat').value = this.dataset.alamat;

    });

});

/* =========================
   DELETE CONFIRM
========================= */

document.querySelectorAll('.form-delete').forEach(form => {

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({

            title: 'Yakin hapus data?',
            text: 'Data tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'

        }).then((result) => {

            if(result.isConfirmed){

                form.submit();
            }

        });

    });

});

</script>

<?= $swal; ?>
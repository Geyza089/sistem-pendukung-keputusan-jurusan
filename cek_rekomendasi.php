<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cek Rekomendasi Jurusan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        header {
            background: linear-gradient(135deg, #0d6efd, #3b8beb);
            color: white;
            padding: 2rem 1rem;
            text-align: center;

        }

        header h2 {
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        header p {
            font-weight: 300;
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        .logo {
            width: 60px;
            height: auto;
            margin-bottom: 10px;
        }

        .card {
            border: none;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.07);
            transition: all 0.3s ease-in-out;
            background-color: #ffffff;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .form-control {
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.3);
        }

        .btn-primary {
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
        }

        #hasil {
            animation: fadeInUp 0.6s ease-in-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- Header Nama Sekolah -->
    <header>
        <img src="gmbr.png" alt="Logo Sekolah" class="logo">
        <h2>SMAN 8 KOTA SERANG</h2>
        <p>Sistem Rekomendasi Jurusan Menggunakan Metode Weighted Product</p>
    </header>

    <div class="container d-flex justify-content-center align-items-center">
        <div class="col-md-8 col-lg-6">
            <div class="card mt-5">
                <div class="card-body">
                    <h4 class="text-center mb-4">
                        <i class="bi bi-search"></i> Cek Rekomendasi Jurusan
                    </h4>
                    <form id="cekForm">
                        <div class="mb-3">
                            <label for="nisn" class="form-label">Masukkan NISN Siswa</label>
                            <input type="number" name="nisn" id="nisn" class="form-control form-control-lg"
                                placeholder=" " required />
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-lightbulb"></i> Lihat Rekomendasi
                            </button>
                        </div>
                    </form>

                    <div id="hasil" class="mt-5"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('cekForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const nisn = document.getElementById('nisn').value.trim();

            if (!nisn) return;

            fetch('jq_ceksiswa.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'nisn=' + encodeURIComponent(nisn)
            })
                .then(res => res.json())
                .then(data => {
                    const hasilContainer = document.getElementById('hasil');
                    hasilContainer.innerHTML = ''; // reset isi

                    switch (data.status) {
                        case 'success':
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                html: `Hallo <b>${data.nama}</b><br> Segera Lihat Rekomendasi Jurusan Kamu`,
                                confirmButtonColor: '#0d6efd',
                                backdrop: true
                            });
                            hasilContainer.innerHTML = data.html;
                            break;

                        case 'no_values':
                            Swal.fire({
                                icon: 'warning',
                                title: 'Nilai Belum Dihitung',
                                html: data.message,
                                confirmButtonColor: '#ffc107'
                            });
                            break;

                        case 'not_found':
                            Swal.fire({
                                icon: 'error',
                                title: 'NISN Tidak Ditemukan',
                                text: 'Silakan periksa kembali NISN yang Anda masukkan.',
                                confirmButtonColor: '#dc3545'
                            });
                            break;

                        case 'error':
                        default:
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan Server',
                                text: data.message || 'Terjadi kesalahan saat mengambil data dari server.',
                                confirmButtonColor: '#dc3545'
                            });
                            break;
                    }
                })
                .catch(() => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mengambil Data',
                        text: 'Terjadi kesalahan koneksi ke server.',
                        confirmButtonColor: '#dc3545'
                    });
                });
        });
    </script>

</body>

</html>
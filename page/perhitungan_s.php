<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vector S Calculator</title>
    <!-- Bootstrap & SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #e5e7eb;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --bg-primary: #f9fafb;
            --bg-secondary: #ffffff;
            --border-color: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .main-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 1rem;
        }

        .card-modern {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
            padding: 3rem;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .page-subtitle {
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 2.5rem;
            font-size: 1.1rem;
        }

        .form-label-modern {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
        }

        .form-select-modern {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 0.875rem 1rem;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-select-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .btn-modern {
            border: none;
            border-radius: var(--border-radius);
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-success-modern {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-success-modern:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #059669, #047857);
        }

        .action-area {
            text-align: center;
            margin: 2rem 0;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }

        .table-modern {
            margin-top: 2rem;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            background: var(--bg-secondary);
        }

        .table-modern table {
            margin: 0;
            border: none;
        }

        .table-modern thead {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        }

        .table-modern thead th {
            color: white;
            font-weight: 600;
            letter-spacing: 0.025em;
            padding: 1.25rem 1rem;
            border: none;
            font-size: 0.95rem;
        }

        .table-modern tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid var(--border-color);
        }

        .table-modern tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
        }

        .table-modern tbody tr:last-child {
            border-bottom: none;
        }

        .table-modern tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            color: var(--text-primary);
            font-weight: 500;
            border: none;
        }

        .alert-modern {
            border: none;
            border-radius: var(--border-radius);
            padding: 1.25rem 1.5rem;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
            margin: 1.5rem 0;
        }

        .alert-warning-modern {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border-left: 4px solid var(--warning-color);
        }

        .alert-danger-modern {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 4px solid var(--danger-color);
        }

        .loading-modern {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem;
        }

        .spinner-modern {
            width: 48px;
            height: 48px;
            border: 4px solid var(--border-color);
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .vector-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: var(--shadow-sm);
        }

        .row-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            color: var(--text-primary);
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .jurusan-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }

            .card-modern {
                padding: 2rem 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .table-modern {
                font-size: 0.9rem;
            }

            .table-modern thead th,
            .table-modern tbody td {
                padding: 1rem 0.75rem;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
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
    <div class="main-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card-modern fade-in">
                        <h1 class="page-title">
                            <i class="bi bi-calculator me-2"></i>
                            Vector S Calculator
                        </h1>
                        <p class="page-subtitle">
                            Sistem Perhitungan Vector S untuk Analisis Data Siswa
                        </p>

                        <div class="mb-4">
                            <label for="selectSiswa" class="form-label form-label-modern">
                                <i class="bi bi-person-circle me-2"></i>
                                Pilih Siswa
                            </label>
                            <select id="selectSiswa" class="form-select form-select-modern" required>
                                <option value="">-- Pilih Siswa --</option>
                            </select>
                        </div>

                        <div id="actionArea" class="action-area" style="display:none;">
                            <button id="btnSimpan" class="btn-modern btn-success-modern">
                                <i class="bi bi-cloud-arrow-up"></i>
                                Simpan Hasil Vector S
                            </button>
                        </div>

                        <div id="resultArea"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectSiswa = document.getElementById('selectSiswa');
            const resultArea = document.getElementById('resultArea');
            const actionArea = document.getElementById('actionArea');
            const btnSimpan = document.getElementById('btnSimpan');

            function showLoading() {
                resultArea.innerHTML = `
                    <div class="loading-modern">
                        <div class="spinner-modern"></div>
                    </div>
                `;
            }

            // Load data siswa ke dropdown
            fetch('page/jq_perhitungan_s.php')
                .then(res => res.json())
                .then(data => {
                    if (data.data?.length > 0) {
                        data.data.forEach(siswa => {
                            const option = document.createElement('option');
                            option.value = siswa.id_siswa;
                            option.textContent = siswa.nama;
                            selectSiswa.appendChild(option);
                        });
                    } else {
                        resultArea.innerHTML = `
                            <div class="alert-modern alert-warning-modern">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Data siswa tidak tersedia.
                            </div>
                        `;
                    }
                })
                .catch(err => {
                    resultArea.innerHTML = `
                        <div class="alert-modern alert-danger-modern">
                            <i class="bi bi-exclamation-octagon me-2"></i>
                            Gagal memuat data siswa: ${err.message}
                        </div>
                    `;
                });

            // Event saat siswa dipilih
            selectSiswa.addEventListener('change', function () {
                const siswaId = this.value;
                if (!siswaId) {
                    resultArea.innerHTML = '';
                    actionArea.style.display = 'none';
                    return;
                }

                showLoading();

                fetch(`page/jq_perhitungan_s.php?siswa=${siswaId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal mengambil data');
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            resultArea.innerHTML = `
                                <div class="alert-modern alert-danger-modern">
                                    <i class="bi bi-exclamation-octagon me-2"></i>
                                    ${data.error}
                                </div>
                            `;
                            actionArea.style.display = 'none';
                            return;
                        }

                        if (!data.data || data.data.length === 0) {
                            resultArea.innerHTML = `
                                <div class="alert-modern alert-warning-modern">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Tidak ada hasil perhitungan untuk siswa ini.
                                </div>
                            `;
                            actionArea.style.display = 'none';
                            return;
                        }

                        let html = `
                            <div class="table-modern fade-in">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="80">No</th>
                                            <th>Jurusan</th>
                                            <th width="150">Vector S</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        `;

                        data.data.forEach((row, i) => {
                            html += `
                                <tr>
                                    <td>
                                        <span class="row-number">${i + 1}</span>
                                    </td>
                                    <td>
                                        <span class="jurusan-name">${row.jurusan}</span>
                                    </td>
                                    <td>
                <span class="vector-badge">${Number(row.vector_s).toFixed(4)}</span>                                    </td>
                                </tr>
                            `;
                        });

                        html += `
                                    </tbody>
                                </table>
                            </div>
                        `;

                        resultArea.innerHTML = html;
                        actionArea.style.display = 'block';
                        btnSimpan.dataset.siswaId = siswaId;
                    })
                    .catch(err => {
                        resultArea.innerHTML = `
                            <div class="alert-modern alert-danger-modern">
                                <i class="bi bi-exclamation-octagon me-2"></i>
                                Terjadi kesalahan: ${err.message}
                            </div>
                        `;
                        actionArea.style.display = 'none';
                    });
            });

            // Aksi Simpan
            btnSimpan.addEventListener('click', function () {
                const siswaId = btnSimpan.dataset.siswaId;

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disimpan!',
                    text: 'Hasil Vector S telah tersimpan dengan sukses',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });

            });
        });
    </script>
</body>

</html>
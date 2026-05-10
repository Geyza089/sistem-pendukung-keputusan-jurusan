<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Jurusan</title>

    <!-- CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --light-gray: #f8fafc;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .main-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .card-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: var(--shadow-xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 3rem;
            width: 100%;
            max-width: 800px;
            position: relative;
            overflow: hidden;
        }

        .card-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), #8b5cf6, #06b6d4);
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary-color), #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 400;
        }

        .form-section {
            margin-bottom: 2.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-select {
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            box-shadow: var(--shadow-sm);
            width: 100%;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            transform: translateY(-1px);
        }

        .loading-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--border-color);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .results-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
            font-weight: 600;
            padding: 1.25rem 1rem;
            border: none;
            font-size: 0.95rem;
            letter-spacing: 0.025em;
        }

        .table tbody td {
            padding: 1.25rem 1rem;
            border-color: var(--border-color);
            font-weight: 500;
            color: var(--text-primary);
        }

        .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.03);
            transition: background-color 0.2s ease;
        }

        .ranking-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .ranking-1 {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            color: #92400e;
        }

        .ranking-2 {
            background: linear-gradient(135deg, #c0c0c0, #e5e5e5);
            color: #374151;
        }

        .ranking-3 {
            background: linear-gradient(135deg, #cd7f32, #d4a574);
            color: #ffffff;
        }

        .ranking-other {
            background: linear-gradient(135deg, var(--light-gray), #f1f5f9);
            color: var(--text-secondary);
        }

        .recommendation-card {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(6, 182, 212, 0.1));
            border: 2px solid rgba(16, 185, 129, 0.2);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .recommendation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--success-color), #06b6d4);
        }

        .recommendation-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--success-color), #06b6d4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .recommendation-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .recommendation-major {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--success-color);
        }

        .alert {
            border-radius: 16px;
            border: none;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1));
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .number-display {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            background: rgba(37, 99, 235, 0.05);
            border-radius: 8px;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .card-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .table thead th,
            .table tbody td {
                padding: 1rem 0.75rem;
                font-size: 0.9rem;
            }

            .recommendation-card {
                padding: 1.5rem;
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
        <div class="card-container">
            <!-- Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="bi bi-mortarboard-fill me-3"></i>
                    Rekomendasi Jurusan
                </h1>
                <p class="page-subtitle">Sistem Pendukung Keputusan Rekomendasi Jurusan</p>
            </div>

            <!-- Form Section -->
            <div class="form-section">
                <label for="selectSiswa" class="form-label">
                    <i class="bi bi-person-fill me-2"></i>
                    Pilih Siswa
                </label>
                <select id="selectSiswa" class="form-select">
                    <option value="">-- Pilih Siswa --</option>
                </select>
            </div>

            <!-- Results Area -->
            <div id="resultArea"></div>
        </div>
    </div>

    <script>
        const selectSiswa = document.getElementById('selectSiswa');
        const resultArea = document.getElementById('resultArea');

        // Fetch student list
        fetch('page/jq_perhitungan_s.php')
            .then(res => res.json())
            .then(data => {
                if (data.data) {
                    data.data.forEach(siswa => {
                        const option = document.createElement('option');
                        option.value = siswa.id_siswa;
                        option.textContent = siswa.nama;
                        selectSiswa.appendChild(option);
                    });
                }
            })
            .catch(err => {
                console.error('Error fetching students:', err);
            });

        // Handle student selection
        selectSiswa.addEventListener('change', () => {
            const siswaId = selectSiswa.value;
            resultArea.innerHTML = '';

            if (!siswaId) return;

            // Show loading
            resultArea.innerHTML = `
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">Memproses data rekomendasi...</div>
                </div>
            `;

            // Fetch results
            fetch('page/jq_perhitungan_v.php?siswa=' + siswaId)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        resultArea.innerHTML = `
                            <div class="alert alert-danger fade-in">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                ${data.error}
                            </div>
                        `;
                        return;
                    }

                    if (!data.data || data.data.length === 0) {
                        resultArea.innerHTML = `
                            <div class="alert alert-warning fade-in">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Data tidak tersedia untuk siswa ini.
                            </div>
                        `;
                        return;
                    }

                    // Build results table
                    let html = `
                        <div class="results-table fade-in">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 140px;">
                                            <i class="bi bi-trophy-fill me-2"></i>Ranking
                                        </th>
                                        <th class="text-center">
                                            <i class="bi bi-book-fill me-2"></i>Jurusan
                                        </th>
                                        <th class="text-center" style="width: 140px;">
                                            <i class="bi bi-calculator-fill me-2"></i>Vector S
                                        </th>
                                        <th class="text-center" style="width: 140px;">
                                            <i class="bi bi-bar-chart-fill me-2"></i>Vector V
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    data.data.forEach(item => {
                        const rankingClass = item.ranking === 1 ? 'ranking-1' :
                            item.ranking === 2 ? 'ranking-2' :
                                item.ranking === 3 ? 'ranking-3' : 'ranking-other';

                        html += `
                            <tr>
                                <td class="text-center">
                                    <div class="ranking-badge ${rankingClass}">
                                        ${item.ranking}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">${item.jurusan}</div>
                                </td>
                                <td class="text-center">
                                    <span class="number-display">${parseFloat(item.vector_s).toFixed(4)}</span>
                                </td>
                                <td class="text-center">
                                    <span class="number-display">${parseFloat(item.nilai_v).toFixed(6)}</span>
                                </td>
                            </tr>
                        `;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;

                    resultArea.innerHTML = html;

                    // Add recommendation card
                    const rekomendasi = data.data.find(item => item.ranking === 1);
                    if (rekomendasi) {
                        const recommendationHtml = `
                            <div class="recommendation-card fade-in">
                                <div class="recommendation-icon">
                                    <i class="bi bi-award-fill"></i></div><div class="recommendation-title">Rekomendasi Terbaik</div>
                                <div class="recommendation-major">${rekomendasi.jurusan}</div>
                                <div class="mt-2 text-muted">
                                    <small>Dengan nilai tertinggi: ${parseFloat(rekomendasi.nilai_v).toFixed(6)}</small>
                                </div>
                            </div>
                        `;
                        resultArea.insertAdjacentHTML('beforeend', recommendationHtml);
                    }
                })
                .catch(err => {
                    resultArea.innerHTML = `
                        <div class="alert alert-danger fade-in">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Error: ${err.message}
                        </div>
                    `;
                });
        });
    </script>
</body>

</html>
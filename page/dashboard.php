<?php
ob_start();

include 'function.php';

/* SESSION */
$show_welcome = false;

if(isset($_SESSION['show_welcome'])){
    $show_welcome = true;
    unset($_SESSION['show_welcome']);
}

/* TOTAL DATA */
$total_alternatif = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM siswa")
);

$total_kriteria = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM data_kriteria")
);

$total_jurusan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM std_jurusan")
);

$max_value = max(
    $total_alternatif,
    $total_kriteria,
    $total_jurusan
);

?>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

:root{

    --primary:#2563eb;
    --primary2:#3b82f6;

    --success:#10b981;
    --warning:#f59e0b;

    --dark:#0f172a;
    --text:#64748b;

    --card:#ffffff;
    --border:#e2e8f0;

    --shadow:
    0 10px 35px rgba(15,23,42,.06);

    --radius:28px;
}

/* DASHBOARD */

.dashboard-wrapper{
    width:100%;
    overflow:hidden;
}

/* =========================
   HERO SECTION
========================= */

.hero-section{

    position:relative;

    overflow:hidden;

    border-radius:34px;

    padding:55px 45px;

    margin-bottom:30px;

    background:
    linear-gradient(
        135deg,
        rgba(37,99,235,.98),
        rgba(59,130,246,.90)
    );

    color:white;

    box-shadow:
    0 20px 45px rgba(37,99,235,.18);
}

/* BACKGROUND EFFECT */

.hero-section::before{

    content:'';

    position:absolute;

    width:380px;
    height:380px;

    border-radius:50%;

    background:
    rgba(255,255,255,.08);

    top:-140px;
    right:-120px;
}

.hero-section::after{

    content:'';

    position:absolute;

    width:260px;
    height:260px;

    border-radius:50%;

    background:
    rgba(255,255,255,.05);

    bottom:-100px;
    left:-70px;
}

/* HERO CONTENT */

.hero-content{
    position:relative;
    z-index:2;
}

.hero-badge{

    display:inline-flex;
    align-items:center;
    gap:8px;

    background:
    rgba(255,255,255,.15);

    padding:
    10px 16px;

    border-radius:50px;

    margin-bottom:22px;

    font-size:.85rem;
    font-weight:600;

    backdrop-filter:blur(8px);
}

.hero-title{

    font-size:2.6rem;
    font-weight:800;

    margin-bottom:15px;

    line-height:1.2;
}

.hero-text{

    max-width:760px;

    line-height:1.9;

    opacity:.92;

    font-size:1rem;
}

/* =========================
   STAT CARD
========================= */

.stat-card{

    background:var(--card);

    border-radius:30px;

    padding:28px;

    border:1px solid #edf2f7;

    height:100%;

    position:relative;

    overflow:hidden;

    transition:.35s ease;

    box-shadow:var(--shadow);
}

.stat-card:hover{

    transform:
    translateY(-8px);

    box-shadow:
    0 18px 45px rgba(15,23,42,.08);
}

/* TOP */

.stat-top{

    display:flex;
    justify-content:space-between;
    align-items:flex-start;

    margin-bottom:25px;
}

/* ICON */

.stat-icon{

    width:68px;
    height:68px;

    border-radius:22px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:1.5rem;

    box-shadow:
    0 10px 25px rgba(0,0,0,.08);
}

.bg-primary-soft{
    background:
    linear-gradient(135deg,#2563eb,#3b82f6);
}

.bg-success-soft{
    background:
    linear-gradient(135deg,#10b981,#34d399);
}

.bg-warning-soft{
    background:
    linear-gradient(135deg,#f59e0b,#fbbf24);
}

/* BADGE */

.stat-badge{

    padding:
    8px 14px;

    border-radius:14px;

    font-size:.78rem;
    font-weight:700;
}

.badge-primary{
    background:#dbeafe;
    color:#2563eb;
}

.badge-success{
    background:#dcfce7;
    color:#16a34a;
}

.badge-warning{
    background:#fef3c7;
    color:#d97706;
}

/* LABEL */

.stat-label{
    color:var(--text);
    font-size:.95rem;
    margin-bottom:10px;
}

/* NUMBER */

.stat-number{

    font-size:2.6rem;
    font-weight:800;

    color:var(--dark);

    margin:0;
}

/* BOTTOM */

.stat-growth{

    margin-top:18px;

    font-size:.88rem;

    color:#16a34a;

    font-weight:600;
}

/* =========================
   CHART CARD
========================= */

.chart-card{

    background:white;

    border-radius:30px;

    padding:30px;

    border:1px solid #edf2f7;

    height:100%;

    box-shadow:var(--shadow);
}

/* HEADER */

.chart-header{

    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:28px;
}

.chart-title{

    font-size:1.1rem;
    font-weight:700;

    color:var(--dark);

    margin-bottom:4px;
}

.chart-subtitle{

    font-size:.88rem;
    color:var(--text);
}

.chart-icon{

    width:58px;
    height:58px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#eff6ff;

    color:var(--primary);

    font-size:1.5rem;
}

/* CHART */

.chart-wrapper{
    position:relative;
    height:330px;
}

/* =========================
   PROGRESS
========================= */

.progress-item{
    margin-bottom:28px;
}

.progress-item:last-child{
    margin-bottom:0;
}

.progress-info{

    display:flex;
    justify-content:space-between;

    margin-bottom:10px;
}

.progress-label{
    font-weight:600;
    color:var(--dark);
}

.progress-value{
    font-weight:700;
    color:var(--text);
}

.progress{

    height:14px;

    border-radius:50px;

    background:#e2e8f0;

    overflow:hidden;
}

.progress-bar{
    border-radius:50px;
}

/* =========================
   MOBILE
========================= */

@media(max-width:991px){

    .hero-section{
        padding:42px 30px;
        border-radius:28px;
    }

    .hero-title{
        font-size:2rem;
    }

}

@media(max-width:768px){

    .hero-section{
        padding:35px 24px;
        border-radius:24px;
    }

    .hero-title{
        font-size:1.7rem;
    }

    .hero-text{
        font-size:.92rem;
        line-height:1.7;
    }

    .stat-card{
        padding:24px;
        border-radius:26px;
    }

    .stat-number{
        font-size:2.1rem;
    }

    .chart-card{
        padding:24px;
        border-radius:26px;
    }

    .chart-wrapper{
        height:260px;
    }

    .chart-header{
        flex-direction:column;
        align-items:flex-start;
        gap:14px;
    }

}

</style>

<div class="dashboard-wrapper">

    <!-- HERO -->

    <div class="hero-section">

        <div class="hero-content">

            <div class="hero-badge">

                <i class="bi bi-stars"></i>

                Smart Decision Support System

            </div>

            <h1 class="hero-title">
                Dashboard SPK Jurusan
            </h1>

            <p class="hero-text">

                Sistem pendukung keputusan rekomendasi jurusan perguruan tinggi
                berbasis metode Weighted Product untuk membantu proses
                analisis dan pengambilan keputusan secara efektif,
                modern, dan akurat.

            </p>

        </div>

    </div>

    <!-- STATISTIC -->

    <div class="row g-4 mb-4">

        <!-- SISWA -->

        <div class="col-xl-4 col-md-6">

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon bg-primary-soft">

                        <i class="bi bi-people-fill"></i>

                    </div>

                    <div class="stat-badge badge-primary">
                        Data Aktif
                    </div>

                </div>

                <div class="stat-label">
                    Total Data Siswa
                </div>

                <h2 class="stat-number">
                    <?= $total_alternatif ?>
                </h2>

                <div class="stat-growth">

                    <i class="bi bi-arrow-up-right"></i>

                    Data siswa terdaftar

                </div>

            </div>

        </div>

        <!-- KRITERIA -->

        <div class="col-xl-4 col-md-6">

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon bg-success-soft">

                        <i class="bi bi-ui-checks-grid"></i>

                    </div>

                    <div class="stat-badge badge-success">
                        Penilaian
                    </div>

                </div>

                <div class="stat-label">
                    Total Kriteria
                </div>

                <h2 class="stat-number">
                    <?= $total_kriteria ?>
                </h2>

                <div class="stat-growth">

                    <i class="bi bi-check-circle"></i>

                    Kriteria aktif digunakan

                </div>

            </div>

        </div>

        <!-- JURUSAN -->

        <div class="col-xl-4 col-md-12">

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon bg-warning-soft">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                    <div class="stat-badge badge-warning">
                        Jurusan
                    </div>

                </div>

                <div class="stat-label">
                    Total Jurusan
                </div>

                <h2 class="stat-number">
                    <?= $total_jurusan ?>
                </h2>

                <div class="stat-growth">

                    <i class="bi bi-diagram-3"></i>

                    Jurusan tersedia

                </div>

            </div>

        </div>

    </div>

    <!-- CHART -->

    <div class="row g-4">

        <!-- DONUT -->

        <div class="col-lg-6">

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <div class="chart-title">
                            Distribusi Data
                        </div>

                        <div class="chart-subtitle">
                            Visualisasi keseluruhan data sistem
                        </div>

                    </div>

                    <div class="chart-icon">

                        <i class="bi bi-pie-chart-fill"></i>

                    </div>

                </div>

                <div class="chart-wrapper">

                    <canvas id="myChart"></canvas>

                </div>

            </div>

        </div>

        <!-- PROGRESS -->

        <div class="col-lg-6">

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <div class="chart-title">
                            Analisis Sistem
                        </div>

                        <div class="chart-subtitle">
                            Perbandingan total data keseluruhan
                        </div>

                    </div>

                    <div class="chart-icon">

                        <i class="bi bi-bar-chart-fill"></i>

                    </div>

                </div>

                <!-- ITEM -->

                <div class="progress-item">

                    <div class="progress-info">

                        <div class="progress-label">
                            Data Siswa
                        </div>

                        <div class="progress-value">
                            <?= $total_alternatif ?>
                        </div>

                    </div>

                    <div class="progress">

                        <div
                        class="progress-bar bg-primary"
                        style="width:<?= ($total_alternatif / $max_value) * 100 ?>%">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->

                <div class="progress-item">

                    <div class="progress-info">

                        <div class="progress-label">
                            Data Kriteria
                        </div>

                        <div class="progress-value">
                            <?= $total_kriteria ?>
                        </div>

                    </div>

                    <div class="progress">

                        <div
                        class="progress-bar bg-success"
                        style="width:<?= ($total_kriteria / $max_value) * 100 ?>%">
                        </div>

                    </div>

                </div>

                <!-- ITEM -->

                <div class="progress-item">

                    <div class="progress-info">

                        <div class="progress-label">
                            Data Jurusan
                        </div>

                        <div class="progress-value">
                            <?= $total_jurusan ?>
                        </div>

                    </div>

                    <div class="progress">

                        <div
                        class="progress-bar bg-warning"
                        style="width:<?= ($total_jurusan / $max_value) * 100 ?>%">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- CHART -->

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type:'doughnut',

    data:{

        labels:[
            'Data Siswa',
            'Kriteria',
            'Jurusan'
        ],

        datasets:[{

            data:[
                <?= $total_alternatif ?>,
                <?= $total_kriteria ?>,
                <?= $total_jurusan ?>
            ],

            backgroundColor:[
                '#2563eb',
                '#10b981',
                '#f59e0b'
            ],

            borderWidth:0,
            hoverOffset:12

        }]
    },

    options:{

        responsive:true,
        maintainAspectRatio:false,

        cutout:'72%',

        plugins:{

            legend:{

                position:'bottom',

                labels:{
                    usePointStyle:true,
                    pointStyle:'circle',
                    padding:22,
                    font:{
                        size:13
                    }
                }
            }
        }
    }

});

</script>

<!-- WELCOME ALERT -->

<?php if($show_welcome): ?>

<script>

Swal.fire({

    toast:true,

    position:'top-end',

    icon:'success',

    title:'Selamat Datang 👋',

    text:'Sistem siap digunakan',

    showConfirmButton:false,

    timer:2500,

    timerProgressBar:true

});

</script>

<?php endif; ?>

<?php ob_end_flush(); ?>
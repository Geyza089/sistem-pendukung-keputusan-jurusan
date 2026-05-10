<?php $page = $_GET['page'] ?? 'dashboard'; ?>

<!-- BOOTSTRAP ICON -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root{
    --sidebar-width: 285px;

    --primary: #2563eb;
    --primary2: #3b82f6;

    --dark: #0f172a;
    --dark2: #111c44;

    --white: #ffffff;
    --text: #cbd5e1;
    --muted: #94a3b8;

    --border: rgba(255,255,255,.08);

    --shadow:
        0 10px 30px rgba(0,0,0,.10);

    --radius: 22px;
}

/* RESET */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY */

body{
    background:#f1f5f9;
    font-family:
    'Inter',
    'Segoe UI',
    sans-serif;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    position: fixed;
    top: 0;
    left: 0;

    width: var(--sidebar-width);
    height: 100vh;

    background:
    linear-gradient(
        180deg,
        var(--dark),
        var(--dark2)
    );

    padding: 22px 18px;

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1050;

    transition: .35s ease;

    box-shadow: var(--shadow);
}

/* SCROLLBAR */

.sidebar::-webkit-scrollbar{
    width:5px;
}

.sidebar::-webkit-scrollbar-thumb{
    background:rgba(255,255,255,.15);
    border-radius:50px;
}

/* =========================
   LOGO AREA
========================= */

.logo-area{
    display:flex;
    align-items:center;
    gap:14px;

    padding-bottom:24px;
    margin-bottom:24px;

    border-bottom:1px solid var(--border);
}

.logo-area img{
    width:58px;
    height:58px;

    border-radius:18px;

    object-fit:cover;

    background:white;
    padding:5px;

    box-shadow:
    0 8px 20px rgba(0,0,0,.15);
}

.logo-title{
    color:white;
    font-size:1.15rem;
    font-weight:700;
    line-height:1.2;
}

.logo-subtitle{
    color:var(--muted);
    font-size:.78rem;
    margin-top:5px;
}

/* =========================
   MENU TITLE
========================= */

.sidebar-title{
    color:#64748b;

    font-size:.72rem;
    font-weight:700;

    letter-spacing:1px;

    margin:
    25px 12px 14px;
}

/* =========================
   NAVIGATION
========================= */

.sidebar .nav{
    gap:6px;
}

.sidebar .nav-link{
    position:relative;

    display:flex;
    align-items:center;
    gap:14px;

    color:var(--text);

    padding:14px 16px;

    border-radius:18px;

    font-size:.95rem;
    font-weight:500;

    transition:.25s ease;

    overflow:hidden;
}

/* ICON */

.sidebar .nav-link i{
    font-size:1.1rem;
    min-width:22px;
}

/* HOVER */

.sidebar .nav-link:hover{
    background:rgba(255,255,255,.08);

    color:white;

    transform:translateX(4px);
}

/* ACTIVE */

.sidebar .nav-link.active{
    background:
    linear-gradient(
        135deg,
        var(--primary),
        var(--primary2)
    );

    color:white;

    box-shadow:
    0 10px 25px rgba(37,99,235,.35);
}

/* ACTIVE GLOW */

.sidebar .nav-link.active::before{
    content:'';

    position:absolute;

    top:0;
    left:0;

    width:5px;
    height:100%;

    background:white;

    border-radius:20px;
}

/* =========================
   LOGOUT
========================= */

.logout-btn{
    margin-top:32px;
    padding-top:22px;

    border-top:1px solid var(--border);
}

.logout-btn .nav-link{
    color:#f87171;
}

.logout-btn .nav-link:hover{
    background:rgba(248,113,113,.10);
    color:#fff;
}

/* =========================
   MOBILE TOGGLE
========================= */

.mobile-toggle{
    position:fixed;

    top:18px;
    left:18px;

    width:48px;
    height:48px;

    border:none;
    border-radius:16px;

    background:
    linear-gradient(
        135deg,
        var(--primary),
        var(--primary2)
    );

    color:white;

    display:none;

    align-items:center;
    justify-content:center;

    z-index:1200;

    cursor:pointer;

    box-shadow:
    0 10px 25px rgba(37,99,235,.35);

    transition:.2s ease;
}

.mobile-toggle:hover{
    transform:scale(1.05);
}

/* =========================
   OVERLAY
========================= */

.overlay{
    position:fixed;
    inset:0;

    background:rgba(15,23,42,.55);

    backdrop-filter:blur(3px);

    z-index:1040;

    opacity:0;
    visibility:hidden;

    transition:.3s ease;
}

.overlay.show{
    opacity:1;
    visibility:visible;
}

/* =========================
   CONTENT WRAPPER
========================= */

.main-content{
    margin-left: var(--sidebar-width);
    padding: 30px;
    transition: .35s ease;
}

/* =========================
   MOBILE
========================= */

@media(max-width:991px){

    .mobile-toggle{
        display:flex;
    }

    .sidebar{
        left:-100%;
    }

    .sidebar.show{
        left:0;
    }

    .main-content{
        margin-left:0;
        padding:90px 18px 20px;
    }
}

/* =========================
   SMALL MOBILE
========================= */

@media(max-width:480px){

    .sidebar{
        width:85%;
    }

    .logo-title{
        font-size:1rem;
    }

    .sidebar .nav-link{
        font-size:.9rem;
        padding:13px 14px;
    }
}

</style>

<!-- MOBILE BUTTON -->

<button class="mobile-toggle" id="toggleBtn">

    <i class="bi bi-list fs-4"></i>

</button>

<!-- OVERLAY -->

<div class="overlay" id="overlay"></div>

<!-- SIDEBAR -->

<div class="sidebar" id="sidebar">

    <!-- LOGO -->

    <div class="logo-area">

        <img src="gmbr.png" alt="Logo">

        <div>

            <div class="logo-title">
                SPK Jurusan
            </div>

            <div class="logo-subtitle">
                SMAN 8 Kota Serang
            </div>

        </div>

    </div>

    <!-- MENU -->

    <div class="sidebar-title">
        MAIN MENU
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">

            <a href="index.php?page=dashboard"
            class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>">

                <i class="bi bi-grid-fill"></i>
                Dashboard

            </a>

        </li>

        <li class="nav-item">

            <a href="index.php?page=data_siswa"
            class="nav-link <?= ($page == 'data_siswa') ? 'active' : '' ?>">

                <i class="bi bi-people-fill"></i>
                Data Siswa

            </a>

        </li>

        <li class="nav-item">

            <a href="index.php?page=data_kriteria"
            class="nav-link <?= ($page == 'data_kriteria') ? 'active' : '' ?>">

                <i class="bi bi-ui-checks-grid"></i>
                Data Kriteria

            </a>

        </li>

        <li class="nav-item">

            <a href="index.php?page=data_normal"
            class="nav-link <?= ($page == 'data_normal') ? 'active' : '' ?>">

                <i class="bi bi-sliders"></i>
                Data Normalisasi

            </a>

        </li>

    </ul>

    <!-- PERHITUNGAN -->

    <div class="sidebar-title">
        PERHITUNGAN
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">

            <a href="index.php?page=data_nilaistd"
            class="nav-link <?= ($page == 'data_nilaistd') ? 'active' : '' ?>">

                <i class="bi bi-journal-check"></i>
                Nilai Standar

            </a>

        </li>

        <li class="nav-item">

            <a href="index.php?page=perhitungan_v"
            class="nav-link <?= ($page == 'perhitungan_v') ? 'active' : '' ?>">

                <i class="bi bi-bar-chart-fill"></i>
                Hasil Rekomendasi

            </a>

        </li>

    </ul>

    <!-- LOGOUT -->

    <ul class="nav flex-column logout-btn">

        <li class="nav-item">

            <a href="logout.php"
            class="nav-link">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </a>

        </li>

    </ul>

</div>

<script>

const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleBtn');
const overlay = document.getElementById('overlay');

toggleBtn.onclick = () => {

    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');

}

/* CLOSE SIDEBAR */

overlay.onclick = () => {

    sidebar.classList.remove('show');
    overlay.classList.remove('show');

}

/* AUTO CLOSE MOBILE */

document.querySelectorAll('.sidebar .nav-link')
.forEach(link => {

    link.addEventListener('click', () => {

        if(window.innerWidth < 992){

            sidebar.classList.remove('show');
            overlay.classList.remove('show');

        }

    });

});

</script>
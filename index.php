<?php

session_start();

$page = $_GET['page'] ?? 'dashboard';

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SPK Jurusan | Admin Dashboard</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- BOOTSTRAP ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

:root{

    --sidebar-width:285px;

    --primary:#2563eb;
    --primary2:#3b82f6;

    --bg:#f1f5f9;
    --white:#ffffff;

    --text:#0f172a;
    --muted:#64748b;

    --border:#e2e8f0;

    --shadow:
    0 10px 35px rgba(15,23,42,.06);

    --radius:24px;
}

/* RESET */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY */

body{
    font-family:'Inter',sans-serif;
    background:var(--bg);
    overflow-x:hidden;
    color:var(--text);
}

/* WRAPPER */

.wrapper{
    min-height:100vh;
    width:100%;
}

/* MAIN CONTENT */

.main-content{

    margin-left:var(--sidebar-width);

    min-height:100vh;

    transition:.35s ease;

    position:relative;
}

/* TOPBAR */

.topbar{

    position:sticky;
    top:0;

    z-index:999;

    background:
    rgba(255,255,255,.75);

    backdrop-filter:blur(12px);

    border-bottom:
    1px solid rgba(226,232,240,.8);

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:
    22px 30px;

}

/* TITLE */

.topbar-title h4{
    margin:0;
    font-size:1.4rem;
    font-weight:700;
    color:var(--text);
}

.topbar-title p{
    margin:0;
    margin-top:4px;
    color:var(--muted);
    font-size:.92rem;
}

/* RIGHT */

.topbar-right{
    display:flex;
    align-items:center;
    gap:15px;
}

/* DATE */

.date-box{

    background:white;

    padding:
    10px 16px;

    border-radius:16px;

    border:1px solid var(--border);

    font-size:.88rem;
    color:var(--muted);

    box-shadow:var(--shadow);
}

/* PROFILE */

.profile-box{

    display:flex;
    align-items:center;
    gap:12px;

    background:white;

    padding:
    10px 14px;

    border-radius:18px;

    border:1px solid var(--border);

    box-shadow:var(--shadow);
}

.profile-avatar{

    width:42px;
    height:42px;

    border-radius:50%;

    background:
    linear-gradient(
        135deg,
        var(--primary),
        var(--primary2)
    );

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;
    font-weight:700;
}

.profile-name{
    font-size:.92rem;
    font-weight:600;
    color:var(--text);
}

.profile-role{
    font-size:.78rem;
    color:var(--muted);
}

/* CONTENT */

.content-area{
    padding:30px;
}

/* CARD STYLE */

.card-modern{

    background:white;

    border:none;

    border-radius:var(--radius);

    padding:25px;

    box-shadow:var(--shadow);
}

/* MOBILE */

@media(max-width:991px){

    .main-content{
        margin-left:0;
    }

    .topbar{

        flex-direction:column;
        align-items:flex-start;

        gap:18px;

        padding:
        90px 18px 18px;
    }

    .topbar-right{
        width:100%;
        justify-content:space-between;
    }

    .content-area{
        padding:18px;
    }

}

/* SMALL MOBILE */

@media(max-width:576px){

    .topbar-title h4{
        font-size:1.15rem;
    }

    .topbar-right{
        flex-direction:column;
        align-items:stretch;
    }

    .profile-box,
    .date-box{
        width:100%;
    }

    .content-area{
        padding:15px;
    }

}

</style>

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <?php include('page/sidebar.php'); ?>

    <!-- MAIN CONTENT -->

    <div class="main-content">

            <div class="topbar-right">

            </div>
        <!-- CONTENT -->

        <div class="content-area">

            <?php

            switch ($page) {

                case 'dashboard':
                    include('page/dashboard.php');
                break;

                case 'data_kriteria':
                    include('page/data_kriteria.php');
                break;

                case 'data_nilaistd':
                    include('page/data_nilaistd.php');
                break;

                case 'penilaian':
                    include('page/penilaian.php');
                break;

                case 'data_siswa':
                    include('page/data_siswa.php');
                break;

                case 'data_normal':
                    include('page/data_normal.php');
                break;

                case 'perhitungan_s':
                    include('page/perhitungan_s.php');
                break;

                case 'perhitungan_v':
                    include('page/perhitungan_v.php');
                break;

                default:
                    echo "
                    <div class='alert alert-danger rounded-4 shadow-sm border-0'>
                        Halaman tidak ditemukan!
                    </div>
                    ";
                break;
            }

            ?>

        </div>

    </div>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
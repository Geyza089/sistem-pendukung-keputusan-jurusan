<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        // Tampilkan SweetAlert dan redirect setelahnya
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Logout',
            text: 'Anda akan diarahkan ke halaman login.',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = 'login.php';
        });

        // Sebagai backup jika user tidak klik apa-apa
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 2500);
    </script>
</body>
</html>

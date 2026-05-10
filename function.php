<?php
$host = "localhost";      // Nama host database
$username = "root";           // Username MySQL (default: root)
$password = "";               // Password MySQL (kosongkan jika default)
$database = "sma";         // Nama database

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


function konversiSkala($nilai)
{
    if ($nilai <= 75)
        return 1;
    elseif ($nilai <= 80)
        return 2;
    elseif ($nilai <= 85)
        return 3;
    elseif ($nilai <= 90)
        return 4;
    else
        return 5; // 91 ke atas
}

?>
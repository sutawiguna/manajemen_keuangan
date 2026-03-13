<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// koneksi database agar bisa digunakan oleh halaman lain
require_once "../db_config.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Keuangan</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <header class="header">
        <h1>Manajemen Keuangan</h1>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <ul>
                <li><a href="dashboard.php">Menu Utama</a></li>
                <li><a href="dashboard.php?page=catat_transaksi">Catat Transaksi</a></li>
                <li><a href="dashboard.php?page=laporan_keuangan">Laporan Keuangan</a></li>
                <li><a href="dashboard.php?page=atur_anggaran">Atur Anggaran</a></li>
                <li><a href="dashboard.php?page=lihat_anggaran">Lihat Anggaran</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="content">
            <?php

            if (isset($_GET['page'])) {

                $page = $_GET['page'];

                $allowed_pages = [
                    'catat_transaksi',
                    'laporan_keuangan',
                    'atur_anggaran',
                    'lihat_anggaran'
                ];

                if (in_array($page, $allowed_pages)) {

                    $file = $page . '.php';

                    if (file_exists($file)) {

                        include($file);

                    } else {

                        echo "<h2>Halaman tidak ditemukan!</h2>";

                    }

                } else {

                    echo "<h2>Halaman tidak valid!</h2>";

                }

            } else {

                $imagePath = "../assets/img/selamat-datang.png";

                if (file_exists($imagePath)) {

                    echo '
                    <div class="main-image">
                        <img src="' . $imagePath . '" alt="Selamat Datang">
                        <h1>Selamat Datang, ' . htmlspecialchars($_SESSION['user_name']) . '!</h1>
                        <p>Gunakan menu di samping untuk mengelola keuangan Anda.</p>
                    </div>';

                } else {

                    echo "<h2>Gambar tidak ditemukan!</h2>";

                }

            }

            ?>
        </main>
    </div>
</body>
</html>
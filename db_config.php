<?php
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "manajemen_keuangan"; 

// Membuat koneksi ke database
$conn = new mysqli($host, $username, $password, $database);

// Memeriksa apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>

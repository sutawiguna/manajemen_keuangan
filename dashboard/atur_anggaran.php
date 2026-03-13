<?php
include '../db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$id_pengguna = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $periode = $_POST['periode'];
    $nominal = filter_var($_POST['nominal'], FILTER_VALIDATE_FLOAT);
    $jenis_anggaran = $_POST['jenis_anggaran'];
    $deskripsi = $_POST['deskripsi'];
    $tgl_anggaran = date('Y-m-d');

    if (!empty($periode) && $nominal !== false && !empty($jenis_anggaran) && !empty($deskripsi)) {
        $sql = "INSERT INTO anggaran (id_pengguna, jenis_anggaran, nominal, tgl_anggaran, periode, deskripsi) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("issdss", $id_pengguna, $jenis_anggaran, $nominal, $tgl_anggaran, $periode, $deskripsi);
            if ($stmt->execute()) {
                $message = '<p class="success">Anggaran berhasil ditambahkan!</p>';
            } else {
                $message = '<p class="error">Gagal menambahkan anggaran: ' . $stmt->error . '</p>';
            }
            $stmt->close();
        } else {
            $message = '<p class="error">Kesalahan query: ' . $conn->error . '</p>';
        }
    } else {
        $message = '<p class="error">Mohon isi semua data dengan benar.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Anggaran</title>
    <link rel="stylesheet" href="../assets/css/atur_anggaran.css">
</head>
<body>
    <div class="container">
        <h2>Atur Anggaran</h2>

        <div class="message">
            <?= isset($message) ? $message : '' ?>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="jenis_anggaran">Jenis Anggaran:</label>
                <input type="text" id="jenis_anggaran" name="jenis_anggaran" required>
            </div>

            <div class="form-group">
                <label for="periode">Periode:</label>
                <input type="date" id="periode" name="periode" required>
            </div>

            <div class="form-group">
                <label for="nominal">Nominal Anggaran (Rp):</label>
                <input type="number" id="nominal" name="nominal" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </div>
</body>
</html>

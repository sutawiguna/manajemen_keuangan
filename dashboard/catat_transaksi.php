<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db_config.php';
require_once '../app/core/autoload.php';

use App\Models\Transaksi;

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$message = '';
$id_pengguna = $_SESSION['user_id'];

$transaksi = new Transaksi($conn);

$query = "SELECT id_pengguna FROM pengguna WHERE id_pengguna = ?";
$stmt_check = $conn->prepare($query);
$stmt_check->bind_param("i", $id_pengguna);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows === 0) {

    $message = '<p class="error">Pengguna tidak ditemukan. Silakan login terlebih dahulu.</p>';

} else {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $deskripsi = trim($_POST['deskripsi']);
        $nominal = filter_var($_POST['nominal'], FILTER_VALIDATE_FLOAT);
        $tgl_transaksi = $_POST['tgl_transaksi'];
        $jenis_transaksi = $_POST['jenis_transaksi'];

        if (!empty($deskripsi) && $nominal !== false && !empty($tgl_transaksi) && !empty($jenis_transaksi)) {

            $nominal = $jenis_transaksi === 'Pengeluaran' ? -abs($nominal) : abs($nominal);

            $data = [
                "tanggal" => $tgl_transaksi,
                "kategori" => $jenis_transaksi,
                "jumlah" => $nominal,
                "keterangan" => $deskripsi
            ];

            if ($transaksi->save($data)) {
                $message = '<p class="success">Transaksi berhasil dicatat!</p>';
            } else {
                $message = '<p class="error">Gagal mencatat transaksi.</p>';
            }

        } else {

            $message = '<p class="error">Mohon isi semua data dengan benar.</p>';

        }

    }

}

$stmt_check->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catat Transaksi</title>

<link rel="stylesheet" href="../assets/css/catat_transaksi.css">

</head>
<body>

<div class="container">

<h2>Catat Transaksi</h2>

<div class="message">
<?= $message ?>
</div>

<form method="POST">

<div class="form-group">
<label for="deskripsi">Deskripsi:</label>
<input type="text" id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi transaksi" required>
</div>

<div class="form-group">
<label for="nominal">Nominal (Rp):</label>
<input type="number" id="nominal" name="nominal" step="0.01" placeholder="Masukkan nominal transaksi" required>
</div>

<div class="form-group">
<label for="tgl_transaksi">Tanggal Transaksi:</label>
<input type="date" id="tgl_transaksi" name="tgl_transaksi" required>
</div>

<div class="form-group jenis-transaksi-group">
<label>Jenis Transaksi:</label>

<div class="input-wrapper">

<label>
<input type="radio" name="jenis_transaksi" value="Pemasukan" required>
Pemasukan
</label>

<label>
<input type="radio" name="jenis_transaksi" value="Pengeluaran" required>
Pengeluaran
</label>

</div>

</div>

<button type="submit">Simpan</button>

</form>

</div>

</body>
</html>
```

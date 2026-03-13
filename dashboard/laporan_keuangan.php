<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('../db_config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$message = "";

function getJenisTransaksi($nominal) {
    return $nominal >= 0 ? 'Pemasukan' : 'Pengeluaran';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $deskripsi = $_POST['deskripsi'];
    $nominal = $_POST['nominal'];
    $jenis_transaksi = $_POST['jenis_transaksi'];
    $tgl_transaksi = date('Y-m-d');
    $id_pengguna = $_SESSION['user_id'];

    $query = "INSERT INTO transaksi (deskripsi, nominal, jenis_transaksi, tgl_transaksi, id_pengguna) 
              VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssssi', $deskripsi, $nominal, $jenis_transaksi, $tgl_transaksi, $id_pengguna);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $message = "Gagal menambahkan transaksi: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    $ids = $_POST['ids'] ?? [];

    if (!empty($ids)) {

        $id_pengguna = $_SESSION['user_id'];

        $params = array_merge($ids, array($id_pengguna));
        $types = str_repeat('i', count($params));

        $query = "DELETE FROM transaksi 
                  WHERE id_transaksi IN (" . implode(',', array_fill(0, count($ids), '?')) . ") 
                  AND id_pengguna = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $message = "Transaksi berhasil dihapus.";
        } else {
            $message = "Gagal menghapus transaksi: " . $conn->error;
        }

    } else {
        $message = "Pilih transaksi yang ingin dihapus.";
    }
}

$id_pengguna = $_SESSION['user_id'];

$query = "SELECT * FROM transaksi WHERE id_pengguna=? ORDER BY tgl_transaksi DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pengguna);
$stmt->execute();
$result = $stmt->get_result();

$transaksi = $result->fetch_all(MYSQLI_ASSOC);

$total_pemasukan = 0;
$total_pengeluaran = 0;

foreach ($transaksi as $data) {

    $jenis_transaksi = getJenisTransaksi($data['nominal']);
    $nominal = abs($data['nominal']);

    if ($jenis_transaksi === 'Pemasukan') {
        $total_pemasukan += $nominal;
    } else {
        $total_pengeluaran += $nominal;
    }
}

$sisa_uang = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Keuangan</title>

<link rel="stylesheet" href="../assets/css/laporan_keuangan.css">

</head>

<body>

<div class="container">

<?php if ($message): ?>
<div class="message <?php echo strpos($message, 'berhasil') !== false ? 'success' : 'error'; ?>">
<?php echo $message; ?>
</div>
<?php endif; ?>

<div class="summary">

<h3>Ringkasan Keuangan</h3>

<p><strong>Total Pemasukan:</strong> Rp <?php echo number_format($total_pemasukan,0,',','.'); ?></p>

<p><strong>Total Pengeluaran:</strong> Rp <?php echo number_format($total_pengeluaran,0,',','.'); ?></p>

<p><strong>Sisa Uang:</strong> Rp <?php echo number_format($sisa_uang,0,',','.'); ?></p>

</div>

<div class="grafik">

<h3>Grafik Keuangan</h3>
<canvas id="chartKeuangan"></canvas>

</div>

<h3>Daftar Transaksi</h3>

<form method="post">

<table>

<thead>

<tr>
<th><input type="checkbox" id="select-all"></th>
<th>Deskripsi</th>
<th>Nominal</th>
<th>Jenis</th>
<th>Tanggal</th>
</tr>

</thead>

<tbody>

<?php if (!empty($transaksi)): ?>

<?php foreach ($transaksi as $data): ?>

<tr>

<td>
<input type="checkbox" name="ids[]" value="<?php echo $data['id_transaksi']; ?>">
</td>

<td>
<?php echo htmlspecialchars($data['deskripsi']); ?>
</td>

<td class="currency">
Rp <?php echo number_format($data['nominal'],0,',','.'); ?>
</td>

<td>
<?php echo getJenisTransaksi($data['nominal']); ?>
</td>

<td>
<?php echo date('d F Y', strtotime($data['tgl_transaksi'])); ?>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="5" class="no-data">Belum ada transaksi.</td>
</tr>

<?php endif; ?>

</tbody>

</table>

<div class="actions">

<button type="submit" name="delete" class="delete-button">
Hapus Transaksi Terpilih
</button>

</div>

</form>

</div>

<script>

document.getElementById('select-all').addEventListener('change', function() {

var checkboxes = document.querySelectorAll('input[name="ids[]"]');

checkboxes.forEach(function(checkbox) {
checkbox.checked = document.getElementById('select-all').checked;
});

});

</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('chartKeuangan');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Pemasukan','Pengeluaran'],

datasets: [{
label: 'Jumlah (Rp)',

data: [
<?php echo $total_pemasukan; ?>,
<?php echo $total_pengeluaran; ?>
],

backgroundColor: [
'rgba(75,192,192,0.7)',
'rgba(255,99,132,0.7)'
],

borderWidth: 1
}]

},

options: {

responsive: true,

scales: {
y: {
beginAtZero: true
}
}

}

});

</script>

</body>
</html>
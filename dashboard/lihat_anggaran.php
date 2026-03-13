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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_anggaran'])) {
    if (!empty($_POST['anggaran_ids'])) {
        $anggaran_ids = implode(',', array_map('intval', $_POST['anggaran_ids']));
        $sql_delete = "DELETE FROM anggaran WHERE id_anggaran IN ($anggaran_ids) AND id_pengguna = ?";
        if ($stmt_delete = $conn->prepare($sql_delete)) {
            $stmt_delete->bind_param("i", $id_pengguna);

            if ($stmt_delete->execute()) {
                $message = "<div class='alert success'>Anggaran berhasil dihapus!</div>";
            } else {
                $message = "<div class='alert error'>Gagal menghapus anggaran: " . $stmt_delete->error . "</div>";
            }
            $stmt_delete->close();
        } else {
            $message = "<div class='alert error'>Gagal menyiapkan query untuk menghapus anggaran: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert error'>Pilih anggaran yang ingin dihapus.</div>";
    }
}

$sql = "SELECT a.id_anggaran, a.periode, a.nominal AS jumlah_anggaran, a.jenis_anggaran, a.deskripsi
        FROM anggaran a
        WHERE a.id_pengguna = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $id_pengguna);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result === false) {
        $message = "<div class='alert error'>Gagal mendapatkan data anggaran: " . $stmt->error . "</div>";
    }
    $stmt->close();
} else {
    $message = "<div class='alert error'>Gagal menyiapkan query: " . $conn->error . "</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Anggaran</title>
    <link rel="stylesheet" href="../assets/css/lihat_anggaran.css">
</head>
<body>
    <div class="container">
        <h2>Daftar Anggaran Anda</h2>

        <?= isset($message) ? $message : '' ?>

        <form method="post">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>Periode</th>
                        <th>Jenis Anggaran</th>
                        <th>Jumlah Anggaran</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($result) && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="anggaran_ids[]" value="<?= $row['id_anggaran'] ?>">
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $row['periode'] !== '0000-00-00'
                                            ? date('F Y', strtotime($row['periode']))
                                            : 'Periode Tidak Valid'
                                    ) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['jenis_anggaran']) ?>
                                </td>
                                <td class="currency">
                                    Rp <?= number_format($row['jumlah_anggaran'], 2, ',', '.') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['deskripsi']) ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-data">Belum ada anggaran yang diatur.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="action-buttons">
                <button type="submit" name="hapus_anggaran" class="delete-button">Hapus Anggaran Terpilih</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('input[name="anggaran_ids[]"]');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('select-all').checked;
            });
        });
    </script>
</body>
</html>

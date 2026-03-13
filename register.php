<?php
include 'db_config.php'; 
session_start();

$message = ''; 
$message_type = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Semua kolom wajib diisi!";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Format email tidak valid!";
        $message_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Konfirmasi password tidak cocok!";
        $message_type = "error";
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            $sql_check = "SELECT id_pengguna FROM Pengguna WHERE email = ?";
            $stmt_check = $conn->prepare($sql_check);

            if ($stmt_check) {
                $stmt_check->bind_param("s", $email);
                $stmt_check->execute();
                $stmt_check->store_result();

                if ($stmt_check->num_rows > 0) {
                    $message = "Email sudah terdaftar!";
                    $message_type = "error";
                } else {
                    $sql_insert = "INSERT INTO Pengguna (nama_pengguna, email, password) VALUES (?, ?, ?)";
                    $stmt_insert = $conn->prepare($sql_insert);

                    if ($stmt_insert) {
                        $stmt_insert->bind_param("sss", $username, $email, $hashed_password);
                        if ($stmt_insert->execute()) {
                            $message = "Pendaftaran berhasil! Silakan login.";
                            $message_type = "success";
                        } else {
                            $message = "Terjadi kesalahan saat mendaftarkan pengguna. Silakan coba lagi.";
                            $message_type = "error";
                        }
                        $stmt_insert->close();
                    } else {
                        $message = "Kesalahan saat menyiapkan data pengguna.";
                        $message_type = "error";
                    }
                }
                $stmt_check->close();
            } else {
                $message = "Kesalahan saat memeriksa email. Silakan coba lagi.";
                $message_type = "error";
            }
        } catch (Exception $e) {
            $message = "Terjadi kesalahan: " . $e->getMessage();
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="logo">
            <img class="logo-img" src="assets/img/logo.png" alt="Logo">
        </div>
        <div class="auth-form">
            <h2>Registrasi</h2>

            <?php if ($message): ?>
                <p class="message <?= htmlspecialchars($message_type) ?>"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars(str_ireplace('root', '', $username ?? '')) ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                <button type="submit">Daftar</button>
            </form>

            <p>Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        </div>
    </div>
</body>
</html>

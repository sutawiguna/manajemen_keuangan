<?php
include 'db_config.php';
session_start();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM Pengguna WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_pengguna'];
            $_SESSION['user_name'] = $user['nama_pengguna'];
            header('Location: dashboard/dashboard.php');
            exit;
        } else {
            $message = "Password salah!";
            $message_type = "error";
        }
    } else {
        $message = "Email tidak ditemukan!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="logo">
            <img src="assets/img/logo.png" alt="Logo" class="logo-img">
        </div>
        <div class="auth-form">
            <h2>Login</h2>
            
            <?php if ($message): ?>
                <p class="message <?= $message_type ?>"><?= $message ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p>Belum punya akun? <a href="register.php">Registrasi</a></p>
        </div>
    </div>
</body>
</html>

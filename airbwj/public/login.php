<?php
// Setel timezone
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../src/Auth.php';

// Jika sudah login, langsung lempar ke index.php
if (Auth::check()) {
    header('Location: index.php');
    exit;
}

$error = null;

// Cek jika ada percobaan login (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (Auth::attemptLogin($username, $password)) {
        // Sukses, redirect ke halaman utama
        header('Location: index.php');
        exit;
    } else {
        // Gagal, tampilkan pesan error
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Login - Monitor Depot Air</title>
    <link rel="stylesheet" href="style.css"> </head>
<body class="login-body">

    <div class="login-container">
        <form class="login-form" action="login.php" method="POST">
            <h2>Login Sistem</h2>
            
            <?php if ($error): ?>
                <div class="message msg-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

</body>
</html>
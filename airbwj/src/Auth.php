<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    /**
     * Mencoba login user dan mengatur session.
     */
    public static function attemptLogin(string $username, string $password): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verifikasi user ada DAN password-nya cocok
        if ($user && password_verify($password, $user['password_hash'])) {
            // Password cocok! Simpan info user di session
            session_regenerate_id(true); // Mencegah session fixation
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    }

    /**
     * Mengecek apakah user sudah login.
     */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Memaksa user ke halaman login jika belum login.
     * Panggil ini di setiap halaman yang terproteksi.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            // Simpan URL yang ingin diakses (jika perlu)
            // $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
            
            // Redirect ke login.php
            // Kita asumsikan login.php ada di level yang sama
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Melakukan logout user.
     */
    public static function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
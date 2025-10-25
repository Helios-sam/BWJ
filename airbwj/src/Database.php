<?php

class Database
{
    private static ?PDO $instance = null;

    // Private constructor agar tidak bisa dibuat instance baru dari luar
    private function __construct() {}

    // Private clone agar tidak bisa di-clone
    private function __clone() {}

    /**
     * Mendapatkan satu-satunya instance koneksi PDO.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                // Path ke database, relatif dari root project
                // __DIR__ adalah folder 'src', jadi kita naik satu level
                $dbPath = __DIR__ . '/../database/depot.db';
                
                self::$instance = new PDO('sqlite:' . $dbPath);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // Set mode fetch default ke associative array
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
                
            } catch (PDOException $e) {
                // Tangani error koneksi dengan cara yang lebih baik di aplikasi nyata
                // (misal: logging, halaman error kustom)
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
        
        return self::$instance;
    }
}
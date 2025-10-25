<?php

require_once __DIR__ . '/Database.php';

function isPlatNomorExists(string $platNomor): bool
{
    $pdo = Database::getInstance();
    $sql = "SELECT COUNT(*) FROM antrian WHERE plat_nomor = ? AND status IN ('Antri', 'Lunas')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$platNomor]);
    return $stmt->fetchColumn() > 0;
}

function getAllAntrian(string $filter = 'Semua'): array
{
    $pdo = Database::getInstance();
    $allowedFilters = ['Antri', 'Lunas', 'Selesai'];
    $whereClause = "";
    $params = [];

    if (in_array($filter, $allowedFilters)) {
        $whereClause = "WHERE status = ?";
        $params[] = $filter;
    }

    $sql = "SELECT *, strftime('%H:%M:%S', waktu_masuk) as jam_masuk, metode_pembayaran 
            FROM antrian 
            $whereClause 
            ORDER BY waktu_masuk ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}

function addAntrian(string $platNomor): array
{
    $trimmedPlat = trim($platNomor);
    if (empty($trimmedPlat)) {
        return ['success' => false, 'message' => 'Error: Plat nomor tidak boleh kosong.'];
    }
    if (isPlatNomorExists($trimmedPlat)) {
        return ['success' => false, 'message' => 'Error: Mobil dengan plat nomor ini sudah ada dalam antrian.'];
    }
    
    $pdo = Database::getInstance();
    $sql = "INSERT INTO antrian (plat_nomor, status, waktu_masuk) VALUES (?, 'Antri', ?)";
    $stmt = $pdo->prepare($sql);
    $waktuSekarang = date('Y-m-d H:i:s'); 
    $success = $stmt->execute([$trimmedPlat, $waktuSekarang]);
    
    if ($success) {
        return ['success' => true, 'message' => 'Sukses: Mobil berhasil ditambahkan.'];
    } else {
        return ['success' => false, 'message' => 'Error: Terjadi kesalahan saat menyimpan ke database.'];
    }
}

function markAsPaid(int $id, string $metode): bool
{
    $allowedMetode = ['Cash', 'Transfer'];
    if (!in_array($metode, $allowedMetode)) {
        return false;
    }
    
    $pdo = Database::getInstance();
    $sql = "UPDATE antrian SET status = 'Lunas', metode_pembayaran = ? WHERE id = ? AND status = 'Antri'";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$metode, $id]);
}

/**
 * [FUNGSI DIMODIFIKASI]
 * Sekarang bisa 3 kasus:
 * 1. Lunas -> Selesai
 * 2. Selesai -> Lunas (Batal Selesai)
 * 3. Lunas -> Antri (Batal Lunas)
 */
function updateStatus(int $id, string $newStatus): bool
{
    $pdo = Database::getInstance();

    // Kasus 1: Menandai sebagai 'Selesai'
    if ($newStatus === 'Selesai') {
        $sql = "UPDATE antrian SET status = 'Selesai' WHERE id = ? AND status = 'Lunas'";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Kasus 2: Meng-undo 'Selesai' (mengembalikan ke 'Lunas')
    if ($newStatus === 'Lunas') {
        $sql = "UPDATE antrian SET status = 'Lunas' WHERE id = ? AND status = 'Selesai'";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // [KASUS BARU]
    // Kasus 3: Meng-undo 'Lunas' (mengembalikan ke 'Antri')
    if ($newStatus === 'Antri') {
        // Kita juga membersihkan metode pembayarannya
        $sql = "UPDATE antrian SET status = 'Antri', metode_pembayaran = NULL WHERE id = ? AND status = 'Lunas'";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    // Jika status tidak valid, abaikan
    return false;
}

function clearCompletedEntries(): bool
{
    $pdo = Database::getInstance();
    $sql = "DELETE FROM antrian WHERE status = 'Selesai'";
    $rowCount = $pdo->exec($sql);
    return $rowCount > 0;
} 

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
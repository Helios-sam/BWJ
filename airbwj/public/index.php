<?php
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/Auth.php';

Auth::requireLogin();

$action = $_REQUEST['action'] ?? 'view';
$id = (int)($_REQUEST['id'] ?? 0);
$status = (string)($_REQUEST['status'] ?? '');
$currentFilter = (string)($_GET['filter'] ?? 'Semua');
$metode = (string)($_GET['metode'] ?? null);

// ===================================
// KONTROL
// ===================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aksi untuk menambah (biarkan di atas)
    if ($action === 'add') {
        $platNomor = (string)($_POST['plat-nomor'] ?? '');
        $result = addAntrian($platNomor);
        $_SESSION['message'] = $result['message'];
        header('Location: index.php');
        exit;
    }
    
    // Aksi untuk membersihkan (biarkan di atas)
    if ($action === 'clear') {
        clearCompletedEntries();
        $_SESSION['message'] = 'Riwayat yang sudah selesai berhasil dibersihkan.';
        header('Location: index.php');
        exit;
    }
}

// Aksi dari tombol/link (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // [MODIFIKASI]
    // Tentukan jangkar berdasarkan ID yang diklik
    $anchor = '#row-' . $id; 

    // Logika update status (Selesai, Batal Selesai, Batal Lunas)
    if ($action === 'update' && $id > 0 && !empty($status)) {
        if (updateStatus($id, $status)) {
            $_SESSION['message'] = 'Status berhasil diubah.';
        } else {
            $_SESSION['message'] = 'Error: Gagal mengubah status.';
        }
        // Tambahkan $anchor di akhir URL redirect
        header('Location: index.php?filter=' . urlencode($currentFilter) . $anchor);
        exit;
    }

    // Logika pembayaran (Cash, Transfer)
    if ($action === 'pay' && $id > 0 && !empty($metode)) {
        if (markAsPaid($id, $metode)) {
            $_SESSION['message'] = 'Pembayaran berhasil dicatat.';
        } else {
            $_SESSION['message'] = 'Error: Gagal mencatat pembayaran.';
        }
        // Tambahkan $anchor di akhir URL redirect
        header('Location: index.php?filter=' . urlencode($currentFilter) . $anchor);
        exit;
    }
}

// ===================================
// AMBIL DATA
// ===================================
$antrianList = getAllAntrian($currentFilter);

// ===================================
// TAMPILKAN VIEW
// ===================================
require __DIR__ . '/../templates/main_view.php';
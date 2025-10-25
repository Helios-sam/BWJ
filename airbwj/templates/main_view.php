<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Depot Air</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
    
        <header class="main-header">
            <h1>Sistem Monitor Antrian & Pembayaran</h1>
            <div class="header-actions">
                <span>Halo, <strong><?php echo esc($_SESSION['username']); ?></strong>!</span>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </header>

        <?php
        if (isset($_SESSION['message'])):
            $messageType = (strpos(strtolower($_SESSION['message']), 'error') !== false) ? 'msg-error' : 'msg-success';
        ?>
            <div id="top-message" class="message <?php echo $messageType; ?>">
                <?php
                echo esc($_SESSION['message']);
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <h2>Tambah Antrian Mobil</h2>
        <form class="form-input" action="index.php" method="POST">
            <input type="hidden" name="action" value="add">
            <label for="plat-nomor">Plat Nomor:</label>
            <input type="text" id="plat-nomor" name="plat-nomor" placeholder="Masukkan Plat Nomor (Contoh: B 1234 XYZ)" required>
            <button type="submit">Tambah</button>
        </form>
        
        <div class="antrian-header">
            <h2>Daftar Antrian</h2>
            <nav class="filter-nav">
                <a href="index.php?filter=Semua" class="<?php echo ($currentFilter == 'Semua') ? 'active' : ''; ?>">Semua</a>
                <a href="index.php?filter=Antri" class="<?php echo ($currentFilter == 'Antri') ? 'active' : ''; ?>">Antri</a>
                <a href="index.php?filter=Lunas" class="<?php echo ($currentFilter == 'Lunas') ? 'active' : ''; ?>">Lunas</a>
                <a href="index.php?filter=Selesai" class="<?php echo ($currentFilter == 'Selesai') ? 'active' : ''; ?>">Selesai</a>
            </nav>
            
            <form action="index.php" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus semua riwayat yang sudah selesai?');">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-clear">Bersihkan Riwayat Selesai</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Jam Masuk</th>
                    <th>Plat Nomor</th>
                    <th>Status</th>
                    <th>Metode Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($antrianList)): ?>
                    <td colspan="6" style="text-align: center;">Tidak ada data untuk filter ini.</td>
                <?php else: ?>
                    <?php $i = 1; ?>
                    <?php foreach ($antrianList as $item): ?>
                        
                        <tr id="row-<?php echo $item['id']; ?>" class="<?php echo ($item['status'] == 'Selesai') ? 'status-selesai' : ''; ?>">
                            
                            <td data-label="No."><?php echo $i++; ?></td>
                            <td data-label="Jam Masuk"><?php echo esc($item['jam_masuk']); ?></td>
                            <td data-label="Plat Nomor"><?php echo esc($item['plat_nomor']); ?></td>
                            <td data-label="Status"><?php echo esc($item['status']); ?></td>
                            
                            <td data-label="Metode Pembayaran">
                                <?php if ($item['status'] == 'Antri'): ?>
                                    <a href="index.php?action=pay&metode=Cash&id=<?php echo $item['id']; ?>&filter=<?php echo urlencode($currentFilter); ?>" class="btn btn-bayar">Cash</a>
                                    <a href="index.php?action=pay&metode=Transfer&id=<?php echo $item['id']; ?>&filter=<?php echo urlencode($currentFilter); ?>" class="btn btn-transfer">Transfer</a>
                                <?php else: ?>
                                    <?php echo esc($item['metode_pembayaran'] ?? '-'); ?>
                                <?php endif; ?>
                            </td>
                            
                            <td data-label="Aksi">
                                <?php if ($item['status'] == 'Lunas'): ?>
                                    <a href="index.php?action=update&id=<?php echo $item['id']; ?>&status=Selesai&filter=<?php echo urlencode($currentFilter); ?>" class="btn btn-selesai">Selesai</a>
                                    <a href="index.php?action=update&id=<?php echo $item['id']; ?>&status=Antri&filter=<?php echo urlencode($currentFilter); ?>" class="btn-undo-lunas">Batal Lunas</a>
                                <?php endif; ?>
                                
                                <?php if ($item['status'] == 'Selesai'): ?>
                                    <a href="index.php?action=update&id=<?php echo $item['id']; ?>&status=Lunas&filter=<?php echo urlencode($currentFilter); ?>" class="btn-undo">Batal Selesai</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
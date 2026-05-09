<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Counts for stats
$total_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM siswa"))['count'];
$hadir_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM absensi WHERE tanggal = CURDATE() AND status = 'Hadir'"))['count'];
$terlambat_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM absensi WHERE tanggal = CURDATE() AND status = 'Terlambat'"))['count'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMPM 1 Cileungsi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Dashboard</h1>
                    <p style="color: var(--text-muted);">Selamat datang kembali, <strong><?php echo $_SESSION['admin_nama']; ?></strong></p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <span style="font-weight: 600; font-size: 0.9rem;"><?php echo date('d M Y'); ?></span>
                    <div style="width: 45px; height: 45px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); border: 1px solid #eee;">
                        <i class="fas fa-user-shield" style="color: var(--primary);"></i>
                    </div>
                </div>
            </header>

            <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 40px;">
                <div class="card" style="border-left: 6px solid var(--accent);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.9rem;">Total Siswa</p>
                    <div style="font-size: 2.2rem; font-weight: 800; color: var(--primary); margin-top: 5px;"><?php echo $total_siswa; ?></div>
                </div>
                <div class="card" style="border-left: 6px solid var(--success);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.9rem;">Hadir Hari Ini</p>
                    <div style="font-size: 2.2rem; font-weight: 800; color: var(--success); margin-top: 5px;"><?php echo $hadir_hari_ini; ?></div>
                </div>
                <div class="card" style="border-left: 6px solid var(--warning);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.9rem;">Terlambat Hari Ini</p>
                    <div style="font-size: 2.2rem; font-weight: 800; color: var(--warning); margin-top: 5px;"><?php echo $terlambat_hari_ini; ?></div>
                </div>
            </div>

            <h2 style="font-size: 1.2rem; margin-bottom: 20px;">Akses Cepat</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                <a href="scan.php" class="card" style="text-decoration: none; text-align: left; display: flex; align-items: center; gap: 20px;">
                    <div style="width: 60px; height: 60px; background: rgba(59, 130, 246, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-camera" style="font-size: 1.5rem; color: var(--accent);"></i>
                    </div>
                    <div>
                        <h4 style="color: var(--primary); font-weight: 700;">Mulai Scan Absensi</h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem;">Validasi kehadiran siswa dengan QR Code</p>
                    </div>
                </a>

                <a href="rekap.php" class="card" style="text-decoration: none; text-align: left; display: flex; align-items: center; gap: 20px;">
                    <div style="width: 60px; height: 60px; background: rgba(16, 185, 129, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-file-export" style="font-size: 1.5rem; color: var(--success);"></i>
                    </div>
                    <div>
                        <h4 style="color: var(--primary); font-weight: 700;">Unduh Rekapitulasi</h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem;">Lihat dan cetak laporan kehadiran harian</p>
                    </div>
                </a>
            </div>
        </main>
    </div>
</body>
</html>


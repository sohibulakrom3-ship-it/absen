<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

$query = "SELECT a.*, s.nama, s.nis FROM absensi a 
          JOIN siswa s ON a.id_siswa = s.id_siswa 
          WHERE a.tanggal = '$tanggal' 
          ORDER BY a.jam DESC";
$res = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .filter-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .rekap-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        .rekap-table th {
            padding: 12px 20px;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-align: left;
        }
        .rekap-table tr { background: white; }
        .rekap-table td { padding: 18px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
        .rekap-table td:first-child { border-left: 1px solid #f1f5f9; border-radius: 12px 0 0 12px; }
        .rekap-table td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 12px 12px 0; }
        
        @media print {
            .sidebar, .filter-card, .btn-print-box { display: none !important; }
            .main-layout { margin-left: 0 !important; padding: 0 !important; }
            .rekap-table td, .rekap-table th { padding: 8px !important; font-size: 10pt !important; }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="margin-bottom: 40px;">
                <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Laporan Absensi</h1>
                <p style="color: var(--text-muted);">Melihat riwayat kehadiran harian siswa</p>
            </header>

            <div class="filter-card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="fas fa-calendar-alt" style="color: var(--accent); font-size: 1.2rem;"></i>
                    <span style="font-weight: 700; color: var(--primary);"><?php echo date('d F Y', strtotime($tanggal)); ?></span>
                </div>
                <form action="" method="GET" style="display: flex; gap: 10px;">
                    <input type="date" name="tanggal" value="<?php echo $tanggal; ?>" class="form-input" style="width: 180px; padding: 10px 15px;">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </form>
            </div>

            <div style="overflow-x: auto;">
                <table class="rekap-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Waktu Scan</th>
                            <th>Status</th>
                            <th>Lokasi (Lat, Long)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($res) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><span style="font-weight: 700; color: var(--primary);"><?php echo $row['nis']; ?></span></td>
                                <td style="font-weight: 600;"><?php echo $row['nama']; ?></td>
                                <td><i class="far fa-clock"></i> <?php echo $row['jam']; ?></td>
                                <td>
                                    <span style="padding: 6px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 800; 
                                        <?php echo ($row['status'] == 'Hadir') ? 'background: #d1fae5; color: #065f46;' : 'background: #fee2e2; color: #b91c1c;'; ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                                <td style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $row['latitude'] . ", " . $row['longitude']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 50px; background: white; border-radius: 12px;">
                                    <i class="fas fa-folder-open" style="font-size: 3rem; color: #e2e8f0; display: block; margin-bottom: 15px;"></i>
                                    <p style="color: var(--text-muted);">Tidak ada data absensi pada tanggal ini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="btn-print-box" style="margin-top: 30px; text-align: right;">
                <button onclick="window.print()" class="btn" style="background: white; border: 1px solid #eee;">
                    <i class="fas fa-print"></i> Cetak Laporan PDF
                </button>
            </div>
        </main>
    </div>
</body>
</html>


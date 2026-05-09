<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['siswa'])) {
    header('Location: login.php');
    exit;
}

$id_siswa = $_SESSION['siswa'];

// Get attendance stats
$hadir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM absensi WHERE id_siswa = '$id_siswa' AND status = 'Hadir'"))['count'];
$terlambat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM absensi WHERE id_siswa = '$id_siswa' AND status = 'Terlambat'"))['count'];
$total = $hadir + $terlambat;

// Monthly Attendance Data for Chart (last 6 months)
$months = [];
$data_hadir = [];
for ($i = 5; $i >= 0; $i--) {
    $month_label = date('M', strtotime("-$i months"));
    $month_num = date('m', strtotime("-$i months"));
    $year_num = date('Y', strtotime("-$i months"));
    
    $query_month = "SELECT COUNT(*) as count FROM absensi WHERE id_siswa = '$id_siswa' AND MONTH(tanggal) = '$month_num' AND YEAR(tanggal) = '$year_num'";
    $count = mysqli_fetch_assoc(mysqli_query($conn, $query_month))['count'];
    
    $months[] = $month_label;
    $data_hadir[] = $count;
}

// Recent Attendance
$recent_query = "SELECT * FROM absensi WHERE id_siswa = '$id_siswa' ORDER BY tanggal DESC, jam DESC LIMIT 5";
$recent_res = mysqli_query($conn, $recent_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SMPM 1 Cileungsi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Halo, <?php echo $_SESSION['siswa_nama']; ?>!</h1>
                    <p style="color: var(--text-muted);">NIS: <?php echo $_SESSION['siswa_nis']; ?></p>
                </div>
                <div style="width: 45px; height: 45px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); border: 1px solid #eee;">
                    <i class="fas fa-graduation-cap" style="color: var(--primary);"></i>
                </div>
            </header>

            <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 40px;">
                <div class="card" style="border-left: 6px solid var(--accent);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.85rem;">Kehadiran Total</p>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-top: 5px;"><?php echo $total; ?></div>
                </div>
                <div class="card" style="border-left: 6px solid var(--success);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.85rem;">Tepat Waktu</p>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--success); margin-top: 5px;"><?php echo $hadir; ?></div>
                </div>
                <div class="card" style="border-left: 6px solid var(--warning);">
                    <p style="font-weight: 600; color: var(--text-muted); font-size: 0.85rem;">Terlambat</p>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--warning); margin-top: 5px;"><?php echo $terlambat; ?></div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
                <div class="card">
                    <h3 style="margin-bottom: 25px; font-size: 1.1rem; font-weight: 700;">Statistik Kehadiran Bulanan</h3>
                    <canvas id="attendanceChart"></canvas>
                </div>

                <div class="card">
                    <h3 style="margin-bottom: 20px; font-size: 1.1rem; font-weight: 700;">Riwayat Terakhir</h3>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <?php if (mysqli_num_rows($recent_res) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($recent_res)): ?>
                            <div style="padding: 15px; background: #f8fafc; border-radius: 12px; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <p style="font-weight: 700; font-size: 0.9rem;"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></p>
                                    <p style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $row['jam']; ?></p>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 800; padding: 4px 10px; border-radius: 6px; 
                                    <?php echo ($row['status'] == 'Hadir') ? 'background: #d1fae5; color: #065f46;' : 'background: #fee2e2; color: #b91c1c;'; ?>">
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="text-align: center; color: var(--text-muted); padding: 40px 0;">Belum ada riwayat.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Kehadiran',
                    data: <?php echo json_encode($data_hadir); ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { stepSize: 1 }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>


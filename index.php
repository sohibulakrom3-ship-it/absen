<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Digital - SMPM 1 Cileungsi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero {
            min-height: 100vh;
            background: linear-gradient(rgba(10, 31, 68, 0.9), rgba(10, 31, 68, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .landing-card {
            background: rgba(255, 255, 255, 1);
            width: 100%;
            max-width: 1000px;
            border-radius: 40px;
            padding: 60px;
            box-shadow: 0 40px 100px -20px rgba(0,0,0,0.5);
            text-align: center;
        }
        .school-info {
            margin-bottom: 50px;
        }
        .school-info i {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        .school-info h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -1px;
            line-height: 1.2;
        }
        .choice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .option-card {
            padding: 40px;
            border: 2px solid #f1f5f9;
            border-radius: 30px;
            text-decoration: none;
            transition: var(--transition);
            display: block;
        }
        .option-card:hover {
            border-color: var(--accent);
            background: #f8fafc;
            transform: translateY(-10px);
        }
        .option-card i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--primary);
        }
        .option-card h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 10px;
        }
        .option-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .landing-card { padding: 40px 20px; }
            .choice-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="landing-card">
            <div class="school-info">
                <i class="fas fa-graduation-cap"></i>
                <h1>Absensi Digital Terpadu<br><span style="color: var(--accent);">SMP Muhammadiyah 1 Cileungsi</span></h1>
                <p style="color: var(--text-muted); margin-top: 15px; font-size: 1.1rem; font-weight: 500;">Sistem monitoring kehadiran siswa berbasis QR Code & Geolocation</p>
            </div>

            <div class="choice-grid">
                <a href="siswa/login.php" class="option-card">
                    <i class="fas fa-user-graduate"></i>
                    <h3>PORTAL SISWA</h3>
                    <p>Login sebagai siswa untuk mengecek riwayat kehadiran dan cetak kartu absensi.</p>
                </a>
                
                <a href="admin/login.php" class="option-card">
                    <i class="fas fa-user-shield"></i>
                    <h3>SISTEM ADMIN</h3>
                    <p>Akses khusus administrator untuk scan absensi, kelola data, dan cetak laporan.</p>
                </a>
            </div>

            <footer style="margin-top: 60px; color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">
                &copy; <?php echo date('Y'); ?> SMP Muhammadiyah 1 Cileungsi. Technology for Excellence.
            </footer>
        </div>
    </div>
</body>
</html>


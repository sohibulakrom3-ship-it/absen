<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Absensi - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        #reader { 
            width: 100%; 
            border-radius: 20px; 
            overflow: hidden;
            border: none !important;
        }
        #reader__scan_region {
            background: white !important;
        }
        .result-box {
            margin-top: 30px;
            padding: 24px;
            border-radius: 16px;
            display: none;
            font-weight: 700;
            text-align: center;
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .success { background: #d1fae5; color: #065f46; border: 2px solid #10b981; }
        .error { background: #fee2e2; color: #b91c1c; border: 2px solid #ef4444; }

        /* ===== STUDENT CARD MODAL ===== */
        #card-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.65);
            backdrop-filter: blur(6px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        #card-overlay.show {
            display: flex;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .card-popup {
            background: white;
            border-radius: 20px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
            overflow: hidden;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 340px;
            width: 90%;
            position: relative;
        }
        @keyframes popIn {
            from { transform: scale(0.7); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }

        /* --- Badge Status --- */
        .status-banner {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .status-banner.tepat { background: #10b981; color: white; }
        .status-banner.terlambat { background: #ef4444; color: white; }

        /* --- Card Header (KOP) --- */
        .kop {
            background: #0A1F44;
            color: white;
            padding: 14px 16px;
            text-align: center;
            border-bottom: 3px solid #3b82f6;
        }
        .kop h4 { margin: 0; font-size: 14px; font-family: Arial, sans-serif; }
        .kop p  { margin: 2px 0 0; font-size: 10px; opacity: 0.8; font-family: Arial, sans-serif; }

        /* --- Card Body --- */
        .card-body-inner {
            padding: 20px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }
        .card-photo img {
            width: 90px;
            height: 110px;
            object-fit: cover;
            border: 3px solid #0A1F44;
            border-radius: 10px;
        }
        .card-data { flex: 1; font-family: Arial, sans-serif; }
        .card-data .label {
            font-weight: bold;
            color: #888;
            font-size: 9px;
            text-transform: uppercase;
            display: block;
            margin-top: 8px;
        }
        .card-data .value {
            color: #0A1F44;
            font-weight: 800;
            font-size: 13px;
        }

        /* --- Jam Absensi --- */
        .jam-absen {
            text-align: center;
            padding: 10px 20px 16px;
            font-family: Arial, sans-serif;
        }
        .jam-absen .jam-label { font-size: 10px; color: #aaa; }
        .jam-absen .jam-value { font-size: 1.5rem; font-weight: 900; color: #0A1F44; }

        /* --- Card Footer Strip --- */
        .footer-strip { height: 12px; background: #0A1F44; }

        /* --- Close Button --- */
        .btn-close-card {
            display: block;
            width: calc(100% - 40px);
            margin: 16px auto;
            padding: 12px;
            background: #0A1F44;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-close-card:hover { background: #1a3a6e; }
    </style>
</head>
<body>
    <!-- ===== STUDENT CARD OVERLAY ===== -->
    <div id="card-overlay">
        <div class="card-popup">
            <!-- Status Banner -->
            <div id="status-banner" class="status-banner tepat">
                <i id="status-icon" class="fas fa-check-circle"></i>
                <span id="status-text">TEPAT WAKTU</span>
            </div>

            <!-- KOP Sekolah -->
            <div class="kop">
                <h4>SMP MUHAMMADIYAH 1</h4>
                <p>CILEUNGSI - BOGOR</p>
            </div>

            <!-- Body -->
            <div class="card-body-inner">
                <div class="card-photo">
                    <img id="card-foto" src="" alt="Foto Siswa">
                </div>
                <div class="card-data">
                    <span class="label">NAMA LENGKAP</span>
                    <span class="value" id="card-nama">-</span>

                    <span class="label">NIS</span>
                    <span class="value" id="card-nis">-</span>

                    <span class="label">T.T.L</span>
                    <span class="value" id="card-ttl">-</span>

                    <span class="label">ALAMAT</span>
                    <span class="value" id="card-alamat" style="font-size:11px;">-</span>
                </div>
            </div>

            <!-- Jam Absensi -->
            <div class="jam-absen">
                <div class="jam-label">JAM ABSENSI</div>
                <div class="jam-value" id="card-jam">--:--:--</div>
            </div>

            <div class="footer-strip"></div>

            <!-- Tombol Tutup -->
            <button class="btn-close-card" onclick="closeCard()">
                <i class="fas fa-times-circle"></i> Tutup & Scan Berikutnya
            </button>
        </div>
    </div>

    <!-- ===== MAIN LAYOUT ===== -->
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="margin-bottom: 40px;">
                <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Scanner Absensi</h1>
                <p style="color: var(--text-muted);">Arahkan QR Code siswa ke kamera</p>
            </header>

            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; align-items: start;">
                <div class="card" style="padding: 10px; background: #000;">
                    <div id="reader"></div>
                </div>

                <div class="card">
                    <h3 style="margin-bottom: 20px; font-size: 1.1rem; color: var(--primary);">Informasi Scanner</h3>
                    
                    <div id="loading-loc" style="padding: 15px; background: #f1f5f9; border-radius: 12px; margin-bottom: 20px;">
                        <i class="fas fa-spinner fa-spin" style="color: var(--accent);"></i> Mendapatkan lokasi GPS...
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 35px; height: 35px; background: rgba(59, 130, 246, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--accent);">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p style="font-size: 0.75rem; color: var(--text-muted);">Radius Sekolah</p>
                                <p style="font-size: 0.9rem; font-weight: 700;">Maksimal 2 KM</p>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 35px; height: 35px; background: rgba(245, 158, 11, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--warning);">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <p style="font-size: 0.75rem; color: var(--text-muted);">Batas Tepat Waktu</p>
                                <p style="font-size: 0.9rem; font-weight: 700;">07:00 WIB</p>
                            </div>
                        </div>
                    </div>

                    <div id="result" class="result-box"></div>
                </div>
            </div>
        </main>
    </div>

    <script>
        let latitude  = null;
        let longitude = null;
        let scanning  = false;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    latitude  = position.coords.latitude;
                    longitude = position.coords.longitude;
                    document.getElementById('loading-loc').innerHTML = '<i class="fas fa-check-circle" style="color: var(--success);"></i> Lokasi terdeteksi';
                    document.getElementById('loading-loc').style.background = '#d1fae5';
                    initScanner();
                },
                (error) => {
                    alert("Gagal mengambil lokasi. Harap aktifkan GPS.");
                    document.getElementById('loading-loc').innerHTML = '<i class="fas fa-times-circle" style="color: var(--danger);"></i> GPS tidak aktif';
                    document.getElementById('loading-loc').style.background = '#fee2e2';
                }
            );
        }

        function initScanner() {
            const html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 15, qrbox: { width: 280, height: 280 } };
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
        }

        function onScanSuccess(decodedText) {
            if (scanning) return;
            scanning = true;

            const resultDiv = document.getElementById('result');
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = '<i class="fas fa-sync fa-spin"></i> Memproses...';
            resultDiv.className = "result-box glass";

            const audio = new Audio('https://www.soundjay.com/buttons/beep-07a.mp3');
            audio.play();

            const formData = new FormData();
            formData.append('nis', decodedText);
            formData.append('latitude', latitude);
            formData.append('longitude', longitude);

            fetch('proses_absensi.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                    resultDiv.className = "result-box success";

                    // ---- Tampilkan Kartu Siswa ----
                    showStudentCard(data);

                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                        scanning = false;
                    }, 500);

                } else {
                    resultDiv.innerHTML = '<i class="fas fa-times-circle"></i> ' + data.message;
                    resultDiv.className = "result-box error";
                    setTimeout(() => {
                        resultDiv.style.display = 'none';
                        scanning = false;
                    }, 3000);
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Kesalahan sistem.';
                resultDiv.className = "result-box error";
                setTimeout(() => { scanning = false; }, 2000);
            });
        }

        /* ---- Tampilkan kartu siswa ---- */
        function showStudentCard(data) {
            const siswa   = data.siswa;
            const absensi = data.absensi;
            const isTepat = absensi.status === 'Hadir';

            // Isi data
            document.getElementById('card-nama').textContent  = siswa.nama ? siswa.nama.toUpperCase() : '-';
            document.getElementById('card-nis').textContent   = siswa.nis  || '-';
            document.getElementById('card-ttl').textContent   = (siswa.tempat_lahir && siswa.tanggal_lahir)
                ? siswa.tempat_lahir + ', ' + formatTanggal(siswa.tanggal_lahir) : '-';
            document.getElementById('card-alamat').textContent = siswa.alamat || '-';
            document.getElementById('card-jam').textContent   = absensi.jam || '--:--:--';

            // Foto
            const fotoEl = document.getElementById('card-foto');
            if (siswa.foto) {
                fotoEl.src = '../uploads/siswa/' + siswa.foto;
            } else {
                fotoEl.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(siswa.nama || 'S') + '&size=200&background=0A1F44&color=fff';
            }

            // Banner status
            const banner = document.getElementById('status-banner');
            const icon   = document.getElementById('status-icon');
            const text   = document.getElementById('status-text');

            if (isTepat) {
                banner.className = 'status-banner tepat';
                icon.className   = 'fas fa-check-circle';
                text.textContent = '✅ TEPAT WAKTU';
            } else {
                banner.className = 'status-banner terlambat';
                icon.className   = 'fas fa-exclamation-circle';
                text.textContent = '⚠️ TERLAMBAT';
            }

            // Tampilkan overlay
            const overlay = document.getElementById('card-overlay');
            overlay.classList.add('show');
        }

        function closeCard() {
            document.getElementById('card-overlay').classList.remove('show');
        }

        // Format tanggal dari YYYY-MM-DD ke DD/MM/YYYY
        function formatTanggal(dateStr) {
            if (!dateStr) return '-';
            const parts = dateStr.split('-');
            if (parts.length !== 3) return dateStr;
            return parts[2] + '/' + parts[1] + '/' + parts[0];
        }
    </script>
</body>
</html>

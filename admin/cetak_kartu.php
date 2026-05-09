<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    die("Akses ditolak.");
}

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// If logged in as student, only allow viewing their own card
if (isset($_SESSION['siswa'])) {
    $id = $_SESSION['siswa'];
}

$query = "SELECT * FROM siswa WHERE id_siswa = '$id'";
$res = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($res);

if (!$data) die("Siswa tidak ditemukan.");

$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $data['nis'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu - <?php echo $data['nama']; ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #ddd; }
        .card-container { display: flex; gap: 20px; justify-content: center; padding: 20px; }
        
        /* General Card Props */
        .card {
            width: 320px;
            height: 500px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            position: relative;
            border: 1px solid #ccc;
        }

        /* Front Card */
        .kop {
            background: #0A1F44;
            color: white;
            padding: 15px;
            text-align: center;
            border-bottom: 3px solid #3b82f6;
        }
        .kop h4 { margin: 0; font-size: 14px; }
        .kop p { margin: 2px 0 0; font-size: 10px; opacity: 0.8; }
        
        .photo-area {
            text-align: center;
            margin-top: 20px;
        }
        .photo-area img {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border: 4px solid #0A1F44;
            border-radius: 10px;
        }

        .data-area {
            padding: 20px;
            font-size: 12px;
        }
        .data-row { margin-bottom: 8px; }
        .label { font-weight: bold; color: #666; font-size: 10px; display: block; }
        .value { color: #0A1F44; font-weight: bold; font-size: 13px; }

        .footer-card {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 15px;
            background: #0A1F44;
        }

        /* Back Card */
        .back-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .qr-box {
            padding: 10px;
            background: white;
            border: 2px solid #0A1F44;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .back-text {
            color: #0A1F44;
            letter-spacing: 2px;
            font-weight: bold;
        }

        @media print {
            body { background: white; }
            .no-print { display: none; }
            .card-container { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; padding: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #0A1F44; color: white; border: none; border-radius: 5px; cursor: pointer;">
            CETAK SEKARANG
        </button>
    </div>

    <div class="card-container">
        <!-- FRONT -->
        <div class="card">
            <div class="kop">
                <h4>SMP MUHAMMADIYAH 1</h4>
                <p>CILEUNGSI - BOGOR</p>
            </div>
            
            <div class="photo-area">
                <img src="../uploads/siswa/<?php echo $data['foto']; ?>" alt="Foto Siswa">
            </div>

            <div class="data-area">
                <div class="data-row">
                    <span class="label">NAMA LENGKAP</span>
                    <span class="value"><?php echo strtoupper($data['nama']); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">NIS</span>
                    <span class="value"><?php echo $data['nis']; ?></span>
                </div>
                <div class="data-row">
                    <span class="label">T.T.L</span>
                    <span class="value"><?php echo $data['tempat_lahir'] . ", " . $data['tanggal_lahir']; ?></span>
                </div>
                <div class="data-row">
                    <span class="label">ALAMAT</span>
                    <span class="value"><?php echo $data['alamat']; ?></span>
                </div>
            </div>
            <div class="footer-card"></div>
        </div>

        <!-- BACK -->
        <div class="card back-card">
            <div style="margin-bottom: 40px;">
                <h3 style="color: #0A1F44; margin: 0;">KARTU ABSENSI</h3>
                <p style="font-size: 10px; color: #888;">Digital Attendance Card</p>
            </div>
            
            <div class="qr-box">
                <img src="<?php echo $qr_url; ?>" alt="QR Code">
            </div>
            
            <div class="back-text">
                <p><?php echo $data['nis']; ?></p>
            </div>

            <div style="position: absolute; bottom: 20px; font-size: 8px; color: #aaa; text-align: center; width: 100%;">
                SMP Muhammadiyah 1 Cileungsi<br>
                Jl. Cileungsi Raya No. 1
            </div>
            <div class="footer-card"></div>
        </div>
    </div>
</body>
</html>

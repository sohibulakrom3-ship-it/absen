<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$msg = "";

if (isset($_POST['submit'])) {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $nama_orangtua = mysqli_real_escape_string($conn, $_POST['nama_orangtua']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Handle File Upload
    $foto = "default.png";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../uploads/siswa/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = $nis . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $foto_name);
        $foto = $foto_name;
    }

    // QR Code content will just be the NIS for simplicity
    $qr_data = $nis;

    $query = "INSERT INTO siswa (nis, nama, tempat_lahir, tanggal_lahir, alamat, nama_orangtua, no_hp, foto, username, password, qr_code) 
              VALUES ('$nis', '$nama', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$nama_orangtua', '$no_hp', '$foto', '$username', '$password', '$qr_data')";
    
    if (mysqli_query($conn, $query)) {
        $msg = "<div style='background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px;'>Siswa berhasil ditambahkan!</div>";
    } else {
        $msg = "<div style='background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px;'>Gagal: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="margin-bottom: 40px;">
                <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Pendaftaran Siswa</h1>
                <p style="color: var(--text-muted);">Lengkapi formulir di bawah untuk menambahkan siswa baru</p>
            </header>
            
            <?php echo $msg; ?>

            <div class="card" style="max-width: 900px;">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label><i class="fas fa-fingerprint"></i> Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" class="form-input" placeholder="Contoh: 2024001" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" name="nama" class="form-input" placeholder="Nama Lengkap Siswa" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-input" placeholder="Tempat Lahir">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-users"></i> Nama Orang Tua / Wali</label>
                            <input type="text" name="nama_orangtua" class="form-input" placeholder="Nama Ayah / Ibu">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> No. HP Orang Tua</label>
                            <input type="text" name="no_hp" class="form-input" placeholder="Format: 628xxxxxx" required>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label><i class="fas fa-home"></i> Alamat Lengkap</label>
                            <textarea name="alamat" class="form-input" rows="3" style="resize: none;"></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-id-badge"></i> Username Login</label>
                            <input type="text" name="username" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-key"></i> Password</label>
                            <input type="password" name="password" class="form-input" required>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label><i class="fas fa-camera"></i> Foto Profil</label>
                            <input type="file" name="foto" class="form-input" accept="image/*">
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px; display: flex; gap: 12px; justify-content: flex-end;">
                        <a href="siswa_data.php" class="btn" style="background: #f1f5f9; color: var(--primary);">Batal</a>
                        <button type="submit" name="submit" class="btn btn-accent">
                            <i class="fas fa-save"></i> Simpan Siswa Baru
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>


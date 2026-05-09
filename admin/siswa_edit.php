<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa = '$id'");
$data = mysqli_fetch_assoc($res);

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
    
    // Handle Password Update
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE siswa SET password = '$password' WHERE id_siswa = '$id'");
    }
    
    // Handle File Upload
    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../uploads/siswa/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = $nis . "_" . time() . "." . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $foto_name)) {
            // Delete old photo if not default
            if ($foto != "default.png" && file_exists($target_dir . $foto)) {
                unlink($target_dir . $foto);
            }
            $foto = $foto_name;
        }
    }

    $query = "UPDATE siswa SET 
              nis = '$nis', 
              nama = '$nama', 
              tempat_lahir = '$tempat_lahir', 
              tanggal_lahir = '$tanggal_lahir', 
              alamat = '$alamat', 
              nama_orangtua = '$nama_orangtua', 
              no_hp = '$no_hp', 
              foto = '$foto', 
              username = '$username',
              qr_code = '$nis'
              WHERE id_siswa = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: siswa_data.php?msg=updated");
        exit;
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
    <title>Edit Siswa - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="margin-bottom: 40px;">
                <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Edit Data Siswa</h1>
                <p style="color: var(--text-muted);">Perbarui informasi untuk <strong><?php echo $data['nama']; ?></strong></p>
            </header>
            
            <?php echo $msg; ?>

            <div class="card" style="max-width: 900px;">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label><i class="fas fa-fingerprint"></i> Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" class="form-input" value="<?php echo $data['nis']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" name="nama" class="form-input" value="<?php echo $data['nama']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-input" value="<?php echo $data['tempat_lahir']; ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-input" value="<?php echo $data['tanggal_lahir']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-users"></i> Nama Orang Tua / Wali</label>
                            <input type="text" name="nama_orangtua" class="form-input" value="<?php echo $data['nama_orangtua']; ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> No. HP Orang Tua</label>
                            <input type="text" name="no_hp" class="form-input" value="<?php echo $data['no_hp']; ?>" required>
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label><i class="fas fa-home"></i> Alamat Lengkap</label>
                            <textarea name="alamat" class="form-input" rows="3" style="resize: none;"><?php echo $data['alamat']; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-id-badge"></i> Username Login</label>
                            <input type="text" name="username" class="form-input" value="<?php echo $data['username']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-key"></i> Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-input">
                        </div>
                        <div class="form-group" style="grid-column: span 2;">
                            <label><i class="fas fa-camera"></i> Foto Profil (Pilih baru untuk mengganti)</label>
                            <div style="display: flex; align-items: center; gap: 20px; margin-top: 10px;">
                                <img src="../uploads/siswa/<?php echo $data['foto']; ?>" style="width: 80px; height: 80px; border-radius: 12px; object-fit: cover; border: 2px solid #eee;">
                                <input type="file" name="foto" class="form-input" accept="image/*">
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px; display: flex; gap: 12px; justify-content: flex-end;">
                        <a href="siswa_data.php" class="btn" style="background: #f1f5f9; color: var(--primary);">Batal</a>
                        <button type="submit" name="submit" class="btn btn-primary">
                            <i class="fas fa-sync"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

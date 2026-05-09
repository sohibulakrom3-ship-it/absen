<?php
session_start();
include '../koneksi.php';

if (isset($_SESSION['siswa'])) {
    header('Location: dashboard.php');
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM siswa WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['siswa'] = $row['id_siswa']; // Keep this for existing query logic
            $_SESSION['siswa_nis'] = $row['nis']; // Store the actual NIS
            $_SESSION['siswa_nama'] = $row['nama'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - SMPM 1 Cileungsi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <div style="width: 80px; height: 80px; background: rgba(59, 130, 246, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-user-graduate" style="font-size: 2.5rem; color: var(--accent); margin: 0;"></i>
                </div>
                <h2>Portal Siswa</h2>
                <p style="color: var(--text-muted); margin-top: 10px;">Cek Absensi & Cetak Kartu Digital</p>
            </div>
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 12px; margin-bottom: 25px; text-align: center; font-size: 0.9rem; font-weight: 600;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> Username / NIS</label>
                    <input type="text" name="username" class="form-input" placeholder="Masukkan NIS" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                </div>
                <button type="submit" name="login" class="btn btn-accent" style="width: 100%; padding: 16px; margin-top: 10px; font-size: 1rem;">
                    MASUK KE PORTAL <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="../index.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: var(--transition);">
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html>


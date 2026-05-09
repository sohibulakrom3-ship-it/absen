<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$query = "SELECT * FROM siswa ORDER BY id_siswa DESC";
$siswa_res = mysqli_query($conn, $query);

$msg = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'updated') {
        $msg = "<div style='background: #d1fae5; color: #065f46; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;'><i class='fas fa-check-circle'></i> Data siswa berhasil diperbarui!</div>";
    } elseif ($_GET['msg'] == 'deleted') {
        $msg = "<div style='background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;'><i class='fas fa-trash-alt'></i> Data siswa telah dihapus!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .data-table th {
            padding: 15px 20px;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            text-align: left;
        }
        .data-table tr {
            background: white;
            transition: var(--transition);
        }
        .data-table td {
            padding: 20px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .data-table td:first-child { border-left: 1px solid #f1f5f9; border-radius: 12px 0 0 12px; }
        .data-table td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 12px 12px 0; }
        .data-table tr:hover { transform: scale(1.01); box-shadow: var(--shadow-md); }
        
        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            object-fit: cover;
            background: #eee;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <main class="main-layout">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Data Siswa</h1>
                    <p style="color: var(--text-muted);"><?php echo mysqli_num_rows($siswa_res); ?> Total siswa terdaftar</p>
                </div>
                <a href="siswa_tambah.php" class="btn btn-accent">
                    <i class="fas fa-plus"></i> Tambah Siswa Baru
                </a>
            </header>

            <?php echo $msg; ?>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Profil</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Orang Tua</th>
                            <th>Kontak</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($siswa_res)): ?>
                        <tr>
                            <td>
                                <img src="../uploads/siswa/<?php echo $row['foto']; ?>" class="avatar" alt="">
                            </td>
                            <td><span style="font-weight: 700; color: var(--primary);"><?php echo $row['nis']; ?></span></td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $row['nama']; ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo $row['username']; ?></div>
                            </td>
                            <td><?php echo $row['nama_orangtua']; ?></td>
                            <td>
                                <a href="https://wa.me/<?php echo $row['no_hp']; ?>" target="_blank" style="color: var(--success); text-decoration: none; font-weight: 600;">
                                    <i class="fab fa-whatsapp"></i> <?php echo $row['no_hp']; ?>
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <a href="cetak_kartu.php?id=<?php echo $row['id_siswa']; ?>" class="btn btn-primary" style="padding: 10px; border-radius: 8px;" target="_blank" title="Cetak Kartu">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    <a href="siswa_edit.php?id=<?php echo $row['id_siswa']; ?>" class="btn" style="padding: 10px; border-radius: 8px; background: #f1f5f9; color: var(--primary);" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="siswa_hapus.php?id=<?php echo $row['id_siswa']; ?>" class="btn" style="padding: 10px; border-radius: 8px; background: #fee2e2; color: #b91c1c;" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini? Semua riwayat absensi juga akan terhapus.')" title="Hapus Data">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>


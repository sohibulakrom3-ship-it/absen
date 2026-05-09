<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get photo filename to delete from storage
    $res = mysqli_query($conn, "SELECT foto FROM siswa WHERE id_siswa = '$id'");
    $data = mysqli_fetch_assoc($res);
    $foto = $data['foto'];
    
    // Delete attendance records related to this student
    mysqli_query($conn, "DELETE FROM absensi WHERE id_siswa = '$id'");
    
    // Delete physical photo file if not default
    if ($foto != "default.png" && file_exists("../uploads/siswa/" . $foto)) {
        unlink("../uploads/siswa/" . $foto);
    }
    
    // Delete student record
    $query = "DELETE FROM siswa WHERE id_siswa = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: siswa_data.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: siswa_data.php");
    exit;
}
?>

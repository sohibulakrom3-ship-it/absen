<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "absensi_smp_muhammadiyah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Global settings
date_default_timezone_set('Asia/Jakarta');
$school_lat = -6.399203385969521;
$school_lng = 106.96604637301779;
$max_distance_km = 2; // 2 KM radius
?>

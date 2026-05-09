<?php
session_start();
include '../koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$nis = mysqli_real_escape_string($conn, $_POST['nis']);
$lat_siswa = $_POST['latitude'];
$lng_siswa = $_POST['longitude'];

// 1. Get Student Data
$query_siswa = "SELECT * FROM siswa WHERE nis = '$nis'";
$res_siswa = mysqli_query($conn, $query_siswa);

if (mysqli_num_rows($res_siswa) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Siswa tidak ditemukan!']);
    exit;
}

$siswa = mysqli_fetch_assoc($res_siswa);
$id_siswa = $siswa['id_siswa'];

// 2. Validate Location (Haversine Formula)
function haversine($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371; // km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earth_radius * $c;
}

$distance = haversine($lat_siswa, $lng_siswa, $school_lat, $school_lng);

if ($distance > $max_distance_km) {
    echo json_encode(['status' => 'error', 'message' => "Anda diluar jangkauan (Jarak: ".round($distance, 2)." KM)."]);
    exit;
}

// 3. Check if already absent today
$today = date('Y-m-d');
$check = mysqli_query($conn, "SELECT * FROM absensi WHERE id_siswa = '$id_siswa' AND tanggal = '$today'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Siswa sudah absen hari ini!']);
    exit;
}

// 4. Determine Status (Time > 07:00 is Late)
$now_time = date('H:i:s');
$status = (strtotime($now_time) > strtotime('07:00:00')) ? 'Terlambat' : 'Hadir';

// 5. Save to Database
$insert = "INSERT INTO absensi (id_siswa, tanggal, jam, status, latitude, longitude) 
           VALUES ('$id_siswa', '$today', '$now_time', '$status', '$lat_siswa', '$lng_siswa')";

if (mysqli_query($conn, $insert)) {
    // 6. Send WhatsApp Notification (Simulated/API Call)
    $nama_siswa = $siswa['nama'];
    $phone = $siswa['no_hp'];
    $pesan = "Ananda $nama_siswa telah melakukan absensi pada pukul $now_time dengan status $status di SMP Muhammadiyah 1 Cileungsi.";
    
    // In actual implementation, you would call Fonnte/UltraMsg API here
    // Example (Fonnte):
    /*
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.fonnte.com/send',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => array('target' => $phone, 'message' => $pesan),
      CURLOPT_HTTPHEADER => array('Authorization: YOUR_TOKEN_HERE'),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    */

    echo json_encode([
        'status'      => 'success', 
        'message'     => "Absensi berhasil! $nama_siswa ($status)",
        'wa_preview'  => $pesan,
        'siswa' => [
            'nama'          => $siswa['nama'],
            'nis'           => $siswa['nis'],
            'foto'          => $siswa['foto'],
            'tempat_lahir'  => $siswa['tempat_lahir'],
            'tanggal_lahir' => $siswa['tanggal_lahir'],
            'alamat'        => $siswa['alamat'],
        ],
        'absensi' => [
            'status' => $status,
            'jam'    => $now_time,
            'tanggal'=> $today,
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data ke database.']);
}
?>

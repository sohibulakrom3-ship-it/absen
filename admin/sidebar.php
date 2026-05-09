<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-school"></i>
        <span>SMPM 1 ADMIN</span>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="scan.php" class="nav-link <?php echo ($current_page == 'scan.php') ? 'active' : ''; ?>">
                <i class="fas fa-qrcode"></i>
                <span>Scan Absensi</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="siswa_data.php" class="nav-link <?php echo ($current_page == 'siswa_data.php' || $current_page == 'siswa_tambah.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Data Siswa</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="rekap.php" class="nav-link <?php echo ($current_page == 'rekap.php') ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice"></i>
                <span>Rekap Absensi</span>
            </a>
        </li>
        <li class="nav-item" style="margin-top: 100px;">
            <a href="../logout.php" class="nav-link" style="color: #fda4af;" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </li>
    </ul>
</div>

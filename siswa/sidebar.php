<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-user-graduate"></i>
        <span>PORTAL SISWA</span>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Beranda</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="../admin/cetak_kartu.php" target="_blank" class="nav-link">
                <i class="fas fa-id-card"></i>
                <span>Cetak Kartu</span>
            </a>
        </li>
        <li class="nav-item" style="margin-top: 150px;">
            <a href="../logout.php" class="nav-link" style="color: #fda4af;" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </li>
    </ul>
</div>

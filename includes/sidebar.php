<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$foto = $_SESSION['foto_admin'] ?? 'default.png';
$nama = $_SESSION['nama_admin'] ?? 'Admin';
?>

<aside class="sidebar">
    <div class="sidebar-top">
        <div class="profile">
            <div class="avatar" style="background-image: url('../img/<?= $foto ?>'); background-size: cover;"></div>
            <div class="profile-info">
                <h4><?= $nama ?></h4>
                <div class="online">Online</div>
            </div>
        </div>

        <div class="menu">
            <a class="<?= ($currentAdminPage == 'dashboard') ? 'active' : ''; ?>" href="admin.php">Dashboard</a>
            <a class="<?= ($currentAdminPage == 'user') ? 'active' : ''; ?>" href="datauser.php">Data User</a>
            <a class="<?= ($currentAdminPage == 'booking') ? 'active' : ''; ?>" href="databooking.php">Data Booking</a>
            <a class="<?= ($currentAdminPage == 'paket') ? 'active' : ''; ?>" href="paket.php">Data Paket Perjalanan</a>
            <a class="<?= ($currentAdminPage == 'travel') ? 'active' : ''; ?>" href="travel.php">Data Travel</a>
            <a class="<?= ($currentAdminPage == 'mitra') ? 'active' : ''; ?>" href="pendaftaran_mitra.php">Pendaftaran Mitra</a>
        </div>
    </div>

    <div class="sidebar-bottom d-flex gap-2">
        <a href="settings.php" class="btn btn-settings flex-fill">⚙ Settings</a>
        <a href="logout.php" class="btn btn-logout flex-fill">⎋ Log Out</a>
    </div>
</aside>

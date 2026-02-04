<?php 
    $adminTitle = "Dashboard";
    $currentAdminPage = "dashboard";
    include '../includes/admin_header.php';

    // Fetch Stats
    $totalBooking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_order"))['total'];
    $totalPaket = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_paket"))['total'];
    $totalTravel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_travel"))['total'];
    $pendingBooking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_order WHERE status_order = '0'"))['total'];
?>
    <!-- CONTENT -->
    <div class="content">
        <h2><i>Selamat Datang di Dashboard Admin</i></h2>
        <p>
            Pantau pemesanan, kelola paket perjalanan, dan data travel
            dalam satu sistem terintegrasi.
        </p>

        <!-- SUMMARY CARDS -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-top:30px;">
            
            <div style="background:#f0f2f5;padding:25px;border-radius:14px;">
                <h3>📦 Total Booking</h3>
                <p style="font-size:26px;font-weight:bold;margin-top:8px;"><?php echo $totalBooking; ?></p>
            </div>

            <div style="background:#f0f2f5;padding:25px;border-radius:14px;">
                <h3>🗺️ Paket Wisata</h3>
                <p style="font-size:26px;font-weight:bold;margin-top:8px;"><?php echo $totalPaket; ?></p>
            </div>

            <div style="background:#f0f2f5;padding:25px;border-radius:14px;">
                <h3>🚐 Travel Aktif</h3>
                <p style="font-size:26px;font-weight:bold;margin-top:8px;"><?php echo $totalTravel; ?></p>
            </div>

            <div style="background:#f0f2f5;padding:25px;border-radius:14px;">
                <h3>⏳ Booking Pending</h3>
                <p style="font-size:26px;font-weight:bold;margin-top:8px;"><?php echo $pendingBooking; ?></p>
            </div>

        </div>
    </div>
</main>
</div>
</body>
</html>

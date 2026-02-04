<?php 
    $pageTitle = "About Us";
    $currentPage = "about";
    ob_start();
?>
<style>
    /* ===== HERO ===== */
    .hero {
        background: #0d6efd;
        color: #fff;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 60px 20px;
    }

    .hero-content {
        max-width: 900px;
    }

    .hero h1 {
        font-size: 42px;
        margin-bottom: 25px;
    }

    .hero p {
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    /* ===== SECTION PUTIH ===== */
    .section {
        padding: 80px 20px;
    }

    .card {
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        padding: 45px 55px;
        border-radius: 18px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, .12);
    }

    .card h2 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .card p {
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .card ul {
        padding-left: 20px;
    }

    .card ul li {
        margin-bottom: 10px;
        line-height: 1.6;
    }
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';
?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Tentang Kami</h1>

            <p>
                Travel Abret adalah layanan perjalanan yang berkomitmen memberikan pengalaman
                travel yang aman, nyaman, dan terpercaya bagi setiap pelanggan.
            </p>

            <p>
                Kami menyediakan layanan pemesanan yang mudah, harga yang transparan,
                serta armada yang terawat dengan baik untuk menunjang kenyamanan perjalanan Anda.
            </p>

            <p>
                Dengan dukungan tim profesional, Travel Abret siap menjadi pilihan terbaik
                untuk perjalanan bisnis maupun liburan Anda.
            </p>
        </div>
    </section>

    <!-- VISI MISI -->
    <section class="section">
        <div class="card">
            <h2>Visi</h2>
            <p>
                Menjadi layanan travel pilihan utama yang terpercaya dan berkualitas.
            </p>

            <h2>Misi</h2>
            <ul>
                <li>Memberikan pelayanan yang aman dan nyaman</li>
                <li>Menyediakan harga yang jelas dan transparan</li>
                <li>Mengutamakan kepuasan pelanggan</li>
            </ul>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>

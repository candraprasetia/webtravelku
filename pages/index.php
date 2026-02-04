<?php 
    include '../includes/koneksi.php';
    $pageTitle = "Home";
    $currentPage = "home";
    ob_start();
?>
<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)),
                    url('../gambar/image.png');

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        color: white;
        text-align: center;
        padding: 150px 20px;
        position: relative;

            }

    .hero h1 {
        font-size: 48px;
        margin-bottom: 20px;
    }

    .hero p {
        font-size: 18px;
        margin-bottom: 30px;
    }

    .btn-primary {
        background: white;
        color: #333;
        padding: 15px 40px;
        border: none;
        border-radius: 25px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary:hover {
        background: #f0f0f0;
    }

    /* Package Section */
    .packages {
        padding: 40px 50px 80px;

    }

    .packages h2,
    .packages>p {
        text-align: center;
    }

    .packages h2 {
        font-size: 36px;
        margin-bottom: 10px;
        padding: 0 20px;
    }

    .packages>p {
        color: #666;
        margin-bottom: 50px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 20px;
    }

    .package-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    @media(max-width:992px) {
        .package-grid {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(max-width:768px) {
        .package-grid {
            grid-template-columns: 1fr
        }
    }

    .package-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .08);
        transition: .2s ease;
    }

    .package-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, .12);
    }

    /* IMAGE */
    .package-card img {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    /* CONTENT */
    .package-content {
        padding: 15px;
    }

    /* TITLE */
    .package-content h3 {
        font-size: 18px;
        margin-bottom: 10px;
        color: #333;
    }

    /* LIST */
    .package-content ul {
        list-style: none;
        padding: 0;
        font-size: 14px;
        color: #555;
    }

    .package-content ul li {
        margin-bottom: 4px;
    }

    /* BUTTON */
    .btn-details {
        margin-bottom: 10px;
        background: #0d6efd;
        color: #fff;
        border: none;
        padding: 8px 25px;
        border-radius: 15px;
        font-size: 13px;
        float: right;
    }

    .btn-details:hover {
        background: #0056b3;
    }

    .btn-view-all {
        background: #007bff;
        text-align: center;
        color: white;
        padding: 12px 40px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-size: 16px;
        margin: 30px auto 0;
        display: block;
    }

    .btn-view-all:hover {
        background: #0056b3;
    }

    /* Why Choose Us Section */
    .why-choose {
        background: #f8f9fa;
        padding: 80px 50px;
        text-align: center;
    }

    .why-choose h2 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .why-choose>p {
        color: #666;
        margin-bottom: 50px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .feature-card {
        background: white;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .feature-card p {
        color: #666;
        font-size: 14px;
    }

    /* Testimonials Section */
    .testimonials {
        padding: 80px 50px;
        text-align: center;
    }

    .testimonials h2 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .testimonials>p {
        color: #666;
        margin-bottom: 50px;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .testimonial-card {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
    }

    .testimonial-avatar {
        width: 60px;
        height: 60px;
        background: #ddd;
        border-radius: 50%;
        margin: 0 auto 20px;
    }

    .testimonial-text {
        color: #666;
        font-style: italic;
        margin-bottom: 15px;
    }

    .stars {
        color: #ffc107;
    }
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'mitra_sukses'): ?>
            <div style="position: absolute; top: 20px; width: 100%; padding: 0 20px;">
                <div style="background: #e6fffa; color: #234e52; padding: 15px; border-radius: 10px; border: 1px solid #b2f5ea; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <strong>Pendaftaran Berhasil!</strong> Tim kami akan segera meninjau dokumen perusahaan Anda.
                </div>
            </div>
        <?php endif; ?>
        <h1>Temukan Petualangan Berikutnya</h1>
        <p>Jelajahi destinasi rahasia di dunia dengan paket perjalanan pilihan dari kami.<br>Nikmati pengalaman tak
            terlupakan di ujung sini sekarang.</p>
        <a href="#packages" class="btn-primary">Pesan Sekarang ›</a>
    </section>

    <!-- Packages Section -->
    <section class="packages" id="packages">
        <h2>Paket Perjalanan Unggulan</h2>
        <p>Destinasi pilihan yang menawarkan perpaduan sempurna antara petualangan, relaksasi, dan pengalaman budaya.
        </p>

        <div class="package-grid">
            <?php
            $query = "SELECT * FROM tb_paket WHERE status_paket = '1' LIMIT 6";
            $result = mysqli_query($conn, $query);
            while($row = mysqli_fetch_assoc($result)):
            ?>
            <div class="package-card">
                <img 
    src="../img/<?php echo $row['gambar_paket']; ?>"
    alt="<?php echo $row['tujuan_paket']; ?>"
    onerror="this.onerror=null; this.src='../gambar/img1.png';"
/>

                <div class="package-content">
                    <h3><?php echo $row['tujuan_paket']; ?></h3>
                    <ul>
                        <li>📍 <?php echo $row['tujuan_paket']; ?></li>
                        <li>📅 Berangkat: <?php echo date('d M Y', strtotime($row['tgl_berangkat'])); ?></li>
                        <li>👥 Kuota: <?php echo $row['sisa_kuota']; ?> / <?php echo $row['kuota']; ?></li>
                    </ul>
                    <a href="viewdetail.php?id=<?php echo $row['id_paket']; ?>">
                        <button class="btn-details">View Details</button>
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <a href="travelpackage.php">
            <button class="btn-view-all">View All Details</button>
        </a>

    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose">
        <h2>Mengapa Memilih TravelKu</h2>
        <p>Kami berkomitmen untuk memberikan pengalaman perjalanan terbaik dari awal hingga akhir.</p>

        <div class="features-grid">
            <div class="feature-card">
                <p>Travel Abret menawarkan perjalanan yang aman, nyaman, dan terpercaya.</p>
            </div>
            <div class="feature-card">
                <p>Didukung pramuwisata terampil dan tim yang berpengalaman.</p>
            </div>
            <div class="feature-card">
                <p>Harga jelas tanpa biaya tambahan, proses pernikaian mudah.</p>
            </div>
            <div class="feature-card">
                <p>Pelayanan cepat, perjalanan nyaman, dan tanggal memfasilitasi.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <h2>Apa Kata Para Pelanggan Kami</h2>
        <p>Baca pengalaman para pelanggan yang telah merasakan perjalanan tak terlupakan bersama kami.</p>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-avatar"></div>
                <p class="testimonial-text">"Perjalanan nyaman dan pelayanannya ramah."</p>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-avatar"></div>
                <p class="testimonial-text">"Perjalanan nyaman dan pelayanannya ramah."</p>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-avatar"></div>
                <p class="testimonial-text">"Perjalanan nyaman dan pelayanannya ramah."</p>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-avatar"></div>
                <p class="testimonial-text">"Perjalanan nyaman dan pelayanannya ramah."</p>
                <div class="stars">★★★★★</div>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>

<?php 
    include '../includes/koneksi.php';
    
    $id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
    $query = "SELECT p.*, t.nama_travel FROM tb_paket p JOIN tb_travel t ON p.id_travel = t.id_travel WHERE p.id_paket = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if(!$data){
        header("Location: travelpackage.php");
        exit;
    }

    $pageTitle = $data['tujuan_paket'];
    $currentPage = "packages";
    ob_start();
?>
<style>
/* HERO */
.hero img{
  width:100%;
  height:420px;
  object-fit:cover;
}

/* MAIN */
.detail-wrapper{
  background:#fff;
  padding:40px 60px;
}

/* TITLE */
.detail-title{
  font-size:32px;
  font-weight:700;
}

/* META INFO */
.detail-meta{
  color:#666;
  font-size:14px;
  margin-top:8px;
}

/* SECTION TITLE */
.section-title{
  font-weight:700;
  margin-bottom:8px;
}

/* PRICE CARD */
.price-card{
    margin-top: 100px;
  background:#fff;
  border-radius:20px;
  padding:30px;
  box-shadow:0 8px 24px rgba(0,0,0,.12);
  text-align:center;
}

.price{
  font-size:36px;
  font-weight:700;
  color:#0d6efd;
}

.price small{
  font-size:16px;
  color:#999;
}

.btn-book{
  background:#0d6efd;
  color:#fff;
  border:none;
  width:100%;
  padding:14px;
  border-radius:30px;
  font-size:16px;
  margin-top:15px;
}

.btn-book:hover{
  background:#0056b3;
}

/* IMPORTANT INFO */
.important-info{
  background:#d7fff2;
  padding:30px 60px;
}
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';
?>

<!-- HERO IMAGE -->
<section class="hero">
  <img src="../img/<?php echo $data['gambar_paket']; ?>" onerror="this.src='https://source.unsplash.com/1600x800/?<?php echo $data['tujuan_paket']; ?>'">
</section>

<!-- DETAIL CONTENT -->
<section class="detail-wrapper">
  <div class="row">

    <!-- LEFT CONTENT -->
    <div class="col-lg-8">
      <h1 class="detail-title"><?php echo $data['tujuan_paket']; ?></h1>
      <div class="detail-meta">
        📅 <?php echo date('d M Y', strtotime($data['tgl_berangkat'])); ?> &nbsp;&nbsp; 👥 <?php echo $data['sisa_kuota']; ?> Kursi Tersedia
      </div>

      <!-- DESKRIPS -->
      <div class="mt-4">
        <div class="section-title">Deskripsi</div>
        <p><?php echo nl2br($data['deskripsi_paket']); ?></p>
      </div>

      <!-- FASILITAS & TUJUAN -->
      <div class="mt-4 row">

        <!-- FASILITAS + TRAVEL -->
        <div class="col-md-6">
          <div class="section-title">Fasilitas</div>
          <p><?php echo $data['fasilitas_paket']; ?></p>

          <div class="mt-4">
            <div class="section-title">Travel</div>
            <?php echo $data['nama_travel']; ?>
          </div>
        </div>

        <!-- TUJUAN -->
        <div class="col-md-6">
          <div class="section-title">Tujuan Perjalanan</div>
          <?php echo $data['tujuan_paket']; ?>
        </div>

      </div>
    </div>

    <!-- RIGHT PRICE -->
    <div class="col-lg-4">
      <div class="price-card">
        <div class="price">
          Rp. <?php echo isset($data['harga_paket']) ? number_format($data['harga_paket'], 0, ',', '.') : '0'; ?>,-<br>
          <small>/ Kursi</small>
        </div>
        <!-- Note: We need the package data in formboking as well -->
        <a href="formboking.php?id=<?php echo $data['id_paket']; ?>">
        <button class="btn-book">PESAN SEKARANG</button>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- INFORMASI PENTING -->
<section class="important-info">
  <h5>Informasi Penting</h5>
  <ul>
    <li>Harga dapat berubah sewaktu-waktu</li>
    <li>Maksimal kuota: <?php echo $data['kuota']; ?> orang</li>
    <li>Pembayaran wajib dilakukan maksimal H-1</li>
  </ul>
</section>

<?php include '../includes/footer.php'; ?>

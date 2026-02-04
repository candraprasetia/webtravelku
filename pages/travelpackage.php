<?php 
    include '../includes/koneksi.php';
    $pageTitle = "Travel Packages";
    $currentPage = "packages";
    ob_start();
?>
<style>
/* ===== BLUE HEADER ===== */
.page-header{
  background:#0d6efd;
  color:#fff;
  padding:70px 50px;
}
.page-header h1{font-size:40px;margin-bottom:10px}

/* ===== SEARCH ===== */
.search-wrapper{
  background:#fff;
  padding:25px 50px;
}
.search-box input{
  width:100%;
  padding:14px 20px;
  border-radius:30px;
  border:1px solid #ddd;
  font-size:16px;
}

/* ===== CARD GRID ===== */
.packages{
  padding:40px 50px 80px;
}

.package-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:30px;
}
@media(max-width:992px){
  .package-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
  .package-grid{grid-template-columns:1fr}
}

/* ===== CARD ===== */
.package-card{
  background:#fff;
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 6px 16px rgba(0,0,0,.08);
}

.package-card:hover {
 transform: translateY(-4px);
 box-shadow:0 10px 24px rgba(0,0,0,.12);
}

.package-card img{
  width:100%;
  height:190px;
  object-fit:cover;
}
.package-content{
  padding:15px;
}
.package-content h3{
  font-size:18px;
  margin-bottom:10px;
}
.package-content ul{
  list-style:none;
  padding:0;
  font-size:14px;
  color:#555;
}
.package-content li{
  margin-bottom:4px;
}
.btn-details{
 margin-bottom: 10px;
 background:#0d6efd;
 color:#fff;
 border:none;
 padding:8px 25px;
 border-radius:15px;
 font-size:13px;
 float:right;
}
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';

    // Search Logic
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $where = "WHERE status_paket = '1'";
    if($search != ''){
        $where .= " AND (tujuan_paket LIKE '%$search%' OR deskripsi_paket LIKE '%$search%')";
    }
?>

<!-- ===== HEADER BIRU ===== -->
<section class="page-header">
  <h1>Travel Packages</h1>
  <p>Explore our curated selection of travel experiences around the world</p>
</section>

<!-- ===== SEARCH DI LUAR HEADER ===== -->
<div class="search-wrapper">
  <div class="search-box">
    <form action="" method="GET">
        <input type="text" name="search" placeholder="Cari Tujuan" value="<?php echo htmlspecialchars($search); ?>">
    </form>
  </div>
</div>

<!-- ===== CARD LIST ===== -->
<section class="packages">
  <div class="package-grid">
    <?php
    $query = "SELECT * FROM tb_paket $where ORDER BY id_paket DESC";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0):
        while($row = mysqli_fetch_assoc($result)):
    ?>
    <div class="package-card">
      <img src="../img/<?php echo $row['gambar_paket']; ?>" onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 250\'><rect fill=\'%2370b3d4\' width=\'400\' height=\'250\'/><text x=\'50%\' y=\'50%\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'white\' font-size=\'20\'>Travel Image</text></svg>'" alt="<?php echo $row['tujuan_paket']; ?>">
      <div class="package-content">
        <h3><?php echo $row['tujuan_paket']; ?></h3>
        <ul>
          <li>📍 <?php echo $row['tujuan_paket']; ?></li>
          <li>📅 <?php echo date('d M Y', strtotime($row['tgl_berangkat'])); ?></li>
          <li>👥 Sisa: <?php echo $row['sisa_kuota']; ?> Kursi</li>
          <li class="mt-2"><strong style="color:#0d6efd; font-size:16px;">Rp <?php echo number_format($row['harga_paket'], 0, ',', '.'); ?></strong></li>
        </ul>
        <a href="viewdetail.php?id=<?php echo $row['id_paket']; ?>">
          <button class="btn-details">View Details</button>
        </a>
      </div>
    </div>
    <?php 
        endwhile;
    else:
        echo "<p class='text-center w-100'>Tidak ada paket travel ditemukan.</p>";
    endif;
    ?>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

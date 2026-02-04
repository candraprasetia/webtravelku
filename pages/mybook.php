<?php 
    include '../includes/koneksi.php';
    $pageTitle = "My Bookings";
    $currentPage = "mybook";
    ob_start();
?>
<style>
/* HERO */
.hero{
  background:#0d6efd;
  color:#fff;
  padding:80px 50px;
}
.hero h1{font-size:40px;margin-bottom:10px}

/* SEARCH */
.search-wrapper{
  background:#fff;
  padding:25px 50px;
  border-bottom:1px solid #eee;
}
.search-box{
  max-width:600px;
}
.search-box input{
  width:100%;
  padding:14px 20px;
  border-radius:30px;
  border:1px solid #ddd;
  font-size:16px;
}

/* LIST */
.booking-list{
  padding:40px 50px 80px;
}

.booking-item{
  background:#fff;
  border-radius:20px;
  padding:25px;
  margin-bottom:20px;
  box-shadow:0 4px 12px rgba(0,0,0,.05);
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-left:5px solid #0d6efd;
}

.item-left h3{
  margin:0 0 5px;
  font-size:20px;
}
.item-left p{
  margin:0;
  color:#666;
  font-size:14px;
}

.status{
  padding:8px 20px;
  border-radius:25px;
  font-size:14px;
  font-weight:600;
}
.status.pending{ background:#fff3cd; color:#856404; }
.status.approved{ background:#d1e7dd; color:#0f5132; }
.status.rejected{ background:#f8d7da; color:#842029; }

/* NO DATA */
.no-data{
  text-align:center;
  padding:50px;
  color:#999;
}
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';

    // Search logic by ID
    $search_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
    $query = "SELECT o.*, p.tujuan_paket, p.gambar_paket 
              FROM tb_order o 
              JOIN tb_paket p ON o.id_paket = p.id_paket";
    
    if($search_id != ''){
        $query .= " WHERE o.id_order = '$search_id'";
    } else {
        $query .= " ORDER BY o.id_order DESC LIMIT 5"; // Show recent 5 if no search
    }

    $result = mysqli_query($conn, $query);
?>

<section class="hero">
  <h1>My Bookings</h1>
  <p>Track your travel adventure status here</p>
</section>

<div class="search-wrapper">
  <div class="search-box">
    <form action="" method="GET">
        <input type="text" name="id" placeholder="Cari berdasarkan ID Pemesanan (contoh: 1)" value="<?php echo htmlspecialchars($search_id); ?>">
    </form>
  </div>
</div>

<section class="booking-list">
  <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
      <div class="alert alert-success mb-4" style="border-radius:15px;">
          Pemesanan berhasil! ID Pemesanan Anda adalah <b>#<?php echo $_GET['id']; ?></b>. Harap simpan ID ini untuk pengecekan status.
      </div>
  <?php endif; ?>

  <div class="list-wrapper">
    <?php
    if(mysqli_num_rows($result) > 0):
        while($row = mysqli_fetch_assoc($result)):
    ?>
    <div class="booking-item">
      <div class="item-left">
        <p>ID Pemesanan: #<?php echo $row['id_order']; ?></p>
        <h3><?php echo $row['tujuan_paket']; ?></h3>
        <p>📅 Tanggal Pesan: <?php echo date('d M Y', strtotime($row['tgl_order'])); ?></p>
        <p>👥 <?php echo $row['qty_order']; ?> Penumpang</p>
        <p class="mt-2 text-primary fw-bold">Total: Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></p>
      </div>

      <div class="item-right">
        <?php 
        if($row['status_order'] == '1') echo '<span class="status approved">Disetujui</span>';
        elseif($row['status_order'] == '0') echo '<span class="status pending">Menunggu</span>';
        else echo '<span class="status rejected">Ditolak</span>';
        ?>
      </div>
    </div>
    <?php 
        endwhile;
    else:
    ?>
    <div class="no-data">
        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-5521508-4610092.png" style="width:200px; opacity:0.5; margin-bottom:20px;">
        <p>Tidak ada riwayat pemesanan ditemukan.</p>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

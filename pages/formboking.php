<?php 
    include '../includes/koneksi.php';
    
    $id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
    $query = "SELECT * FROM tb_paket WHERE id_paket = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if(!$data){
        header("Location: travelpackage.php");
        exit;
    }

    $pageTitle = "Form Pemesanan - " . $data['tujuan_paket'];
    $currentPage = "packages";
    ob_start();
?>
<style>
/* CONTAINER */
.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 40px;
}

h1{
    font-size:42px;
    margin-bottom:30px;
}

/* TOP FORM */
.top-form{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:30px;
}

.card{
    background:#fff;
    border-radius:25px;
    padding:25px;
    border:1px solid #ddd;
}

.row{
    display:flex;
    gap:20px;
}

.field{
    flex:1;
}

.field label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.field input{
    width:100%;
    padding:10px 15px;
    border-radius:12px;
    border:1px solid #ccc;
    font-size:16px;
}

textarea{
    width:100%;
    height:100%;
    border-radius:20px;
    border:1px solid #ccc;
    padding:20px;
    font-size:16px;
    resize:none;
}

/* PAYMENT */
.section-title{
    margin:30px 0 10px;
    font-weight:bold;
}

.payment-card{
    background:#fff;
    border-radius:25px;
    padding:30px;
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:30px;
    box-shadow:0 4px 10px rgba(0,0,0,.08);
}

.qr{
    background:#eaf2ff;
    padding:15px;
    border-radius:15px;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* UPLOAD */
/* UPLOAD SECTION */
.upload-title{
    text-align:center;
    margin:50px 0 20px;
    font-size:28px;
    font-weight:bold;
}

.upload-wrapper{
    max-width:1000px;
    margin:0 auto;
}

.upload-box{
    background:#fff;
    border:2px solid #3b82f6;
    border-radius:30px;
    padding:60px 30px;
    text-align:center;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:15px;
}

.upload-box h2{
    margin:0;
    font-size:32px;
    color:#3b82f6;
}

.upload-box p{
    margin:0;
    font-size:16px;
}

.upload-box small{
    color:#555;
}

.upload-box input{
    display:none;
}

/* SUBMIT BUTTON */
.submit-btn{
    margin:40px auto 0;
    width:100%;
    max-width:1000px;
    background:#0d6efd;
    color:#fff;
    border:none;
    border-radius:40px;
    padding:20px;
    font-size:22px;
    cursor:pointer;
    display:block;
}


.submit-btn:hover{
    background:#084298;
}

.qr{
    background:#eaf2ff;
    padding:20px;
    border-radius:20px;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:12px;
}

.download-qr{
    width:36px;
    height:36px;
    border-radius:50%;
    background:#fff;
    color:#000;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    text-decoration:none;
    box-shadow:0 2px 6px rgba(0,0,0,.15);
    transition:.2s;
}

.download-qr:hover{
    background:#0d6efd;
    color:#fff;
}


/* NOTE */
.important-info{
  background:#d7fff2;
  padding:30px 60px;
}
</style>
<?php 
    $extraStyles = ob_get_clean();
    include '../includes/header.php';
?>

<div class="container">

<h1>Form Pemesanan - <?php echo $data['tujuan_paket']; ?></h1>

<form action="proses_booking.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_paket" value="<?php echo $data['id_paket']; ?>">
    <input type="hidden" name="qty_order" id="qty_hidden" value="1">
    <input type="hidden" name="total_harga" id="total_hidden">

    <div class="top-form">
        <div class="card">
            <div class="row mb-3">
                <div class="field">
                    <label>Jumlah Penumpang</label>
                    <input type="number" id="qty" value="1" min="1" max="<?php echo $data['sisa_kuota']; ?>">
                </div>
                <div class="field">
                    <label>Total Harga</label>
                    <input type="text" id="total" readonly>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Nomor WhatsApp</label>
                    <input type="number" name="no_hp" required placeholder="08xxxxxxxxxx">
                </div>
                <div class="field">
                    <label>Lokasi Penjemputan</label>
                    <select name="id_lokasi" required style="width:100%; padding:10px 15px; border-radius:12px; border:1px solid #ccc; font-size:16px;">
                        <option value="">Pilih Lokasi</option>
                        <?php 
                        $lokasi_query = mysqli_query($conn, "SELECT * FROM tb_lokasi");
                        while($lok = mysqli_fetch_assoc($lokasi_query)):
                        ?>
                        <option value="<?php echo $lok['id_lokasi']; ?>"><?php echo $lok['nama_lokasi']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <textarea name="request_order" placeholder="Request Pelanggan (opsional)....."></textarea>
        </div>
    </div>

    <p class="section-title">Instruksi Pembayaran:</p>
    <p>Silakan lakukan pembayaran sesuai dengan total pemesanan Anda melalui salah satu metode berikut.</p>

    <div class="payment-card">
        <div>
            <h3>Pembayaran via QR Code</h3>
            <p>Pindai QR Code di samping menggunakan aplikasi e-wallet atau mobile banking Anda.</p>
            <p>Pastikan nominal pembayaran sesuai dengan total harga yang tertera.</p>

            <b>Informasi Pembayaran</b>
        </div>

        <div class="qr">
        <img id="qrImage"
             src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=TravelKu"
             alt="QR Code">

        <!-- Update Download Link to use the same QR source -->
        <a href="https://api.qrserver.com/v1/create-qr-code/?size=600x600&data=TravelKu"
           target="_blank"
           class="download-qr"
           title="Unduh QR Code">
            ⬇
        </a>
        <small class="text-muted">Unduh QRIS</small>
        </div>
    </div>


    <h2 class="upload-title">Unggah Bukti Pembayaran</h2>

    <div class="upload-wrapper">
            <label class="upload-box" id="upload-label">
                <input type="file" name="bukti_pembayaran" id="file-input" required accept="image/*">
                <div id="preview-container" style="display:none; margin-bottom: 15px;">
                    <img id="image-preview" src="#" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 10px;">
                </div>
                <div id="upload-placeholder">
                    <h2>⬆️</h2>
                    <p><b>Klik untuk mengunggah</b> atau seret & lepas file</p>
                    <small>Format: PNG, JPG (Maks. 10 MB)</small>
                </div>
            </label>
            <button type="submit" class="submit-btn">Kirim</button>
    </div>
</form>
</div>

<!-- INFORMASI PENTING -->
<section class="important-info">
  <h5><b>Catatan Penting:</b></h5>
  <ul>
    <li>Pastikan jumlah pembayaran sesuai total pemesanan Anda</li>
    <li>Request berbayar ditagih saat hari H keberangkatan</li>
    <li>Pemesanan dikonfirmasi maksimal 24 jam</li>
    <li>Simpan bukti pembayaran</li>
  </ul>
</section>

<?php include '../includes/footer.php'; ?>

<script>
const harga = <?php echo isset($data['harga_paket']) ? $data['harga_paket'] : '0'; ?>;
const qty = document.getElementById("qty");
const qtyHidden = document.getElementById("qty_hidden");
const total = document.getElementById("total");
const totalHidden = document.getElementById("total_hidden");

function hitung(){
    const subtotal = qty.value * harga;
    total.value = "Rp. " + subtotal.toLocaleString("id-ID");
    qtyHidden.value = qty.value;
    totalHidden.value = subtotal;
}
qty.addEventListener("input", hitung);
hitung();

// Image Preview Logic
const fileInput = document.getElementById('file-input');
const previewContainer = document.getElementById('preview-container');
const imagePreview = document.getElementById('image-preview');
const uploadPlaceholder = document.getElementById('upload-placeholder');

fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            previewContainer.style.display = 'block';
            uploadPlaceholder.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});
</script>

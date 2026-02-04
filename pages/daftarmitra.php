<?php
session_start();
include '../includes/koneksi.php';

$pageTitle = "Gabung Mitra";
$currentPage = "mitra";

// cek apakah sudah daftar
$mitraTerdaftar = false;
$dataMitra = null;

if(isset($_SESSION['email_mitra'])){
    $email = $_SESSION['email_mitra'];
    $q = mysqli_query($conn, "SELECT * FROM tb_daftar_mitra WHERE email='$email'");
    if(mysqli_num_rows($q) > 0){
        $mitraTerdaftar = true;
        $dataMitra = mysqli_fetch_assoc($q);
    }
}

ob_start();
?>
<style>
.mitra-page{min-height:calc(100vh - 120px);padding:90px 14%}
.row-form{display:grid;grid-template-columns:1fr 1fr;gap:60px;margin-bottom:55px}
label{font-size:16px;margin-bottom:10px;display:block}
input,textarea{width:100%;border:none;border-bottom:2px solid #ccc;padding:12px 4px;font-size:18px}
textarea{height:130px}
.btn-submit{margin-top:80px;padding:20px 60px;font-size:17px;font-weight:600;background:#0d6efd;color:#fff;border:none;border-radius:16px}
@media(max-width:900px){.row-form{grid-template-columns:1fr}}
</style>
<?php
$extraStyles = ob_get_clean();
include '../includes/header.php';
?>

<section class="mitra-page">
<div style="display:grid;grid-template-columns:1fr 360px;gap:70px">

<!-- ===== FORM ===== -->
<form action="../admin/proses_mitra.php" method="POST" enctype="multipart/form-data">

<h1>Gabung Mitra Travel</h1>
<p style="color:#555;margin-bottom:60px">
Pendaftaran hanya untuk perusahaan travel resmi.
</p>

<h3>Informasi Perusahaan</h3>
<div class="row-form">
    <div>
        <label>Nama Perusahaan</label>
        <input type="text" name="nama_perusahaan" required>
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
</div>

<div class="row-form">
    <div>
        <label>No WhatsApp</label>
        <input type="number" name="no_wa" required>
    </div>
    <div>
        <label>Website / Sosial Media</label>
        <input type="url" name="link">
    </div>
</div>

<label>Alamat Lengkap Perusahaan</label>
<textarea name="alamat" required></textarea>

<h3 style="margin-top:60px">Penanggung Jawab</h3>
<div class="row-form">
    <div>
        <label>Nama Penanggung Jawab</label>
        <input type="text" name="nama_pj" required>
    </div>
    <div>
        <label>Jabatan</label>
        <input type="text" name="jabatan" required>
    </div>
</div>

<h3 style="margin-top:60px">Dokumen</h3>
<div class="row-form">
    <div>
        <label>Foto Izin Usaha</label>
        <input type="file" name="foto_izin_usaha" required>
    </div>
    <div>
        <label>Foto Kantor</label>
        <input type="file" name="foto_kantor_usaha" required>
    </div>
</div>

<div class="row-form">
    <div>
        <label>Foto Armada</label>
        <input type="file" name="foto_armada_usaha" required>
    </div>
</div>

<button class="btn-submit">KIRIM PENDAFTARAN</button>
</form>

<!-- ===== PANEL KANAN ===== -->
<?php if($mitraTerdaftar): ?>
<div style="border:2px solid #eee;border-radius:20px;padding:36px;height:fit-content">
    <h3>Pendaftaran Saya</h3>
    <p><b><?= htmlspecialchars($dataMitra['nama_perusahaan']); ?></b></p>
    <p style="color:#777"><?= htmlspecialchars($dataMitra['email']); ?></p>

    <a href="detail_mitra.php" style="
        display:block;text-align:center;padding:14px;
        background:#0d6efd;color:#fff;border-radius:14px;text-decoration:none">
        Lihat Status Pendaftaran Saya
    </a>
</div>
<?php endif; ?>

</div>
</section>

<?php include '../includes/footer.php'; ?>

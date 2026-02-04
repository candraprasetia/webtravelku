<?php
session_start();
include '../includes/koneksi.php';

/* ==== CEK SESSION ==== */
if(!isset($_SESSION['email_mitra'])){
    header("Location: gabung_mitra.php");
    exit;
}

$email = $_SESSION['email_mitra'];
$q = mysqli_query($conn,"SELECT * FROM tb_daftar_mitra WHERE email='$email'");
$data = mysqli_fetch_assoc($q);

$pageTitle = "Pendaftaran Saya";
include '../includes/header.php';
?>

<section style="padding:100px 14%">
    <h1>Pendaftaran Mitra Saya</h1>

    <!-- STATUS -->
    <div style="
        margin:20px 0 30px;
        padding:16px 22px;
        border-radius:12px;
        width:fit-content;
        font-weight:600;
        <?php
        if($data['status']==0) echo "background:#fff3cd;color:#856404;";
        elseif($data['status']==1) echo "background:#d1e7dd;color:#0f5132;";
        else echo "background:#f8d7da;color:#842029;";
        ?>
    ">
        Status :
        <?php
        if($data['status']==0) echo "Menunggu Verifikasi Admin";
        elseif($data['status']==1) echo "Disetujui Admin";
        else echo "Ditolak Admin";
        ?>
    </div>

    <table style="margin-top:20px;width:700px" cellpadding="8">
        <tr>
            <td width="220">Nama Perusahaan</td>
            <td><b><?= $data['nama_perusahaan']; ?></b></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?= $data['email']; ?></td>
        </tr>
        <tr>
            <td>No WhatsApp</td>
            <td><?= $data['no_wa']; ?></td>
        </tr>
        <tr>
            <td>Website</td>
            <td><?= !empty($data['link']) ? $data['link'] : '-'; ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?= nl2br($data['alamat']); ?></td>
        </tr>
        <tr>
            <td>Penanggung Jawab</td>
            <td><?= $data['nama_pj']; ?></td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td><?= $data['jabatan']; ?></td>
        </tr>
        <tr>
            <td>Dokumen</td>
            <td>
                <a target="_blank" href="../img/mitra/<?= $data['foto_izin_usaha']; ?>">Izin Usaha</a> |
                <a target="_blank" href="../img/mitra/<?= $data['foto_kantor_usaha']; ?>">Kantor</a> |
                <a target="_blank" href="../img/mitra/<?= $data['foto_armada_usaha']; ?>">Armada</a>
            </td>
        </tr>
    </table>

    <a href="daftarmitra.php" style="
        display:inline-block;
        margin-top:40px;
        padding:14px 30px;
        background:#0d6efd;
        color:#fff;
        border-radius:12px;
        text-decoration:none">
        Kembali
    </a>
</section>

<?php include '../includes/footer.php'; ?>

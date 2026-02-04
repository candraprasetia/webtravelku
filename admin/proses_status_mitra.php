<?php
include '../includes/koneksi.php';

$id   = $_GET['id'];
$aksi = $_GET['aksi'];

if($aksi == 'acc'){
    $status = 1;
}elseif($aksi == 'tolak'){
    $status = 2;
}else{
    header("Location: pendaftaran_mitra.php");
    exit;
}

mysqli_query($conn, "UPDATE tb_daftar_mitra SET status='$status' WHERE id_daftar='$id'");

header("Location: pendaftaran_mitra.php");
exit;

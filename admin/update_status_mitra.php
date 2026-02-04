<?php
include '../includes/koneksi.php';

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE tb_daftar_mitra SET status='$status' WHERE id_daftar='$id'");
header("Location: pendaftaran_mitra.php");
exit;
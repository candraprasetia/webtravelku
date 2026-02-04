<?php
session_start();
include '../includes/koneksi.php';

$nama_perusahaan = $_POST['nama_perusahaan'];
$email           = $_POST['email'];
$no_wa            = $_POST['no_wa'];
$link             = $_POST['link'];
$alamat           = $_POST['alamat'];
$nama_pj          = $_POST['nama_pj'];
$jabatan          = $_POST['jabatan'];

/* CEK DUPLIKAT EMAIL */
$cek = mysqli_query($conn, "SELECT email FROM tb_daftar_mitra WHERE email='$email'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Email sudah terdaftar');history.back();</script>";
    exit;
}

/* UPLOAD FILE */
$folder = "../img/mitra/";
if(!is_dir($folder)){
    mkdir($folder, 0777, true);
}

$izin   = time().'_izin_'.$_FILES['foto_izin_usaha']['name'];
$kantor = time().'_kantor_'.$_FILES['foto_kantor_usaha']['name'];
$armada = time().'_armada_'.$_FILES['foto_armada_usaha']['name'];

move_uploaded_file($_FILES['foto_izin_usaha']['tmp_name'], $folder.$izin);
move_uploaded_file($_FILES['foto_kantor_usaha']['tmp_name'], $folder.$kantor);
move_uploaded_file($_FILES['foto_armada_usaha']['tmp_name'], $folder.$armada);

/* SIMPAN */
mysqli_query($conn, "
INSERT INTO tb_daftar_mitra 
(nama_perusahaan,email,no_wa,link,alamat,nama_pj,jabatan,foto_izin_usaha,foto_kantor_usaha,foto_armada_usaha,status)
VALUES
('$nama_perusahaan','$email','$no_wa','$link','$alamat','$nama_pj','$jabatan','$izin','$kantor','$armada',0)
");

/* SIMPAN SESSION */
$_SESSION['email_mitra'] = $email;

/* REDIRECT KE DETAIL */
header("Location: ../detail_mitra.php");
exit;

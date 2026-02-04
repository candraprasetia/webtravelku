<?php 
// mengaktifkan session php
session_start();

// menghubungkan dengan koneksi
include '../includes/koneksi.php';

// menangkap data yang dikirim dari form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($conn,"select * from tb_admin where username='$username' and password='$password'");

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if($cek > 0){
    $row = mysqli_fetch_assoc($data);
	$_SESSION['username'] = $username;
    $_SESSION['nama_admin'] = $row['nama_admin'];
    $_SESSION['foto_admin'] = $row['foto_admin'];
	$_SESSION['status'] = "login";
	header("location:admin.php");
}else{
	header("location:login.php?pesan=gagal");
}
?>

<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_wa = mysqli_real_escape_string($conn, $_POST['no_wa']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $nama_pj = mysqli_real_escape_string($conn, $_POST['nama_pj']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);

    // Handle File Uploads
    $files = ['foto_izin_usaha', 'foto_kantor_usaha', 'foto_armada_usaha'];
    $uploaded_paths = [];

    foreach ($files as $file_key) {
        $nama_file = $_FILES[$file_key]['name'];
        $tmp_file = $_FILES[$file_key]['tmp_name'];
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = $file_key . "_" . time() . "_" . rand(100, 999) . "." . $ekstensi;
        $path = "../img/mitra/" . $nama_baru;

        if (move_uploaded_file($tmp_file, $path)) {
            $uploaded_paths[$file_key] = $nama_baru;
        } else {
            $uploaded_paths[$file_key] = "";
        }
    }

    $foto_izin = $uploaded_paths['foto_izin_usaha'];
    $foto_kantor = $uploaded_paths['foto_kantor_usaha'];
    $foto_armada = $uploaded_paths['foto_armada_usaha'];

    $query = "INSERT INTO tb_daftar_mitra (nama_perusahaan, email, no_wa, link, alamat, nama_pj, jabatan, foto_izin_usaha, foto_kantor_usaha, foto_armada_usaha) 
              VALUES ('$nama_perusahaan', '$email', '$no_wa', '$link', '$alamat', '$nama_pj', '$jabatan', '$foto_izin', '$foto_kantor', '$foto_armada')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=mitra_sukses");
        exit;
    } else {
        echo "Gagal mendaftar: " . mysqli_error($conn);
    }
}
?>

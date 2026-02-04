<?php 
session_start();
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_admin = mysqli_real_escape_string($conn, $_POST['id_admin']);
    $nama_admin = mysqli_real_escape_string($conn, $_POST['nama_admin']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if password is changed
    if (!empty($password)) {
        $query = "UPDATE tb_admin SET nama_admin = '$nama_admin', username = '$username', password = '$password' WHERE id_admin = '$id_admin'";
    } else {
        $query = "UPDATE tb_admin SET nama_admin = '$nama_admin', username = '$username' WHERE id_admin = '$id_admin'";
    }

    if (mysqli_query($conn, $query)) {
        // Handle Avatar Upload if exists
        if ($_FILES['foto_admin']['name'] != "") {
            $nama_file = $_FILES['foto_admin']['name'];
            $tmp_file = $_FILES['foto_admin']['tmp_name'];
            $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
            $nama_baru = "admin_" . time() . "." . $ekstensi;
            $path = "../img/" . $nama_baru;

            if (move_uploaded_file($tmp_file, $path)) {
                mysqli_query($conn, "UPDATE tb_admin SET foto_admin = '$nama_baru' WHERE id_admin = '$id_admin'");
                $_SESSION['foto_admin'] = $nama_baru;
            }
        }

        // Update Session
        $_SESSION['username'] = $username;
        $_SESSION['nama_admin'] = $nama_admin;

        header("location:settings.php?pesan=sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

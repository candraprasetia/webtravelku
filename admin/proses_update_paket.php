<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_paket']) && isset($_POST['status_paket'])) {
    $id_paket = mysqli_real_escape_string($conn, $_POST['id_paket']);
    $status_paket = mysqli_real_escape_string($conn, $_POST['status_paket']);

    $query = "UPDATE tb_paket SET status_paket = '$status_paket' WHERE id_paket = '$id_paket'";

    if (mysqli_query($conn, $query)) {
        header("Location: paket.php?pesan=update_sukses");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_travel']) && isset($_POST['status_travel'])) {
    $id_travel = mysqli_real_escape_string($conn, $_POST['id_travel']);
    $status_travel = mysqli_real_escape_string($conn, $_POST['status_travel']);

    $query = "UPDATE tb_travel SET status_travel = '$status_travel' WHERE id_travel = '$id_travel'";

    if (mysqli_query($conn, $query)) {
        header("Location: travel.php?pesan=update_sukses");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

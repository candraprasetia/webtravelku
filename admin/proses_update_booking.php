<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_order']) && isset($_POST['status_order'])) {
    $id_order = mysqli_real_escape_string($conn, $_POST['id_order']);
    $status_order = mysqli_real_escape_string($conn, $_POST['status_order']);

    $query = "UPDATE tb_order SET status_order = '$status_order' WHERE id_order = '$id_order'";

    if (mysqli_query($conn, $query)) {
        // Also update payment status if approved
        if($status_order == '1'){
            mysqli_query($conn, "UPDATE tb_pembayaran SET status_pembayaran = '1' WHERE id_order = '$id_order'");
        }
        header("Location: databooking.php?pesan=update_sukses");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

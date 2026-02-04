<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_paket = mysqli_real_escape_string($conn, $_POST['id_paket']);
    $qty_order = mysqli_real_escape_string($conn, $_POST['qty_order']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $id_lokasi = mysqli_real_escape_string($conn, $_POST['id_lokasi']);
    $request_order = mysqli_real_escape_string($conn, $_POST['request_order']);
    $total_harga = mysqli_real_escape_string($conn, $_POST['total_harga']);
    $tgl_order = date('Y-m-d H:i:s');
    $status_order = '0'; // Pending

    // Generate Manual ID for Order (ORD + timestamp + random)
    $id_order = "ORD" . date('His') . rand(10, 99);

    // 1. Insert into tb_order
    $query_order = "INSERT INTO tb_order (id_order, id_paket, id_lokasi, no_hp, tgl_order, qty_order, request_order, total_harga, status_order) 
                    VALUES ('$id_order', '$id_paket', '$id_lokasi', '$no_hp', '$tgl_order', '$qty_order', '$request_order', '$total_harga', '$status_order')";
    
    if (mysqli_query($conn, $query_order)) {

        // 2. Handle File Upload
        $nama_file = $_FILES['bukti_pembayaran']['name'];
        $tmp_file = $_FILES['bukti_pembayaran']['tmp_name'];
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = "bukti_" . $id_order . "_" . time() . "." . $ekstensi;
        $path = "../img/bukti/" . $nama_baru;

        if (move_uploaded_file($tmp_file, $path)) {
            // Generate Manual ID for Pembayaran
            $id_pembayaran = "BAY" . date('His') . rand(10, 99);

            // 3. Insert into tb_pembayaran
            $tgl_bayar = date('Y-m-d H:i:s');
            $status_pembayaran = '0'; // Pending verification
            $query_bayar = "INSERT INTO tb_pembayaran (id_pembayaran, id_order, tgl_bayar, bukti_pembayaran, status_pembayaran) 
                            VALUES ('$id_pembayaran', '$id_order', '$tgl_bayar', '$nama_baru', '$status_pembayaran')";
            
            if (mysqli_query($conn, $query_bayar)) {
                // Update sisa_kuota in tb_paket
                mysqli_query($conn, "UPDATE tb_paket SET sisa_kuota = sisa_kuota - $qty_order WHERE id_paket = '$id_paket'");
                
                header("Location: mybook.php?pesan=sukses&id=" . $id_order);
                exit;
            } else {
                echo "Gagal insert pembayaran: " . mysqli_error($conn);
            }
        } else {
            echo "Gagal upload file.";
        }
    } else {
        echo "Gagal insert order: " . mysqli_error($conn);
    }
}
?>

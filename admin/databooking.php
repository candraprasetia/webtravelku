<?php 
    $adminTitle = "Data Booking";
    $currentAdminPage = "booking";
    include '../includes/admin_header.php';
?>
<div class="content">
    <h2>Data Booking</h2>
    <p>Daftar pemesanan pelanggan</p>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'update_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;">
            <strong>Berhasil!</strong> Status pemesanan telah diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tujuan</th>
            <th>WhatsApp</th>
            <th>Penjemputan</th>
            <th>Bukti</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th width="150">Status</th>
        </tr>
        <?php
        $query = "SELECT o.*, p.tujuan_paket, l.nama_lokasi, b.bukti_pembayaran 
                  FROM tb_order o 
                  JOIN tb_paket p ON o.id_paket = p.id_paket
                  JOIN tb_lokasi l ON o.id_lokasi = l.id_lokasi
                  LEFT JOIN tb_pembayaran b ON o.id_order = b.id_order
                  ORDER BY o.id_order DESC";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td>#<?php echo $row['id_order']; ?></td>
            <td><?php echo $row['tujuan_paket']; ?></td>
            <td><a href="https://wa.me/<?php echo $row['no_hp']; ?>" target="_blank" class="text-success text-decoration-none">0<?php echo $row['no_hp']; ?> ↗</a></td>
            <td><?php echo $row['nama_lokasi']; ?></td>
            <td>
                <?php if($row['bukti_pembayaran']): ?>
                    <a href="../img/bukti/<?php echo $row['bukti_pembayaran']; ?>" target="_blank" class="badge bg-info text-decoration-none">Lihat</a>
                <?php else: ?>
                    <span class="text-muted small">Belum ada</span>
                <?php endif; ?>
            </td>
            <td><?php echo date('d/m/y', strtotime($row['tgl_order'])); ?></td>
            <td><?php echo $row['qty_order']; ?> Orang</td>
            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
            <td>
                <form action="proses_update_booking.php" method="POST" class="d-flex gap-1">
                    <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                    <select name="status_order" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size: 12px; border-radius: 8px;">
                        <option value="0" <?php echo ($row['status_order'] == '0') ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="1" <?php echo ($row['status_order'] == '1') ? 'selected' : ''; ?>>Disetujui</option>
                        <option value="2" <?php echo ($row['status_order'] == '2') ? 'selected' : ''; ?>>Ditolak</option>
                    </select>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</main>
</div>
</body>
</html>

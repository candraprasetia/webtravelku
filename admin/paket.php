<?php 
    $adminTitle = "Data Paket";
    $currentAdminPage = "paket";
    include '../includes/admin_header.php';
?>
<div class="content">
    <h2>Data Paket Perjalanan</h2>
    <p>Kelola paket wisata</p>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'update_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;">
            <strong>Berhasil!</strong> Status paket telah diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Paket</th>
            <th>Travel</th>
            <th>Tanggal</th>
            <th>Harga</th>
            <th width="150">Status</th>
        </tr>
        <?php
        $query = "SELECT p.*, t.nama_travel 
                  FROM tb_paket p 
                  JOIN tb_travel t ON p.id_travel = t.id_travel 
                  ORDER BY p.id_paket DESC";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?php echo $row['id_paket']; ?></td>
            <td><?php echo $row['tujuan_paket']; ?></td>
            <td><?php echo $row['nama_travel']; ?></td>
            <td><?php echo date('d M Y', strtotime($row['tgl_berangkat'])); ?></td>
            <td>Rp <?php echo isset($row['harga_paket']) ? number_format($row['harga_paket'], 0, ',', '.') : '0'; ?></td>
            <td>
                <form action="proses_update_paket.php" method="POST">
                    <input type="hidden" name="id_paket" value="<?php echo $row['id_paket']; ?>">
                    <select name="status_paket" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size: 12px; border-radius: 8px;">
                        <option value="1" <?php echo ($row['status_paket'] == '1') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo ($row['status_paket'] == '0') ? 'selected' : ''; ?>>Non-aktif</option>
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

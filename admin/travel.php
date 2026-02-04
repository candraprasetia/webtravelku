<?php
$adminTitle = "Data Travel";
$currentAdminPage = "travel";
include '../includes/admin_header.php';
?>
<div class="content">
    <h2>Data Travel</h2>
    <p>Daftar mitra travel</p>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'update_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px;">
            <strong>Berhasil!</strong> Status mitra travel telah diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Travel</th>
            <th>Lokasi</th>
            <th width="150">Status</th>
        </tr>
        <?php
        $query = "SELECT t.*, l.nama_lokasi 
                  FROM tb_travel t 
                  JOIN tb_lokasi l ON t.id_lokasi = l.id_lokasi 
                  ORDER BY t.id_travel DESC";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?php echo $row['id_travel']; ?></td>
                <td><?php echo $row['nama_travel']; ?></td>
                <td><?php echo $row['nama_lokasi']; ?></td>
                <td>
                    <form action="proses_update_travel.php" method="POST">
                        <input type="hidden" name="id_travel" value="<?php echo $row['id_travel']; ?>">
                        <select name="status_travel" class="form-select form-select-sm" onchange="this.form.submit()"
                            style="font-size: 12px; border-radius: 8px;">
                            <option value="1" <?php echo ($row['status_travel'] == '1') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="0" <?php echo ($row['status_travel'] == '0') ? 'selected' : ''; ?>>Non-aktif
                            </option>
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
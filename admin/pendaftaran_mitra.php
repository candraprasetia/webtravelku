<?php
$adminTitle = "Pendaftaran Mitra";
$currentAdminPage = "mitra";
include '../includes/admin_header.php';
?>

<div class="content">
    <h2>Data Pendaftaran Mitra</h2>
    <p>Daftar mitra yang mendaftar</p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Perusahaan</th>
            <th>Email</th>
            <th>WhatsApp</th>
            <th>Website</th>
            <th>Alamat</th>
            <th>PJ</th>
            <th>Jabatan</th>
            <th>Dokumen</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM tb_daftar_mitra ORDER BY id_daftar DESC");
        while ($row = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_perusahaan']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['no_wa']); ?></td>

                <td>
                    <?php if (!empty($row['link'])): ?>
                        <a href="<?= htmlspecialchars($row['link']); ?>" target="_blank">Kunjungi</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td><?= nl2br(htmlspecialchars($row['alamat'])); ?></td>
                <td><?= htmlspecialchars($row['nama_pj']); ?></td>
                <td><?= htmlspecialchars($row['jabatan']); ?></td>

                <td>
                    <a href="../img/mitra/<?= $row['foto_izin_usaha']; ?>" target="_blank">Usaha</a> |
                    <a href="../img/mitra/<?= $row['foto_kantor_usaha']; ?>" target="_blank">Kantor</a> |
                    <a href="../img/mitra/<?= $row['foto_armada_usaha']; ?>" target="_blank">Armada</a>
                </td>

                <!-- STATUS -->
                <td>
                    <?php
                    if ($row['status'] == 0) {
                        echo "<span style='color:orange;font-weight:bold'>Menunggu</span>";
                    } elseif ($row['status'] == 1) {
                        echo "<span style='color:green;font-weight:bold'>Disetujui</span>";
                    } else {
                        echo "<span style='color:red;font-weight:bold'>Ditolak</span>";
                    }
                    ?>
                </td>

                <!-- AKSI -->
                <td>
                    <?php if ($row['status'] == 0): ?>
                        <a href="proses_status_mitra.php?id=<?= $row['id_daftar']; ?>&aksi=acc"
                            onclick="return confirm('Setujui mitra ini?')" style="color:green;font-weight:bold">ACC</a>
                        |
                        <a href="proses_status_mitra.php?id=<?= $row['id_daftar']; ?>&aksi=tolak"
                            onclick="return confirm('Tolak mitra ini?')" style="color:red;font-weight:bold">Tolak</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</main>
</div>
</body>

</html>
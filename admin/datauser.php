<?php 
$adminTitle = "Data User";
$currentAdminPage = "user";
include '../includes/admin_header.php';
?>

<div class="content">
    <h2>Data User</h2>
    <p>Daftar seluruh user yang terdaftar</p>

    <table>
        <tr>
            <th>No</th>
            <th>ID User</th>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>No HP</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM tb_user ORDER BY id_user DESC");
        while($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['id_user']); ?></td>
            <td><?= htmlspecialchars($row['username']); ?></td>
            <td><?= htmlspecialchars($row['nama_user']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['no_hp']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</main>
</div>
</body>
</html>

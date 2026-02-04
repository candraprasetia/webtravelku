<?php
$adminTitle = "Settings";
$currentAdminPage = "settings";
include '../includes/admin_header.php';

// Fetch current admin data from session or DB
// Since we store name in session, we use it, but for a form it's better to fetch fresh
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username = '$username'");
$admin = mysqli_fetch_assoc($query);
?>

<div class="content">
    <h2>Pengaturan Akun</h2>
    <p class="mb-4 text-muted">Perbarui informasi profil dan keamanan akun Anda.</p>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:15px;">
            <strong>Berhasil!</strong> Profil Anda telah diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-radius: 20px; padding: 40px; background: #fff; width: 100%;">
        <form action="proses_update_admin.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_admin" value="<?php echo $admin['id_admin']; ?>">

            <div class="mb-5 d-flex align-items-center gap-4">
                <div class="position-relative d-inline-block">
                    <img id="preview" src="../img/<?php echo $admin['foto_admin']; ?>"
                        onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($admin['nama_admin']); ?>&background=random&size=128'"
                        alt="Avatar" class="rounded-circle shadow-sm"
                        style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #f8f9fa;">

                    <label class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle p-1"
                        style="width: 32px; height: 32px; cursor: pointer;">
                        <input type="file" name="foto_admin" id="foto_admin" style="display: none;">
                        📷
                    </label>
                </div>
                <div>
                    <p class="mb-0 fw-bold">Foto Profil</p>
                    <small class="text-muted">Klik ikon kamera untuk ganti foto (JPG, PNG, Maks. 2MB)</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                    <input type="text" name="nama_admin" class="form-control form-control-lg bg-light border-0"
                        value="<?php echo $admin['nama_admin']; ?>" required style="border-radius: 15px;">
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-muted">USERNAME</label>
                    <input type="text" name="username" class="form-control form-control-lg bg-light border-0"
                        value="<?php echo $admin['username']; ?>" required style="border-radius: 15px;">
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold text-muted">PASSWORD BARU</label>
                    <input type="password" name="password" class="form-control form-control-lg bg-light border-0"
                        placeholder="Kosongkan jika tidak ingin ganti" style="border-radius: 15px;">
                </div>
            </div>

            <div class="mt-5">
                <button type="submit" class="btn btn-primary d-inline-block px-5 shadow-sm"
                    style="border-radius: 15px; font-weight: 600; padding: 12px;">
                    Simpan Perubahan
                </button>
                <a href="admin.php" class="btn btn-link px-4 text-decoration-none text-muted">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('foto_admin').onchange = function (evt) {
        var tgt = evt.target || window.event.srcElement,
            files = tgt.files;

        if (FileReader && files && files.length) {
            var fr = new FileReader();
            fr.onload = function () {
                document.getElementById('preview').src = fr.result;
            }
            fr.readAsDataURL(files[0]);
        }
    }
</script>

</main>
</div>
</body>

</html>
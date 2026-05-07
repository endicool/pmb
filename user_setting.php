<?php 
include 'session.php';
include 'config/config.php';

// PROTEKSI KETAT: Hanya Admin yang bisa akses
if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Halaman ini hanya untuk Administrator.'); window.location='index.php';</script>";
    exit();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Pengaturan User System</h1></div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambahUser">
                        <i class="fas fa-user-plus"></i> Tambah User Baru
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role / Hak Akses</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC");
                        while($row = mysqli_fetch_array($sql)){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['username']; ?></td>
                            <td><?= $row['nama_lengkap']; ?></td>
                            <td>
                                <span class="badge <?= ($row['role']=='admin')?'badge-danger':'badge-info' ?>">
                                    <?= strtoupper($row['role']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="prepareReset('<?= $row['id_user']; ?>', '<?= $row['username']; ?>')" data-toggle="modal" data-target="#modalResetPassword">
                                    <i class="fas fa-key"></i> Reset
                                </button>
                                <?php if($row['username'] !== $_SESSION['username']): ?>
                                <a href="user_aksi.php?hapus=<?= $row['id_user']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modalTambahUser">
    <div class="modal-dialog">
        <form action="user_aksi.php" method="POST">
            <div class="modal-content">
                <div class="modal-header"><h5>Tambah User Baru</h5></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password Awal</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="operator">Operator</option>
                            <option value="pimpinan">Pimpinan</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan_user" class="btn btn-success">Simpan User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalResetPassword">
    <div class="modal-dialog">
        <form action="user_aksi.php" method="POST">
            <div class="modal-content">
                <div class="modal-header bg-warning"><h5>Reset Password User</h5></div>
                <div class="modal-body">
                    <input type="hidden" name="id_user" id="reset_id">
                    <p>Anda akan mereset password untuk user: <b id="reset_user"></b></p>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="reset_password" class="btn btn-warning">Update Password</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function prepareReset(id, user) {
    $('#reset_id').val(id);
    $('#reset_user').text(user);
}
</script>
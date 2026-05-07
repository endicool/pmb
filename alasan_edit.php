<?php 
include 'session.php';
include 'config/config.php';

$id_alasan = escape($_GET['id']);

if (isset($_POST['update_alasan'])) {
    $subjek = escape($_POST['subjek']);
    $isi    = escape($_POST['isi_alasan']);

    $update = mysqli_query($conn, "UPDATE alasan_keluar SET subjek='$subjek', isi_alasan='$isi' WHERE id_alasan='$id_alasan'");
    if($update) {
        echo "<script>alert('Alasan berhasil diperbarui!'); window.location='alasan_list.php';</script>";
    }
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT a.*, m.nama_mhs FROM alasan_keluar a JOIN mahasiswa m ON a.id_mahasiswa = m.id WHERE a.id_alasan='$id_alasan'"));

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid pt-3">
      <div class="card card-info">
        <div class="card-header"><h3 class="card-title">Edit Alasan: <?= $data['nama_mhs'] ?></h3></div>
        <form action="" method="POST">
          <div class="card-body">
            <div class="form-group">
              <label>Subjek</label>
              <input type="text" name="subjek" class="form-control" value="<?= $data['subjek'] ?>" required>
            </div>
            <div class="form-group">
              <label>Isi Alasan</label>
              <textarea name="isi_alasan" class="form-control" rows="5" required><?= $data['isi_alasan'] ?></textarea>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" name="update_alasan" class="btn btn-primary">Simpan Perubahan</button>
            <a href="alasan_list.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
<?php 
include 'session.php';
include 'config/config.php';
// Di bagian atas mahasiswa_tolak.php
$status_dari_url = isset($_GET['status']) ? escape($_GET['status']) : 'ditolak';


$id = escape($_GET['id']);

// ==========================================
// LOGIKA PROSES SIMPAN (EKSEKUSI DI SINI)
// ==========================================
$show_notif = false;
if (isset($_POST['proses_tolak'])) {
    $id_mhs      = escape($_POST['id_mahasiswa']);
    $status_baru = escape($_POST['status_baru']);
    $subjek      = escape($_POST['subjek']);
    $isi_alasan  = escape($_POST['isi_alasan']);

    // 1. Simpan ke tabel alasan_keluar
    $sql_alasan = "INSERT INTO alasan_keluar (id_mahasiswa, subjek, isi_alasan) 
                   VALUES ('$id_mhs', '$subjek', '$isi_alasan')";
    mysqli_query($conn, $sql_alasan);

    // 2. Update status di tabel mahasiswa
    $sql_mhs = "UPDATE mahasiswa SET status_pendaftaran = '$status_baru' WHERE id = '$id_mhs'";
    if (mysqli_query($conn, $sql_mhs)) {
        $show_notif = true;
    }
}

// Ambil data mahasiswa untuk ditampilkan di form
$mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, nama_mhs, no_pendaftaran FROM mahasiswa WHERE id='$id'"));
if(!$mhs){ echo "Data tidak ditemukan!"; exit(); }

// Ambil data subjek unik untuk Sugesti
$query_sugesti = mysqli_query($conn, "SELECT DISTINCT subjek FROM alasan_keluar ORDER BY subjek ASC");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><i class="fas fa-user-times mr-2 text-danger"></i>Proses Ditolak / Mundur</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-danger card-outline">
            <div class="card-header">
              <h3 class="card-title">Form Alasan Keluar: <b><?php echo $mhs['nama_mhs']; ?></b></h3>
            </div>
            <form action="" method="POST">
              <div class="card-body">
                <input type="hidden" name="id_mahasiswa" value="<?php echo $mhs['id']; ?>">
                
                <div class="form-group">
                  <label>Status: <?php echo $status_dari_url; ?></label>
                    <input type="hidden" name="status_baru" value="<?php echo $status_dari_url; ?>">
                </div>

                <div class="form-group">
                  <label>Subjek (Kategori Alasan)</label>
                  <input type="text" name="subjek" class="form-control" list="list_subjek" placeholder="Contoh: Biaya, Jarak, atau Administrasi" required>
                  <datalist id="list_subjek">
                    <?php while($s = mysqli_fetch_array($query_sugesti)) { ?>
                        <option value="<?php echo $s['subjek']; ?>">
                    <?php } ?>
                  </datalist>
                </div>

                <div class="form-group">
                  <label>Detail Alasan (Isi)</label>
                  <textarea name="isi_alasan" class="form-control" rows="4" placeholder="Jelaskan detail alasan..." required></textarea>
                </div>
              </div>
              <div class="card-footer text-right">
                <a href="mahasiswa_profil.php?id=<?php echo $id; ?>" class="btn btn-secondary">Kembali ke Profil</a>
                <button type="submit" name="proses_tolak" class="btn btn-danger shadow">
                    <i class="fas fa-save mr-1"></i> Simpan & Update Status
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($show_notif): ?>
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: 'Data alasan telah disimpan dan status mahasiswa diperbarui.',
        icon: 'success',
        confirmButtonText: 'Oke'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'mahasiswa_pribadi.php';
        }
    });
</script>
<?php endif; ?>
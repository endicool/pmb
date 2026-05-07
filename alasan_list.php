<?php 
include 'session.php';
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id_hapus = escape($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM alasan_keluar WHERE id_alasan = '$id_hapus'");
    echo "<script>window.location='alasan_list.php?msg=hapus_ok';</script>";
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><i class="fas fa-list-alt mr-2"></i>Daftar Alasan Ditolak / Mundur</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-dark card-outline">
        <div class="card-body">
          <table id="tabelAlasan" class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-secondary">
                <th width="5%">No</th>
                <th>Mahasiswa</th>
                <th>Subjek / Kategori</th>
                <th>Detail Alasan</th>
                <th>Tanggal</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = mysqli_query($conn, "SELECT a.*, m.nama_mhs, m.no_pendaftaran 
                                         FROM alasan_keluar a 
                                         JOIN mahasiswa m ON a.id_mahasiswa = m.id 
                                         ORDER BY a.tgl_input DESC");
              $no = 1;
              while($d = mysqli_fetch_array($sql)){
              ?>
              <tr>
                <td><?= $no++; ?></td>
                <td>
                    <strong><?= $d['nama_mhs']; ?></strong><br>
                    <small class="text-muted"><?= $d['no_pendaftaran']; ?></small>
                </td>
                <td><span class="badge badge-warning"><?= $d['subjek']; ?></span></td>
                <td><?= $d['isi_alasan']; ?></td>
                <td><?= date('d/m/Y H:i', strtotime($d['tgl_input'])); ?></td>
                <td class="text-center">
                  <div class="btn-group">
                    <a href="alasan_edit.php?id=<?= $d['id_alasan']; ?>" class="btn btn-sm btn-info" title="Edit Alasan">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="alasan_list.php?hapus=<?= $d['id_alasan']; ?>" class="btn btn-sm btn-danger" 
                       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
  $(function () {
    $("#tabelAlasan").DataTable({
      "responsive": true, "autoWidth": false,
    });
  });
</script>
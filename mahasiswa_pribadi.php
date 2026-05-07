<?php 
include 'session.php';
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card mt-3">
        <div class="card-header bg-primary">
          <h3 class="card-title">Data Pribadi Mahasiswa</h3>
        </div>
        <div class="card-body">
          <table id="tabelPribadi" class="table table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama & Foto</th>
                <th>Program Studi</th> <th>Telepon</th>
                <th width="10%">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Menambahkan 'prodi' ke dalam SELECT query
              $sql = mysqli_query($conn, "SELECT id, nama_mhs, foto, telp_mhs, prodi FROM mahasiswa ORDER BY nama_mhs ASC");
              $no = 1;
              while($d = mysqli_fetch_array($sql)){
                $foto_path = (!empty($d['foto'])) ? $d['foto'] : 'default.png';
              ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td>
                  <img src="assets/uploads/<?php echo $foto_path; ?>" width="40" height="40" class="img-circle mr-2" style="object-fit:cover; border: 1px solid #ddd;">
                  <b><?php echo $d['nama_mhs']; ?></b>
                </td>
                <td>
                    <span class="badge badge-info"><?php echo $d['prodi']; ?></span>
                </td>
                <td><?php echo $d['telp_mhs']; ?></td>
                <td class="text-center">
                  <div class="btn-group">
    <a href="mahasiswa_profil.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-primary" title="Detail">
        <i class="fas fa-eye"></i>
    </a>
    
    <a href="cetak_surat_pendaftaran.php?id=<?php echo $d['id']; ?>" target="_blank" class="btn btn-sm btn-warning" title="Cetak Surat Tanda Jadi">
        <i class="fas fa-file-invoice"></i>
    </a>
    
    <a href="cetak_kartu.php?id=<?php echo $d['id']; ?>" target="_blank" class="btn btn-sm btn-success" title="Cetak Kartu">
        <i class="fas fa-print"></i>
    </a>
    
    <a href="mahasiswa_edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info" title="Edit">
        <i class="fas fa-edit"></i>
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
    $("#tabelPribadi").DataTable({
      "responsive": true, 
      "lengthChange": true, 
      "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tabelPribadi_wrapper .col-md-6:eq(0)');
  });
</script>
<?php 
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<style>
    /* Efek animasi lembut pada tombol alasan */
    .btn-animated {
        position: relative;
        transition: all 0.3s;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 11px;
    }

    .btn-animated:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2) !important;
        background-color: #ffc107; /* Warna kuning khas warning */
    }

    /* Penanda jika status ditolak/mundur agar baris tabel sedikit berbeda (opsional) */
    .row-rejected {
        background-color: #fff5f5 !important;
    }
</style>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Daftar Mahasiswa Baru</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Data Seluruh Pendaftar</h3>
        </div>
        <div class="card-body">
          <table id="tabelMhs" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No. Daftar</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Sekolah Asal</th>
                <th>Status</th>
                <th>Data</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <?php
              // Logika Filter berdasarkan Klik di Sidebar
              $filter = isset($_GET['filter']) ? escape($_GET['filter']) : '';

              if ($filter != '') {
                  // Jika ada filter (pending/terdaftar/dll)
                  $sql = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE status_pendaftaran = '$filter' ORDER BY id DESC");
                  $judul = "Daftar Mahasiswa: " . ucfirst($filter);
              } else {
                  // Jika tidak ada filter (menampilkan semua)
                  $sql = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
                  $judul = "Semua Pendaftar";
              }
              ?>
            <tbody>
              <?php
                // HAPUS BARIS INI: $sql = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
                // Cukup gunakan variabel $sql yang sudah didefinisikan di atas tag <tbody>
                
                while($d = mysqli_fetch_array($sql)){
                  // Logika penentuan warna badge yang lebih dinamis
                  if($d['status_pendaftaran'] == 'pending') { $badge = 'warning'; }
                  elseif($d['status_pendaftaran'] == 'terdaftar') { $badge = 'success'; }
                  elseif($d['status_pendaftaran'] == 'ditolak') { $badge = 'danger'; }
                  else { $badge = 'secondary'; }
                ?>
                <tr>
                  <td><?php echo $d['no_pendaftaran']; ?></td>
                  <td><?php echo $d['nama_mhs']; ?></td>
                  <td><?php echo $d['prodi']; ?></td>
                  <td><?php echo $d['sekolah_asal']; ?></td>
                  <td><span class="badge badge-<?php echo $badge; ?>"><?php echo strtoupper($d['status_pendaftaran']); ?></span>
                  </td>
                  <td class="text-center">
                    <div class="btn-group">
                        <a href="mahasiswa_profil.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-primary" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        
                        <a href="cetak_kartu.php?id=<?php echo $d['id']; ?>" target="_blank" class="btn btn-sm btn-success" title="Cetak Kartu">
                            <i class="fas fa-print"></i>
                        </a>
                        
                        <a href="mahasiswa_edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php 
                  // Logika: Jika status ditolak atau mengundurkan diri
                  if ($d['status_pendaftaran'] == 'ditolak' || $d['status_pendaftaran'] == 'mengundurkan diri') : 
                      
                      // 1. Cek apakah alasan sudah pernah dibuat di database
                      $id_mhs_cek = $d['id'];
                      $cek_alasan = mysqli_query($conn, "SELECT id_alasan FROM alasan_keluar WHERE id_mahasiswa = '$id_mhs_cek'");
                      $data_alasan = mysqli_fetch_assoc($cek_alasan);

                      if ($data_alasan) {
                          // JIKA SUDAH ADA: Arahkan ke halaman EDIT
                          $url_tujuan = "alasan_edit.php?id=" . $data_alasan['id_alasan'];
                          $label_tombol = "Edit Alasan";
                          $btn_class = "btn-info"; 
                      } else {
                          // JIKA BELUM ADA: Tambahkan parameter &status agar terkunci di form mahasiswa_tolak
                          $url_tujuan = "mahasiswa_tolak.php?id=" . $d['id'] . "&status=" . $d['status_pendaftaran'];
                          $label_tombol = "Isi Alasan";
                          $btn_class = "btn-warning"; 
                      }
                  ?>
                      <a href="<?php echo $url_tujuan; ?>" 
                        class="btn btn-sm <?php echo $btn_class; ?> shadow-sm btn-animated" 
                        title="<?php echo $label_tombol; ?>">
                          <i class="fas fa-comment-dots"></i> <?php echo $label_tombol; ?>
                      </a>
                  <?php endif; ?>
                    </div>
                </td>
                  <td>
                      <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                          <i class="fas fa-cog"></i> Pilih Aksi
                        </button>
                        <div class="dropdown-menu">
                          <a class="dropdown-item text-success" href="update_status.php?id=<?php echo $d['id']; ?>&status=terdaftar">
                            <i class="fas fa-check-circle mr-2"></i> Set Terdaftar
                          </a>
                          <a class="dropdown-item text-danger" href="update_status.php?id=<?php echo $d['id']; ?>&status=ditolak">
                            <i class="fas fa-times-circle mr-2"></i> Set Ditolak
                          </a>
                          <a class="dropdown-item text-secondary" href="update_status.php?id=<?php echo $d['id']; ?>&status=mengundurkan diri">
                            <i class="fas fa-user-slash mr-2"></i> Mengundurkan Diri
                          </a>
                        </div>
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
    $("#tabelMhs").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#tabelMhs_wrapper .col-md-6:eq(0)');
  });
</script>
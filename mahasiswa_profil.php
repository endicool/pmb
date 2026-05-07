<?php 
include 'session.php';
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$id = escape($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'"));
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid"><h1>Profil Mahasiswa</h1></div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-3">
          <div class="card card-primary card-outline">
            <div class="card-body box-profile">
              <div class="text-center">
                <img class="profile-user-img img-fluid img-circle" 
     src="assets/uploads/<?php echo ($data['foto'] != '') ? $data['foto'] : 'default.png'; ?>" 
     alt="Foto Mahasiswa">
              </div>
              <h3 class="profile-username text-center"><?php echo $data['nama_mhs']; ?></h3>
              <p class="text-muted text-center"><?php echo $data['no_pendaftaran']; ?></p>
              <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item"><b>Prodi</b> <a class="float-right"><?php echo $data['prodi']; ?></a></li>
                <li class="list-group-item"><b>Status</b> <a class="float-right badge badge-info"><?php echo strtoupper($data['status_pendaftaran']); ?></a></li>
              </ul>
              
              <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="mahasiswa_edit.php?id=<?php echo $id; ?>" class="btn btn-warning btn-block"><b><i class="fas fa-edit"></i> Edit Data</b></a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-md-9">
          <div class="card">
            <div class="card-header p-2">
              <ul class="nav nav-pills">
                <li class="nav-item"><a class="nav-link active" href="#pribadi" data-toggle="tab">Data Pribadi</a></li>
                <li class="nav-item"><a class="nav-link" href="#keluarga" data-toggle="tab">Keluarga & Wali</a></li>
                <li class="nav-item"><a class="nav-link" href="#akademik" data-toggle="tab">Akademik & Rekomendasi</a></li>
              </ul>
            </div>
            <div class="card-body">
              <div class="tab-content">
                <div class="active tab-pane" id="pribadi">
                  <table class="table table-striped">
                    <tr><td width="200">Tempat, Tgl Lahir</td><td><?php echo $data['tempat_lahir'].", ".$data['tgl_lahir']; ?></td></tr>
                    <tr><td>Jenis Kelamin</td><td><?php echo $data['jenis_kelamin']; ?></td></tr>
                    <tr><td>No. Telp/WA</td><td><?php echo $data['telp_mhs']; ?></td></tr>
                    <tr><td>Wilayah Asal</td><td><?php echo $data['wilayah_asal']; ?></td></tr>
                  </table>
                </div>
                <div class="tab-pane" id="keluarga">
                  <table class="table table-striped">
                    <tr><td width="200">Ibu Kandung</td><td><?php echo $data['nama_ibu']; ?></td></tr>
                    <tr><td>Nama Wali</td><td><?php echo $data['nama_wali']; ?></td></tr>
                    <tr><td>Hubungan Wali</td><td><?php echo $data['hub_wali']; ?></td></tr>
                    <tr><td>Telp Wali</td><td><?php echo $data['telp_wali']; ?></td></tr>
                  </table>
                </div>
                <div class="tab-pane" id="akademik">
                  <table class="table table-striped">
                    <tr><td width="200">Asal Sekolah</td><td><?php echo $data['sekolah_asal']; ?></td></tr>
                    <tr><td>Rekomendasi</td><td><?php echo $data['rekomendasi_dari']." (".$data['ket_rekomendasi'].")"; ?></td></tr>
                    <tr><td>Kontak Rekom.</td><td><?php echo $data['no_kontak_rekom']; ?></td></tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
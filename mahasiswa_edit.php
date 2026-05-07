<?php 
include 'session.php';
include 'config/config.php';


// Proteksi: Hanya Admin yang boleh edit
if($_SESSION['role'] != 'admin'){ header("Location: index.php"); exit(); }

$id = escape($_GET['id']);

// ==========================================
// LOGIKA PROSES UPDATE (EKSEKUSI DI SINI)
// ==========================================
if (isset($_POST['update_data'])) {
    // Pastikan semua key ada, jika tidak ada beri nilai default atau kosong
    $id                 = isset($_POST['id']) ? escape($_POST['id']) : '';
    $nama_mhs           = escape($_POST['nama_mhs']);
    $jenis_kelamin      = escape($_POST['jenis_kelamin']);
    $telp_mhs           = escape($_POST['telp_mhs']);
    $wilayah_asal       = escape($_POST['wilayah_asal']);
    $sekolah_asal       = escape($_POST['sekolah_asal']);
    $prodi              = escape($_POST['prodi']);   
    $alamat_rumah = escape($_POST['alamat_rumah']);
    $tahun_lulus  = escape($_POST['tahun_lulus']); 
    $foto_lama          = isset($_POST['foto_lama']) ? $_POST['foto_lama'] : '';
    $foto_nama_db       = $foto_lama;
    
    // Logika Foto (Gunakan foto lama jika tidak ada upload baru)
    $foto_lama = $_POST['foto_lama'];
    $foto_nama_db = $foto_lama;
    $folderPath = "assets/uploads/";

    if (!empty($_POST['foto_base64'])) {
        $data_foto = $_POST['foto_base64'];
        $image_parts = explode(";base64,", $data_foto);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = $id . "_" . time() . ".jpg";
        file_put_contents($folderPath . $fileName, $image_base64);
        $foto_nama_db = $fileName;
    } elseif (!empty($_FILES['foto_file']['name'])) {
        $file_name = $_FILES['foto_file']['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $newFileName = $id . "_" . time() . "." . $file_ext;
        move_uploaded_file($_FILES['foto_file']['tmp_name'], $folderPath . $newFileName);
        $foto_nama_db = $newFileName;
    }

    // QUERY UPDATE (Tambahkan 'prodi' di sini)
    $sql = "UPDATE mahasiswa SET 
                nama_mhs = '$nama_mhs', 
                jenis_kelamin = '$jenis_kelamin',
                telp_mhs = '$telp_mhs',
                wilayah_asal = '$wilayah_asal',
                sekolah_asal = '$sekolah_asal',
                alamat_rumah = '$alamat_rumah',
                tahun_lulus = '$tahun_lulus',
                prodi = '$prodi', 
                foto = '$foto_nama_db'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
       echo "<script>alert('Data Berhasil Diperbarui!'); window.location='mahasiswa_list.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil data terbaru untuk form
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'"));

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid"><h1><i class="fas fa-user-edit mr-2"></i>Edit Profil Mahasiswa</h1></div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="foto_lama" value="<?php echo $data['foto']; ?>">
        <div class="row">
          
          <div class="col-md-8">
            <div class="card card-primary card-outline card-outline-tabs">
              <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#pribadi">Biodata</a></li>
                  <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#keluarga">Keluarga & Wali</a></li>
                  <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#akademik">Akademik & Rekomendasi</a></li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content">
                  <div class="tab-pane fade show active" id="pribadi">
                    <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_mhs" class="form-control" value="<?= $data['nama_mhs'] ?>" required></div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group"><label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="Laki-laki" <?= ($data['jenis_kelamin']=='Laki-laki')?'selected':'' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= ($data['jenis_kelamin']=='Perempuan')?'selected':'' ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>No. Telp/WA</label><input type="text" name="telp_mhs" class="form-control" value="<?= $data['telp_mhs'] ?>"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Rumah</label>
                        <textarea name="alamat_rumah" class="form-control" rows="2"><?php echo $data['alamat_rumah']; ?></textarea>
                    </div>
                    <div class="form-group"><label>Wilayah Asal</label><input type="text" name="wilayah_asal" class="form-control" value="<?= $data['wilayah_asal'] ?>"></div>
                  </div>
                  
                  <div class="tab-pane fade" id="keluarga">
                    <div class="form-group"><label>Nama Ibu Kandung</label><input type="text" name="nama_ibu" class="form-control" value="<?= $data['nama_ibu'] ?>"></div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group"><label>Nama Wali</label><input type="text" name="nama_wali" class="form-control" value="<?= $data['nama_wali'] ?>"></div></div>
                        <div class="col-md-6"><div class="form-group"><label>Hubungan Wali</label><input type="text" name="hub_wali" class="form-control" value="<?= $data['hub_wali'] ?>"></div></div>
                    </div>
                    <div class="form-group"><label>Telp Wali</label><input type="text" name="telp_wali" class="form-control" value="<?= $data['telp_wali'] ?>"></div>
                  </div>

                  <div class="tab-pane fade" id="akademik">
                    <div class="form-group"><label>Asal Sekolah</label><input type="text" name="sekolah_asal" class="form-control" value="<?= $data['sekolah_asal'] ?>"></div>
                    <div class="form-group">
                        <label>Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" class="form-control" value="<?php echo $data['tahun_lulus']; ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-4"><div class="form-group text-left">
                          <label>Rekomendasi Dari</label>
                          <select name="rekomendasi_dari" class="form-control">
                              <option value="Facebook" <?php if($data['rekomendasi_dari'] == 'Facebook') echo 'selected'; ?>>Facebook</option>
                              <option value="Instagram" <?php if($data['rekomendasi_dari'] == 'Instagram') echo 'selected'; ?>>Instagram</option>
                              <option value="Tiktok" <?php if($data['rekomendasi_dari'] == 'Tiktok') echo 'selected'; ?>>Tiktok</option>
                              <option value="Kunjungan Promosi" <?php if($data['rekomendasi_dari'] == 'Kunjungan Promosi') echo 'selected'; ?>>Kunjungan Promosi</option>
                              <option value="Teman/Saudara" <?php if($data['rekomendasi_dari'] == 'Teman/Saudara') echo 'selected'; ?>>Teman/Saudara</option>
                          </select>
                      </div></div>
                        <div class="col-md-4"><div class="form-group"><label>Keterangan</label><input type="text" name="ket_rekomendasi" class="form-control" value="<?= $data['ket_rekomendasi'] ?>"></div></div>
                        <div class="col-md-4"><div class="form-group"><label>No. Kontak</label><input type="text" name="no_kontak_rekom" class="form-control" value="<?= $data['no_kontak_rekom'] ?>"></div></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card card-warning card-outline">
              <div class="card-header"><h3 class="card-title">Foto & Status</h3></div>
              <div class="card-body text-center">
                <div id="my_camera" style="width:100%; height:180px; background:#ddd;" class="mb-2 mx-auto"></div>
                <div class="btn-group w-100 mb-2">
                    <button type="button" class="btn btn-xs btn-info" onclick="setupWebcam()">Aktifkan</button>
                    <button type="button" class="btn btn-xs btn-success" onclick="take_snapshot()">Snap</button>
                </div>
                <input type="file" name="foto_file" class="form-control-file mb-2">
                <input type="hidden" name="foto_base64" id="foto_base64">
                <div id="results" class="border p-2">
                    <img src="assets/uploads/<?= (!empty($data['foto'])) ? $data['foto'] : 'default.png' ?>" style="width:100px; border-radius:5px;">
                </div>
                <hr>
                <div class="form-group text-left">
                    <label>Prodi</label>
                    <select name="prodi" class="form-control">
                        <option value="S1 Sistem Informasi" <?= ($data['prodi']=='S1 Sistem Informasi')?'selected':'' ?>>S1 Sistem Informasi</option>
                        <option value="S1 Teknik Informatika" <?= ($data['prodi']=='S1 Teknik Informatika')?'selected':'' ?>>S1 Teknik Informatika</option>
                    </select>
                </div>
                
                </div>
              </div>
            </div>
            <button type="submit" name="update_data" class="btn btn-primary btn-block btn-lg shadow"><i class="fas fa-save mr-2"></i> SIMPAN PERUBAHAN</button>
          </div>

        </div>
      </form>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
<script>
    function setupWebcam() { Webcam.set({width: 320, height: 240, image_format: 'jpeg', jpeg_quality: 90}); Webcam.attach('#my_camera'); }
    function take_snapshot() { Webcam.snap(function(data_uri) {
        document.getElementById('foto_base64').value = data_uri;
        document.getElementById('results').innerHTML = '<img src="'+data_uri+'" style="width:100px; border-radius:5px;"/>';
    });}
</script>
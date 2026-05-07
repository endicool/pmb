<?php 
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include 'config/config.php';

// LOGIKA OTOMATISASI NOMOR PENDAFTARAN
$tahun = date('Y');
$query = mysqli_query($conn, "SELECT MAX(no_pendaftaran) as max_id FROM mahasiswa WHERE no_pendaftaran LIKE 'PMB-$tahun-%'");
$data = mysqli_fetch_array($query);
$lastNo = $data['max_id'];
$lastUrutan = (int)substr($lastNo, 9, 4);
$nextUrutan = $lastUrutan + 1;
$noOtomatis = "PMB-" . $tahun . "-" . sprintf('%04s', $nextUrutan);
// Ambil daftar sekolah unik
$query_sekolah = mysqli_query($conn, "SELECT DISTINCT sekolah_asal FROM mahasiswa WHERE sekolah_asal != '' ORDER BY sekolah_asal ASC");

// Ambil daftar wilayah unik
$query_wilayah = mysqli_query($conn, "SELECT DISTINCT wilayah_asal FROM mahasiswa WHERE wilayah_asal != '' ORDER BY wilayah_asal ASC");

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<style>
    #my_camera { 
        width: 100%; 
        max-width: 320px; 
        height: 240px; 
        border: 1px solid #ccc; 
        border-radius: 8px; 
        margin-bottom: 10px; 
        background: #eee; 
    }
    .preview-box { 
        border: 2px dashed #ddd; 
        padding: 10px; 
        text-align: center; 
        border-radius: 8px; 
        min-height: 150px; 
        background: #f9f9f9; 
    }
    .img-preview { 
        width: 150px; 
        height: 200px; 
        object-fit: cover; 
        border-radius: 5px; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.2); 
    }
</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Form Pendaftaran Mahasiswa Baru</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Data Calon Mahasiswa</h3>
        </div>
        <form action="simpan_mhs.php" method="POST" enctype="multipart/form-data">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4">
                <label>Tanggal Pendaftaran</label>
                <input type="text" name="tgl_pendaftaran" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
              </div>
              <div class="col-md-4">
                <label>Nomor Pendaftaran</label>
                <input type="text" name="no_pendaftaran" class="form-control" value="<?php echo $noOtomatis; ?>" readonly>
              </div>
              <div class="col-md-4">
                <label>Program Studi</label>
                <select name="prodi" class="form-control" required>
                  <option value="">-- Pilih Prodi --</option>
                  <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                  <option value="S1 Teknik Informatika">S1 Teknik Informatika</option>
                </select>
              </div>
            </div>

            <hr>

            <div class="row mt-3">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Mahasiswa</label>
                  <input type="text" name="nama_mhs" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                  <label>Tempat Lahir</label>
                  <input type="text" name="tempat_lahir" class="form-control">
                </div>
                <div class="form-group">
                  <label>Tanggal Lahir</label>
                  <input type="date" name="tgl_lahir" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Jenis Kelamin</label><br>
                  <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki &nbsp;
                  <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
                </div>
                
                <div class="form-group">
                    <label>Alamat Rumah</label>
                    <textarea name="alamat_rumah" class="form-control" rows="2" placeholder="Masukkan alamat lengkap"></textarea>
                </div>
              </div>
              

              <div class="col-md-6">
                <div class="form-group">
                <label>Sekolah Asal</label>
                <input type="text" name="sekolah_asal" id="sekolah_asal" class="form-control" placeholder="Ketik nama SMA/SMK..." list="list-sekolah" autocomplete="off">
                
                <datalist id="list-sekolah">
                  <?php while($s = mysqli_fetch_array($query_sekolah)): ?>
                    <option value="<?php echo $s['sekolah_asal']; ?>">
                  <?php endwhile; ?>
                </datalist>
              </div>
              <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" class="form-control" placeholder="Contoh: 2024">
                </div>
                <div class="form-group">
                  <label>Lokasi Wilayah Asal</label>
                  <input type="text" name="wilayah_asal" id="wilayah_asal" class="form-control" placeholder="Ketik Kota/Kabupaten..." list="list-wilayah" autocomplete="off">
                  
                  <datalist id="list-wilayah">
                    <?php while($w = mysqli_fetch_array($query_wilayah)): ?>
                      <option value="<?php echo $w['wilayah_asal']; ?>">
                    <?php endwhile; ?>
                  </datalist>
                </div>
                <div class="form-group">
                  <label>No. Telp/WA Mahasiswa</label>
                  <input type="text" name="telp_mhs" class="form-control">
                </div>
                <div class="form-group">
                  <label>Nama Ibu Kandung</label>
                  <input type="text" name="nama_ibu" class="form-control">
                </div>

                
              </div>
            </div>

            <hr>
            <h5>Data Wali</h5>
            <div class="row">
              <div class="col-md-4">
                <label>Nama Wali</label>
                <input type="text" name="nama_wali" class="form-control">
              </div>
              <div class="col-md-4">
                <label>Hubungan Keluarga</label>
                <input type="text" name="hub_wali" class="form-control">
              </div>
              <div class="col-md-4">
                <label>Telp/WA Wali</label>
                <input type="text" name="telp_wali" class="form-control">
              </div>
            </div>

            <hr>
            <h5>Rekomendasi</h5>
            <div class="row">
              <div class="col-md-4">
                <label>Rekomendasi Dari</label>
                <select name="rekomendasi_dari" class="form-control">
                  <option value="Facebook">Facebook</option>
                  <option value="Instagram">Instagram</option>
                  <option value="Tiktok">Tiktok</option>
                  <option value="Kunjungan Promosi">Kunjungan Promosi</option>
                  <option value="Teman/Saudara">Teman/Saudara</option>
                </select>
              </div>
              <div class="col-md-4">
                <label>Keterangan Rekomendasi</label>
                <input type="text" name="ket_rekomendasi" class="form-control" placeholder="Nama Akun / Nama Teman">
              </div>
              <div class="col-md-4">
                <label>No Kontak Pemberi Rekomendasi</label>
                <input type="text" name="no_kontak_rekom" class="form-control">
              </div>
            </div>
            
            <input type="hidden" name="status_pendaftaran" value="pending">
          </div>
          <div class="col-md-4">
              <div class="card card-outline card-primary">
                  <div class="card-header">
                      <h3 class="card-title"><i class="fas fa-camera mr-1"></i> Foto Mahasiswa</h3>
                  </div>
                  <div class="card-body text-center">
                      <div id="my_camera" class="mx-auto img-thumbnail mb-2"></div>
                      <div class="btn-group w-100 mb-3">
                          <button type="button" class="btn btn-sm btn-primary" onclick="setupWebcam()">
                              <i class="fas fa-video"></i> Aktifkan Kamera
                          </button>
                          <button type="button" class="btn btn-sm btn-info" onclick="take_snapshot()">
                              <i class="fas fa-camera"></i> Ambil Foto
                          </button>
                      </div>

                      <div class="hr-text text-muted mb-3" style="display: flex; align-items: center; text-align: center;">
                          <hr style="flex-grow: 1;"> <span style="padding: 0 10px; font-size: 12px;">ATAU</span> <hr style="flex-grow: 1;">
                      </div>

                      <div class="form-group text-left">
                          <label>Upload File Foto</label>
                          <div class="custom-file">
                              <input type="file" name="foto_file" class="custom-file-input" id="foto_file" accept="image/*">
                              <label class="custom-file-label" for="foto_file">Pilih file...</label>
                          </div>
                          <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                      </div>
                      
                      <input type="hidden" name="foto_base64" id="foto_base64">

                      <div class="preview-box mt-3">
                          <label>Preview:</label>
                          <div id="results">
                              <p class="text-muted small">Belum ada foto</p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <div class="card-footer text-right">
            <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Simpan Pendaftaran</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>

<script>
    // 1. Fungsi untuk menyalakan kamera
    function setupWebcam() {
        Webcam.set({
            width: 320,
            height: 240,
            image_format: 'jpeg',
            jpeg_quality: 90
        });
        Webcam.attach('#my_camera');
    }

    // 2. Fungsi untuk mengambil gambar (Snap)
    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            // Masukkan data gambar base64 ke input hidden
            document.getElementById('foto_base64').value = data_uri;
            
            // Tampilkan gambar di kotak preview
            document.getElementById('results').innerHTML = 
                '<img src="'+data_uri+'" class="img-preview"/>';
        });
    }
    // Script untuk menampilkan nama file dan preview saat pilih file dari komputer
document.getElementById('foto_file').onchange = function (evt) {
    var tgt = evt.target || window.event.srcElement,
        files = tgt.files;

    // Tampilkan nama file di label
    var fileName = files[0].name;
    $(this).next('.custom-file-label').html(fileName);

    // Tampilkan preview
    if (FileReader && files && files.length) {
        var fr = new FileReader();
        fr.onload = function () {
            document.getElementById('results').innerHTML = '<img src="' + fr.result + '" class="img-fluid img-thumbnail" style="max-height:200px;"/>';
            // Kosongkan input base64 jika user memilih upload file manual
            document.getElementById('foto_base64').value = ""; 
        }
        fr.readAsDataURL(files[0]);
    }
}
</script>
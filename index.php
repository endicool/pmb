<?php 
include 'session.php'; 
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// Ambil data statistik dari database
$total_pendaftar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa"));
$total_pending   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE status_pendaftaran='pending'"));
$total_terdaftar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE status_pendaftaran='terdaftar'"));
$total_ditolak   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE status_pendaftaran='ditolak'"));
$total_undur     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE status_pendaftaran='mengundurkan diri'")); 

// Ambil data 7 hari terakhir untuk grafik
$label_hari = [];
$data_jumlah = [];
$query_grafik = mysqli_query($conn, "SELECT tgl_pendaftaran, COUNT(*) as jumlah FROM mahasiswa GROUP BY tgl_pendaftaran ORDER BY tgl_pendaftaran DESC LIMIT 7");
while($row = mysqli_fetch_array($query_grafik)) {
    $label_hari[] = date('d M', strtotime($row['tgl_pendaftaran']));
    $data_jumlah[] = (int)$row['jumlah'];
}
?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Dashboard Statistik</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?php echo $total_pendaftar; ?></h3>
              <p>Total Pendaftar</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?php echo $total_terdaftar; ?></h3>
              <p>Mahasiswa Terdaftar</p>
            </div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
          </div>
        </div>

        <div class="col-lg-2 col-4">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?php echo $total_pending; ?></h3>
              <p>Pending</p>
            </div>
            <div class="icon"><i class="fas fa-user-clock"></i></div>
          </div>
        </div>

        <div class="col-lg-2 col-4">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?php echo $total_ditolak; ?></h3>
              <p>Ditolak</p>
            </div>
            <div class="icon"><i class="fas fa-user-times"></i></div>
          </div>
        </div>

        <div class="col-lg-2 col-4">
          <div class="small-box bg-secondary">
            <div class="inner">
              <h3><?php echo $total_undur; ?></h3>
              <p>Mundur</p>
            </div>
            <div class="icon"><i class="fas fa-user-slash"></i></div>
          </div>
        </div>
      </div>
<?php 
// ... kode session dan config tetap ...

// Statistik Status (Yang sudah ada)
$total_pendaftar = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa"));
// ... query status lainnya ...

// --- TAMBAHAN STATISTIK BARU ---
// Statistik Jenis Kelamin
$total_l             = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE jenis_kelamin='Laki-laki'"));
$total_p             = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE jenis_kelamin='Perempuan'"));

// Statistik Program Studi (Pastikan penulisan di DB sesuai: 'Teknik Informatika' & 'Sistem Informasi')
$total_ti            = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE prodi LIKE '%Teknik Informatika%'"));
$total_si            = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE prodi LIKE '%Sistem Informasi%'"));
?>

<h5 class="mb-2 mt-4">Statistik Demografi & Prodi</h5>
<div class="row">
  <div class="col-md-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3><?php echo $total_l; ?></h3>
        <p>Laki-laki</p>
      </div>
      <div class="icon"><i class="fas fa-male"></i></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="small-box bg-maroon">
      <div class="inner">
        <h3><?php echo $total_p; ?></h3>
        <p>Perempuan</p>
      </div>
      <div class="icon"><i class="fas fa-female"></i></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="small-box bg-indigo">
      <div class="inner">
        <h3><?php echo $total_ti; ?></h3>
        <p>Teknik Informatika</p>
      </div>
      <div class="icon"><i class="fas fa-code"></i></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="small-box bg-teal">
      <div class="inner">
        <h3><?php echo $total_si; ?></h3>
        <p>Sistem Informasi</p>
      </div>
      <div class="icon"><i class="fas fa-database"></i></div>
    </div>
  </div>
</div>  
      <div class="row mt-3">
        <div class="col-md-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i> Tren Pendaftaran 7 Hari Terakhir</h3>
            </div>
            <div class="card-body">
              <canvas id="lineChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$(function () {
  // Ambil konteks canvas
  var lineChartCanvas = $('#lineChart').get(0).getContext('2d');

  // Data dari PHP
  var areaChartData = {
    labels  : <?php echo json_encode(array_reverse($label_hari)); ?>,
    datasets: [
      {
        label               : 'Jumlah Pendaftar',
        backgroundColor     : 'rgba(60,141,188,0.3)',
        borderColor         : 'rgba(60,141,188,1)',
        pointRadius         : 5,
        pointBackgroundColor: '#3b8bba',
        pointBorderColor    : 'rgba(60,141,188,1)',
        data                : <?php echo json_encode(array_reverse($data_jumlah)); ?>,
        fill                : true
      }
    ]
  };

  var lineChartOptions = {
    maintainAspectRatio : false,
    responsive : true,
    legend: { display: true },
    scales: {
      xAxes: [{ gridLines : { display : false } }],
      yAxes: [{ 
        gridLines : { display : true },
        ticks: { beginAtZero: true, stepSize: 1 }
      }]
    }
  };

  // Gambar Grafiknya
  new Chart(lineChartCanvas, {
    type: 'line',
    data: areaChartData,
    options: lineChartOptions
  });
});
</script>
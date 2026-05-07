<?php 
include 'session.php';
if($_SESSION['role'] == 'operator'){ header("Location: index.php"); exit(); }
include 'config/config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// --- 1. DATA WILAYAH ASAL (Hanya Terdaftar) ---
$wilayah_labels = []; $wilayah_data = [];
$q_wilayah = mysqli_query($conn, "SELECT wilayah_asal, COUNT(*) as total FROM mahasiswa WHERE status_pendaftaran = 'terdaftar' GROUP BY wilayah_asal ORDER BY total DESC");
while($rw = mysqli_fetch_array($q_wilayah)){
    $wilayah_labels[] = $rw['wilayah_asal'];
    $wilayah_data[] = $rw['total'];
}

// --- 2. DATA ASAL SEKOLAH (Hanya Terdaftar) ---
$sekolah_labels = []; $sekolah_data = [];
$q_sekolah = mysqli_query($conn, "SELECT sekolah_asal, COUNT(*) as total FROM mahasiswa WHERE status_pendaftaran = 'terdaftar' GROUP BY sekolah_asal ORDER BY total DESC LIMIT 10"); // Top 10 Sekolah
while($rs = mysqli_fetch_array($q_sekolah)){
    $sekolah_labels[] = $rs['sekolah_asal'];
    $sekolah_data[] = $rs['total'];
}
// --- 3. DATA ALASAN KELUAR (Ditolak & Mundur) ---
$alasan_labels = []; $alasan_data = [];
$q_alasan = mysqli_query($conn, "SELECT subjek, COUNT(*) as total 
                                 FROM alasan_keluar 
                                 GROUP BY subjek 
                                 ORDER BY total DESC");
while($ra = mysqli_fetch_array($q_alasan)){
    $alasan_labels[] = $ra['subjek'];
    $alasan_data[] = $ra['total'];
}

// --- 4. TOTAL PER STATUS ---
$stat_status = mysqli_query($conn, "SELECT status_pendaftaran, COUNT(*) as total FROM mahasiswa GROUP BY status_pendaftaran");
$count = [];
while($cs = mysqli_fetch_array($stat_status)){
    $count[$cs['status_pendaftaran']] = $cs['total'];
}
// --- 1. DATA GENDER (Hanya Terdaftar) ---
$jk_labels = []; $jk_data = [];
$q_jk = mysqli_query($conn, "SELECT jenis_kelamin, COUNT(*) as total FROM mahasiswa WHERE status_pendaftaran = 'terdaftar' GROUP BY jenis_kelamin ORDER BY total DESC");
while($r = mysqli_fetch_array($q_jk)){ 
    $jk_labels[] = $r['jenis_kelamin']; 
    $jk_data[] = $r['total']; 
}

// --- 2. DATA JURUSAN / PRODI (Hanya Terdaftar) ---
$prodi_labels = []; $prodi_data = [];
$q_pr = mysqli_query($conn, "SELECT prodi, COUNT(*) as total FROM mahasiswa WHERE status_pendaftaran = 'terdaftar' GROUP BY prodi ORDER BY total DESC");
while($r = mysqli_fetch_array($q_pr)){ 
    $prodi_labels[] = $r['prodi']; 
    $prodi_data[] = $r['total']; 
}

// --- QUERY DATA REKOMENDASI (Hanya yang Terdaftar) ---
$rekom_labels = []; $rekom_data = [];
$q_rek = mysqli_query($conn, "SELECT rekomendasi_dari, COUNT(*) as total 
                              FROM mahasiswa 
                              WHERE status_pendaftaran = 'terdaftar' 
                              GROUP BY rekomendasi_dari 
                              ORDER BY total DESC");

while($r = mysqli_fetch_array($q_rek)){ 
    // Jika data kosong, beri label 'Lainnya/Tidak Mengisi'
    $label = ($r['rekomendasi_dari'] == '') ? 'Lainnya' : $r['rekomendasi_dari'];
    $rekom_labels[] = $label; 
    $rekom_data[] = $r['total']; 
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
        <h1><i class="fas fa-chart-pie mr-2"></i> Statistik Wilayah & Sekolah</h1>
        <p class="text-muted">Data ini hanya mencakup mahasiswa dengan status <b>Terdaftar</b>.</p>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-6">
          <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">Persentase Sebaran Wilayah</h3>
            </div>
            <div class="card-body">
              <canvas id="chartWilayah" style="min-height: 300px; height: 300px;"></canvas>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Persentase Asal Sekolah (Top 10)</h3>
            </div>
            <div class="card-body">
              <canvas id="chartSekolah" style="min-height: 300px; height: 300px;"></canvas>
            </div>
          </div>
        </div>

      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-body p-0">
              <table class="table table-sm table-striped">
                <thead>
                  <tr><th>Nama Wilayah</th><th class="text-right">Jumlah</th></tr>
                </thead>
                <tbody>
                  <?php 
                  foreach($wilayah_labels as $key => $label){
                    echo "<tr><td>$label</td><td class='text-right'><b>{$wilayah_data[$key]}</b> Orang</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <div class="card-body p-0">
              <table class="table table-sm table-striped">
                <thead>
                  <tr><th>Nama Sekolah</th><th class="text-right">Jumlah</th></tr>
                </thead>
                <tbody>
                  <?php 
                  foreach($sekolah_labels as $key => $label){
                    echo "<tr><td>$label</td><td class='text-right'><b>{$sekolah_data[$key]}</b> Orang</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
        <h1><i class="fas fa-chart-line mr-2"></i> Laporan Analitik Pendaftaran</h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      
      <div class="row">
        <div class="col-md-3 col-sm-6">
          <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Terdaftar</span>
              <span class="info-box-number"><?= $count['terdaftar'] ?? 0; ?> Mahasiswa</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Pending</span>
              <span class="info-box-number"><?= $count['pending'] ?? 0; ?> Orang</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="info-box bg-danger">
            <span class="info-box-icon"><i class="fas fa-times-circle"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Ditolak</span>
              <span class="info-box-number"><?= $count['ditolak'] ?? 0; ?> Orang</span>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="info-box bg-secondary">
            <span class="info-box-icon"><i class="fas fa-user-slash"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Mundur</span>
              <span class="info-box-number"><?= $count['mengundurkan diri'] ?? 0; ?> Orang</span>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-7">
          <div class="card card-danger card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Analisis Alasan Ditolak / Mundur</h3>
            </div>
            <div class="card-body">
              <canvas id="chartAlasan" style="min-height: 300px; height: 300px;"></canvas>
            </div>
          </div>
        </div>

        <div class="col-md-5">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Subjek Alasan</h3></div>
            <div class="card-body p-0">
              <table class="table table-striped">
                <thead>
                  <tr><th>Subjek Alasan</th><th class="text-right">Frekuensi</th></tr>
                </thead>
                <tbody>
                  <?php if(empty($alasan_labels)) echo "<tr><td colspan='2' class='text-center'>Belum ada data</td></tr>"; ?>
                  <?php foreach($alasan_labels as $key => $label): ?>
                  <tr>
                    <td><?= $label; ?></td>
                    <td class="text-right"><b><?= $alasan_data[$key]; ?></b> Kali</td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
      </div>
    </div>
  </section>
</div>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
        <h1><i class="fas fa-chart-bar mr-2"></i> Statistik Gender & Jurusan</h1>
        <p class="text-muted">Laporan distribusi mahasiswa berdasarkan data yang telah <b>Terdaftar</b>.</p>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-6">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-venus-mars mr-1"></i> Perbandingan Gender</h3>
            </div>
            <div class="card-body">
              <canvas id="chartGenderHorizontal" style="min-height: 250px; height: 250px;"></canvas>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card card-success card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-university mr-1"></i> Peminatan Jurusan</h3>
            </div>
            <div class="card-body">
              <canvas id="chartProdiHorizontal" style="min-height: 250px; height: 250px;"></canvas>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
        <h1><i class="fas fa-bullhorn mr-2"></i> Analisis Marketing & Rekomendasi</h1>
        <p class="text-muted">Efektivitas sumber informasi mahasiswa yang telah <b>Terdaftar</b>.</p>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-6">
          <div class="card card-warning card-outline">
            <div class="card-header">
              <h3 class="card-title">Persentase Sumber Informasi</h3>
            </div>
            <div class="card-body">
              <canvas id="chartRekomendasi" style="min-height: 300px; height: 300px;"></canvas>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Rincian Data Rekomendasi</h3>
            </div>
            <div class="card-body p-0">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Jalur / Sumber</th>
                    <th class="text-right">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(empty($rekom_labels)): ?>
                    <tr><td colspan="2" class="text-center">Belum ada data mahasiswa terdaftar.</td></tr>
                  <?php else: ?>
                    <?php foreach($rekom_labels as $index => $label): ?>
                    <tr>
                      <td><?php echo strtoupper($label); ?></td>
                      <td class="text-right"><b><?php echo $rekom_data[$index]; ?></b> Mahasiswa</td>
                    </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
  Chart.register(ChartDataLabels);

  // Grafik Alasan (Horizontal Bar agar teks subjek panjang terlihat jelas)
  new Chart($('#chartAlasan'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($alasan_labels); ?>,
      datasets: [{
        label: 'Jumlah Kejadian',
        data: <?= json_encode($alasan_data); ?>,
        backgroundColor: '#dc3545'
      }]
    },
    options: {
      indexAxis: 'y', // Membuat bar menjadi horizontal
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        datalabels: {
          color: '#fff',
          anchor: 'end',
          align: 'left',
          formatter: (value, ctx) => {
            let sum = 0;
            let dataArr = ctx.chart.data.datasets[0].data;
            dataArr.map(data => { sum += data; });
            return ((value * 100) / sum).toFixed(1) + '%';
          }
        }
      }
    }
  });
</script>
<script>
  Chart.register(ChartDataLabels);

  var chartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    plugins: {
      legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } },
      datalabels: {
        color: '#fff',
        font: { weight: 'bold', size: 12 },
        formatter: (value, ctx) => {
          let sum = 0;
          let dataArr = ctx.chart.data.datasets[0].data;
          dataArr.map(data => { sum += data; });
          return (value * 100 / sum).toFixed(1) + "%";
        },
      }
    }
  };

  // Render Chart Wilayah
  new Chart($('#chartWilayah'), {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($wilayah_labels); ?>,
      datasets: [{ 
        data: <?php echo json_encode($wilayah_data); ?>, 
        backgroundColor: ['#17a2b8', '#ffc107', '#28a745', '#dc3545', '#6610f2', '#e83e8c', '#fd7e14'] 
      }]
    },
    options: chartOptions
  });

  // Render Chart Sekolah
  new Chart($('#chartSekolah'), {
    type: 'doughnut',
    data: {
      labels: <?php echo json_encode($sekolah_labels); ?>,
      datasets: [{ 
        data: <?php echo json_encode($sekolah_data); ?>, 
        backgroundColor: ['#28a745', '#007bff', '#6f42c1', '#fd7e14', '#343a40', '#17a2b8', '#ffc107', '#e83e8c'] 
      }]
    },
    options: chartOptions
  });
</script>
<script>
  Chart.register(ChartDataLabels);

  // Konfigurasi Standar Grafik Horizontal Profesional
  var horizontalOptions = {
    indexAxis: 'y', // Kunci untuk membuat grafik horizontal
    maintainAspectRatio: false,
    responsive: true,
    plugins: {
      legend: { display: false }, // Sembunyikan legend karena label sudah ada di samping
      datalabels: {
        color: '#444',
        anchor: 'end',
        align: 'right',
        offset: 5,
        font: { weight: 'bold', size: 12 },
        formatter: (value, ctx) => {
          let sum = 0;
          let dataArr = ctx.chart.data.datasets[0].data;
          dataArr.map(data => { sum += data; });
          let percentage = (value * 100 / sum).toFixed(1) + "%";
          return value + " Orang (" + percentage + ")"; // Menampilkan jumlah & persen
        },
      }
    },
    scales: {
      x: { beginAtZero: true, grid: { display: false } },
      y: { grid: { display: false } }
    }
  };

  // Render Chart Gender
  new Chart($('#chartGenderHorizontal'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($jk_labels); ?>,
      datasets: [{
        data: <?= json_encode($jk_data); ?>,
        backgroundColor: ['#007bff', '#e83e8c'], // Biru untuk Pria, Pink untuk Wanita
        borderRadius: 5
      }]
    },
    options: horizontalOptions
  });

  // Render Chart Jurusan
  new Chart($('#chartProdiHorizontal'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($prodi_labels); ?>,
      datasets: [{
        data: <?= json_encode($prodi_data); ?>,
        backgroundColor: ['#28a745', '#17a2b8', '#6610f2', '#ffc107'],
        borderRadius: 5
      }]
    },
    options: horizontalOptions
  });
</script>
<script>
  Chart.register(ChartDataLabels);

  new Chart($('#chartRekomendasi'), {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($rekom_labels); ?>,
      datasets: [{
        data: <?php echo json_encode($rekom_data); ?>,
        backgroundColor: ['#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de', '#00a65a', '#e83e8c', '#6610f2']
      }]
    },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        legend: { position: 'bottom' },
        datalabels: {
          color: '#fff',
          font: { weight: 'bold', size: 14 },
          formatter: (value, ctx) => {
            let sum = 0;
            let dataArr = ctx.chart.data.datasets[0].data;
            dataArr.map(data => { sum += data; });
            return (value * 100 / sum).toFixed(1) + "%";
          }
        }
      }
    }
  });
</script>
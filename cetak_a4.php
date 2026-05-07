<?php 
include 'session.php';
include 'config/config.php';

// Ambil Data Statistik untuk Grafik
$jk_labels = []; $jk_data = [];
$q_jk = mysqli_query($conn, "SELECT jenis_kelamin, COUNT(*) as total FROM mahasiswa GROUP BY jenis_kelamin");
while($rjk = mysqli_fetch_array($q_jk)){
    $jk_labels[] = $rjk['jenis_kelamin']; $jk_data[] = $rjk['total'];
}

$prodi_labels = []; $prodi_data = [];
$q_pr = mysqli_query($conn, "SELECT prodi, COUNT(*) as total FROM mahasiswa GROUP BY prodi");
while($rpr = mysqli_fetch_array($q_pr)){
    $prodi_labels[] = $rpr['prodi']; $prodi_data[] = $rpr['total'];
}

$total_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan_Strategis_PMB_<?php echo date('Y'); ?></title>
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <style>
        body { background-color: #ffffff; color: #333; }
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
            @page { size: A4; margin: 15mm; }
        }
        .header-box { border-bottom: 4px double #333; margin-bottom: 25px; padding-bottom: 10px; }
        .chart-container { position: relative; height: 250px; width: 100%; margin-bottom: 20px; }
        .info-box-custom { border-radius: 10px; padding: 15px; color: white; margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print();">

<div class="container">
    <div class="header-box text-center">
        <h4 class="mb-0"><b>YAYASAN PENDIDIKAN METHODIST BINJAI</b></h4>
        <h3 class="mb-1"><b>STMIK METHODIST BINJAI</b></h3>
        <p class="mb-0">Laporan Strategis Penerimaan Mahasiswa Baru Tahun Akademik 2026/2027</p>
    </div>

    <div class="row">
        <div class="col-4">
            <div class="info-box-custom bg-primary text-center">
                <h3><?php echo $total_mhs; ?></h3>
                <span>Total Pendaftar</span>
            </div>
        </div>
        <div class="col-4">
            <div class="info-box-custom bg-success text-center">
                <h3>150</h3>
                <span>Target Capaian</span>
            </div>
        </div>
        <div class="col-4">
            <div class="info-box-custom bg-info text-center">
                <h3><?php echo round(($total_mhs/150)*100, 1); ?>%</h3>
                <span>Persentase Target</span>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-6">
            <div class="card card-outline card-info">
                <div class="card-header text-center"><b>Komposisi Jenis Kelamin</b></div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="chartJK"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card card-outline card-danger">
                <div class="card-header text-center"><b>Sebaran Program Studi</b></div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="chartProdi"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-6">
            <p><b>Zonasi Asal Wilayah:</b></p>
            <table class="table table-bordered table-sm table-striped">
                <thead class="bg-light"><tr><th>Wilayah</th><th class="text-center">Jumlah</th></tr></thead>
                <tbody>
                    <?php 
                    $q_wil = mysqli_query($conn, "SELECT wilayah_asal, COUNT(*) as total FROM mahasiswa GROUP BY wilayah_asal ORDER BY total DESC LIMIT 5");
                    while($rw = mysqli_fetch_array($q_wil)){
                        echo "<tr><td>".$rw['wilayah_asal']."</td><td class='text-center'>".$rw['total']."</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="col-6">
            <p><b>Top 5 Sekolah Pengirim:</b></p>
            <table class="table table-bordered table-sm table-striped">
                <thead class="bg-light"><tr><th>Sekolah</th><th class="text-center">Jumlah</th></tr></thead>
                <tbody>
                    <?php 
                    $q_sek = mysqli_query($conn, "SELECT sekolah_asal, COUNT(*) as total FROM mahasiswa GROUP BY sekolah_asal ORDER BY total DESC LIMIT 5");
                    while($rs = mysqli_fetch_array($q_sek)){
                        echo "<tr><td>".$rs['sekolah_asal']."</td><td class='text-center'>".$rs['total']."</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Binjai, <?php echo date('d F Y'); ?><br>Pimpinan STMIK,</p>
            <br><br><br>
            <p><b>__________________________</b></p>
        </div>
    </div>
</div>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/chart.js/Chart.min.js"></script>
<script>
    $(function () {
        // Chart JK
        new Chart($('#chartJK').get(0).getContext('2d'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($jk_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($jk_data); ?>,
                    backgroundColor : ['#007bff', '#e83e8c']
                }]
            },
            options: { maintainAspectRatio: false, responsive: true }
        });

        // Chart Prodi
        new Chart($('#chartProdi').get(0).getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($prodi_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($prodi_data); ?>,
                    backgroundColor : ['#6610f2', '#20c997', '#ffc107', '#fd7e14']
                }]
            },
            options: { maintainAspectRatio: false, responsive: true }
        });
    });
</script>
</body>
</html>
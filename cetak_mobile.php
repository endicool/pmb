<?php 
include 'session.php';
include 'config/config.php';

// 1. DATA GENDER
$jk_labels = []; $jk_data = [];
$q_jk = mysqli_query($conn, "SELECT jenis_kelamin, COUNT(*) as total FROM mahasiswa GROUP BY jenis_kelamin");
while($rjk = mysqli_fetch_array($q_jk)){
    $jk_labels[] = $rjk['jenis_kelamin']; $jk_data[] = $rjk['total'];
}

// 2. DATA PRODI
$prodi_labels = []; $prodi_data = [];
$q_pr = mysqli_query($conn, "SELECT prodi, COUNT(*) as total FROM mahasiswa GROUP BY prodi");
while($rpr = mysqli_fetch_array($q_pr)){
    $prodi_labels[] = $rpr['prodi']; $prodi_data[] = $rpr['total'];
}

// 3. RINGKASAN UMUM
$total_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa"));
$target = 500;
$persen_target = round(($total_mhs / $target) * 100, 1);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan_Mobile_<?php echo date('d_m_Y'); ?></title>
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <style>
        body { background: #1a1a2e; color: #fff; padding: 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .info-card-main { 
            background: linear-gradient(135deg, #0f3460, #e94560); 
            border-radius: 20px; padding: 25px; margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            text-align: center;
        }
        .stat-circle {
            width: 100px; height: 100px; border: 5px solid rgba(255,255,255,0.2);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 32px; font-weight: bold; margin: 0 auto 15px; background: rgba(255,255,255,0.1);
        }
        .card-custom { background: #16213e; border: none; border-radius: 15px; margin-bottom: 15px; }
        .card-custom .card-header { border-bottom: 1px solid #0f3460; font-weight: bold; }
        .chart-box { height: 220px; position: relative; }
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .card-custom { border: 1px solid #ddd; }
            .info-card-main { -webkit-print-color-adjust: exact; background: #007bff !important; color: #fff !important; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="text-center mb-4">
        <h4 class="font-weight-bold mb-0 text-white">INFOGRAFIS PMB 2026</h4>
        <small class="text-muted">STMIK Methodist Binjai - Versi Mobile</small>
    </div>

    <div class="info-card-main">
        <div class="stat-circle"><?php echo $total_mhs; ?></div>
        <h5 class="mb-1">Total Calon Mahasiswa</h5>
        <div class="progress progress-xs mb-2" style="background: rgba(255,255,255,0.2);">
            <div class="progress-bar bg-white" style="width: <?php echo $persen_target; ?>%"></div>
        </div>
        <small><?php echo $persen_target; ?>% dari Target <?php echo $target; ?></small>
    </div>

    <div class="card card-custom">
        <div class="card-header text-info text-center"><i class="fas fa-venus-mars mr-2"></i>Komposisi Gender</div>
        <div class="card-body p-2">
            <div class="chart-box">
                <canvas id="chartJK"></canvas>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header text-warning text-center"><i class="fas fa-graduation-cap mr-2"></i>Sebaran Prodi</div>
        <div class="card-body p-2">
            <div class="chart-box">
                <canvas id="chartProdi"></canvas>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header text-success text-center">Top Asal Wilayah</div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush" style="background: transparent;">
                <?php 
                $q_wil = mysqli_query($conn, "SELECT wilayah_asal, COUNT(*) as total FROM mahasiswa GROUP BY wilayah_asal ORDER BY total DESC LIMIT 3");
                while($rw = mysqli_fetch_array($q_wil)){ ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center" style="background: transparent; border-color: #0f3460; color: #fff;">
                        <?php echo $rw['wilayah_asal']; ?>
                        <span class="badge badge-info badge-pill"><?php echo $rw['total']; ?></span>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>

    <footer class="text-center mt-4 pb-4">
        <small class="text-muted">Dicetak pada: <?php echo date('d/m/Y H:i'); ?></small>
    </footer>

    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <script src="assets/plugins/chart.js/Chart.min.js"></script>
    <script>
        $(function () {
            var options = { maintainAspectRatio: false, responsive: true, legend: { labels: { fontColor: "#fff" } } };

            // Chart Gender
            new Chart($('#chartJK').get(0).getContext('2d'), {
                type: 'pie',
                data: {
                    labels: <?php echo json_encode($jk_labels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($jk_data); ?>,
                        backgroundColor : ['#4e73df', '#f66d9b']
                    }]
                },
                options: options
            });

            // Chart Prodi
            new Chart($('#chartProdi').get(0).getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($prodi_labels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($prodi_data); ?>,
                        backgroundColor : ['#1cc88a', '#f6c23e', '#36b9cc', '#e74a3b']
                    }]
                },
                options: options
            });
        });
    </script>
</body>
</html>
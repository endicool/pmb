<?php
include 'config/config.php'; // Pastikan jalur file config benar

// Tangkap nomor pendaftaran dari QR Code (URL)
$no_pendaftaran = isset($_GET['no']) ? escape($_GET['no']) : '';

$data = null;
if ($no_pendaftaran != '') {
    // Cari data mahasiswa berdasarkan nomor pendaftaran
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE no_pendaftaran = '$no_pendaftaran'");
    $data = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Mahasiswa - STMIK Methodist Binjai</title>
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/dist/css/adminlte.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .verify-container { max-width: 500px; margin: 50px auto; padding: 20px; }
        .card-profile { border-top: 5px solid #003366; }
        .status-badge { font-size: 1.2rem; padding: 10px; border-radius: 50px; display: block; text-align: center; font-weight: bold; }
        .img-verification { width: 120px; height: 120px; object-fit: cover; border: 3px solid #003366; }
    </style>
</head>
<body>

<div class="verify-container">
    <div class="text-center mb-4">
        <h4 class="font-weight-bold text-dark">SISTEM VERIFIKASI PMB</h4>
        <p class="text-muted">STMIK Methodist Binjai</p>
    </div>

    <?php if ($data): ?>
        <div class="card card-primary card-outline card-profile shadow">
            <div class="card-body box-profile text-center">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle img-verification" 
                         src="assets/uploads/<?php echo ($data['foto'] != '') ? $data['foto'] : 'default.png'; ?>" 
                         alt="Foto Mahasiswa">
                </div>

                <h3 class="profile-username text-center mt-3"><?php echo strtoupper($data['nama_mhs']); ?></h3>
                <p class="text-muted text-center"><?php echo $data['no_pendaftaran']; ?></p>

                <ul class="list-group list-group-unbordered mb-3 text-left">
                    <li class="list-group-item">
                        <b>Program Studi</b> <span class="float-right text-primary font-weight-bold"><?php echo $data['prodi']; ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Asal Sekolah</b> <span class="float-right"><?php echo $data['sekolah_asal']; ?></span>
                    </li>
                    <li class="list-group-item text-center bg-light">
                        <small class="text-muted">Status Pendaftaran Saat Ini:</small>
                        <?php 
                            if ($data['status_pendaftaran'] == 'terdaftar') {
                                echo '<span class="status-badge bg-success text-white mt-2"><i class="fas fa-check-circle mr-2"></i> TERVERIFIKASI</span>';
                            } elseif ($data['status_pendaftaran'] == 'ditolak' || $data['status_pendaftaran'] == 'mengundurkan diri') {
                                echo '<span class="status-badge bg-danger text-white mt-2"><i class="fas fa-times-circle mr-2"></i> '.strtoupper($data['status_pendaftaran']).'</span>';
                            } else {
                                echo '<span class="status-badge bg-warning text-dark mt-2"><i class="fas fa-clock mr-2"></i> PENDING</span>';
                            }
                        ?>
                    </li>
                </ul>
                
                <p class="text-xs text-muted">Diverifikasi pada: <?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="login.php" class="text-sm"><i class="fas fa-arrow-left"></i> Kembali ke Sistem</a>
        </div>

    <?php else: ?>
        <div class="alert alert-danger shadow text-center">
            <h5><i class="icon fas fa-ban"></i> Data Tidak Valid!</h5>
            Maaf, nomor pendaftaran tidak ditemukan dalam sistem kami atau QR Code sudah tidak berlaku.
        </div>
        <div class="text-center">
            <a href="index.php" class="btn btn-primary">Kembali</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
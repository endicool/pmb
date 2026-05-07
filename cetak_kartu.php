<?php
include 'session.php';
include 'config/config.php';

$id = escape($_GET['id']);
$sql = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_assoc($sql);

if (!$d) { echo "Data tidak ditemukan!"; exit; }

// Link verifikasi online
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$link_verifikasi = $protocol . $_SERVER['HTTP_HOST'] . "/pmb-methodist/verifikasi_mhs.php?no=" . $d['no_pendaftaran'];

// QR Code API - Ukuran disesuaikan agar tidak memakan tempat
$qr_code_url = "https://quickchart.io/qr?text=" . urlencode($link_verifikasi) . "&size=80";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu - <?php echo $d['nama_mhs']; ?></title>
    <style>
        /* Ukuran KTP Standar */
        @page { size: 85.6mm 53.9mm; margin: 0; }
        
        body { margin: 0; padding: 0; font-family: 'Arial', sans-serif; }

        .card-canvas {
            width: 85.6mm;
            height: 53.9mm;
            background: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
            border: 0.1mm solid #eee;
            box-sizing: border-box;
        }

        .header {
            background: #003366;
            color: white;
            padding: 5px;
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .main-body {
            display: flex;
            padding: 6px;
            flex: 1;
            align-items: flex-start;
        }

        /* FOTO */
        .photo-area { width: 22mm; text-align: center; }
        .photo-area img {
            width: 20mm;
            height: 26mm;
            object-fit: cover;
            border: 1px solid #003366;
            border-radius: 2px;
        }

        /* INFO DATA */
        .info-area {
            flex: 1;
            padding: 0 5px;
        }
        .info-area table { width: 100%; border-collapse: collapse; }
        .info-area td { 
            vertical-align: top; 
            padding: 2px 0; 
            font-size: 7.5pt; 
            /* Mencegah teks tergulung */
            white-space: nowrap; 
        }
        
        /* Lebar label dipersempit agar nilai prodi punya banyak ruang */
        .label { width: 50px; font-weight: bold; color: #555; font-size: 6.5pt; }
        .dots { width: 8px; }
        .value { font-weight: bold; color: #000; }

        /* QR CODE AREA - Dibuat terpisah di kanan agar tidak menabrak teks */
        .qr-area {
            width: 18mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .qr-area img { width: 16mm; height: 16mm; border: 1px solid #f0f0f0; padding: 2px; }
        .qr-area p { font-size: 5pt; margin-top: 3px; color: #888; text-align: center; }

        .footer {
            background: #f1f1f1;
            padding: 3px;
            text-align: center;
            font-size: 6pt;
            color: #003366;
            font-weight: bold;
            border-top: 1px solid #ddd;
        }

        @media print {
            .no-print { display: none !important; }
            .card-canvas { border: none; }
        }
    </style>
</head>
<body>

    <div class="card-canvas">
        <div class="header">STMIK Methodist Binjai - Kartu PMB</div>

        <div class="main-body">
            <div class="photo-area">
                <img src="assets/uploads/<?php echo ($d['foto'] != '') ? $d['foto'] : 'default.png'; ?>" alt="Foto">
            </div>

            <div class="info-area">
                <table>
                    <tr>
                        <td class="label">NO. DAFTAR</td>
                        <td class="dots">:</td>
                        <td class="value"><?php echo $d['no_pendaftaran']; ?></td>
                    </tr>
                    <tr>
                        <td class="label">NAMA</td>
                        <td class="dots">:</td>
                        <td class="value" style="font-size: 7pt;"><?php echo strtoupper($d['nama_mhs']); ?></td>
                    </tr>
                    <tr>
                        <td class="label">PRODI</td>
                        <td class="dots">:</td>
                        <td class="value"><?php echo $d['prodi']; ?></td>
                    </tr>
                    <tr>
                        <td class="label">SEKOLAH</td>
                        <td class="dots">:</td>
                        <td class="value" style="font-size: 6.5pt;"><?php echo $d['sekolah_asal']; ?></td>
                    </tr>
                </table>
            </div>

            <div class="qr-area">
                <img src="<?php echo $qr_code_url; ?>" alt="QR">
                <p>SCAN UNTUK<br>VERIFIKASI</p>
            </div>
        </div>

        <div class="footer">
            Digital ID Card - PMB T.A 2026/2027
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
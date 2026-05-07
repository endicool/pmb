<?php
include 'session.php';
include 'config/config.php';

$id = escape($_GET['id']);

// Ambil data mahasiswa dan gabungkan dengan data operator/user
$query = "SELECT m.*, u.nama_lengkap as nama_operator, u.role as role_operator 
          FROM mahasiswa m 
          LEFT JOIN users u ON m.id_operator = u.id_user 
          WHERE m.id = '$id'";
$sql = mysqli_query($conn, $query);
$d = mysqli_fetch_assoc($sql);

if (!$d) { echo "Data tidak ditemukan!"; exit; }

// Logika Penentuan Nama Panitia di Tanda Tangan
// Jika role operator adalah 'admin', maka dikosongkan (titik-titik)
// Jika role adalah 'operator', maka munculkan nama lengkapnya
$nama_panitia = "..........................";
if ($_SESSION['role'] == 'operator') {
    $nama_panitia = strtoupper($_SESSION['nama_lengkap']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tanda Jadi - <?php echo $d['nama_mhs']; ?></title>
    <style>
        /* Pengaturan Ukuran Kertas A4 */
        @page {
            size: A4;
            margin: 20mm;
        }

        body { 
            font-family: "Times New Roman", Times, serif; 
            font-size: 12pt; 
            line-height: 1.5; 
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .paper {
            background-color: white;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 10mm auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .kop-surat { 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
        }

        .logo-kop { width: 80px; height: auto; margin-right: 20px; }
        .text-kop { text-align: center; flex-grow: 1; }
        .text-kop h2 { margin: 0; font-size: 16pt; text-transform: uppercase; }
        .text-kop p { margin: 2px 0; font-size: 10pt; }

        .judul-surat { text-align: center; text-decoration: underline; font-weight: bold; font-size: 14pt; margin-bottom: 5px; }
        .nomor-surat { text-align: center; margin-bottom: 30px; font-size: 11pt; }

        .isi-surat { margin-bottom: 20px; text-align: justify; }
        
       .tabel-data { 
        width: 100%; 
        border-collapse: collapse; 
        table-layout: fixed; /* WAJIB: Agar kolom tidak melar ke samping */
        margin-bottom: 20px;
    }
    .tabel-data td { 
        padding: 4px 0; 
        vertical-align: top; 
        font-size: 12pt;
        /* Memaksa teks panjang (seperti alamat) turun ke bawah */
        word-wrap: break-word; 
        overflow-wrap: break-word;
        white-space: normal; 
    }
    /* Atur proporsi lebar kolom */
    .tabel-data td:first-child { width: 150px; } 
    .tabel-data td:nth-child(2) { width: 20px; }
        .ttd-container { width: 100%; margin-top: 40px; }
        .ttd-table { width: 100%; text-align: center; table-layout: fixed; }
        .ttd-table td { vertical-align: top; padding-top: 10px; }
        .space-ttd { height: 80px; }
        .nama-ttd { font-weight: bold; text-decoration: underline; } 
    </style>
    <script>
    // Perintah untuk langsung membuka jendela print saat halaman selesai dimuat
    window.onload = function() {
        window.print();
    };
</script>
</head>
<body>

   
    <div>
        <div class="kop-surat">
            <img src="assets/img/logo.png" class="logo-kop" alt="Logo">
            <div class="text-kop">
                <h2>STMIK METHODIST BINJAI</h2>
                <p>Jl. Jend. Gatot Subroto No. 123, Kota Binjai, Sumatera Utara</p>
                <p>Email: info@stmikmethodistbinjai.ac.id | Website: www.stmikmethodistbinjai.ac.id</p>
            </div>
        </div>

        <div class="judul-surat">SURAT TANDA JADI PENDAFTARAN</div>
        <div class="nomor-surat">Nomor: <?php echo $d['no_pendaftaran']; ?>/PMB/<?php echo date('Y'); ?></div>

        <div class="isi-surat">
            Panitia Penerimaan Mahasiswa Baru (PMB) STMIK Methodist Binjai menyatakan bahwa calon mahasiswa di bawah ini telah melakukan pendaftaran secara resmi:
        </div>

        <table class="tabel-data">
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><strong><?php echo strtoupper($d['nama_mhs']); ?></strong></td>
            </tr>
            <tr>
                <td>No. Pendaftaran</td>
                <td>:</td>
                <td><?php echo $d['no_pendaftaran']; ?></td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>:</td>
                <td><?php echo $d['prodi']; ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>:</td>
                <td><?php echo $d['sekolah_asal']; ?> (Lulus: <?php echo $d['tahun_lulus']; ?>)</td>
            </tr>
            <tr>
                <td>Alamat Rumah</td>
                <td>:</td>
                <td><?php echo $d['alamat_rumah']; ?></td>
            </tr>
            <tr>
                <td>Kontak / WA</td>
                <td>:</td>
                <td><?php echo $d['telp_mhs']; ?></td>
            </tr>
        </table>

        <div class="isi-surat">
            Demikian surat tanda jadi ini diterbitkan untuk dipergunakan dalam proses administrasi selanjutnya. Calon mahasiswa diwajibkan mengikuti instruksi panitia terkait kelengkapan berkas fisik.
        </div>

        <div class="ttd-container">
            <p style="text-align: right; margin-right: 50px;">Binjai, <?php echo date('d F Y'); ?></p>
            <table class="ttd-table">
                <tr>
                    <td>
                        <p>Calon Mahasiswa,</p>
                        <div class="space-ttd"></div>
                        <p class="nama-ttd">( <?php echo strtoupper($d['nama_mhs']); ?> )</p>
                    </td>
                    <td>
                        <p>Orang Tua / Wali,</p>
                        <div class="space-ttd"></div>
                        <p class="nama-ttd">( <?php echo (!empty($d['nama_wali'])) ? strtoupper($d['nama_wali']) : ".........................."; ?> )</p>
                    </td>
                    <td>
                        <p>Panitia PMB,</p>
                        <div class="space-ttd"></div>
                        <p class="nama-ttd">( <?php echo $nama_panitia; ?> )</p>
                    </td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 60px; font-size: 8pt; color: #777; font-style: italic;">
            * Dokumen ini sah dan dicetak melalui Sistem Informasi PMB STMIK Methodist Binjai.<br>
            * Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?> oleh <?php echo $_SESSION['username']; ?>.
        </div>
    </div>

</body>
</html>
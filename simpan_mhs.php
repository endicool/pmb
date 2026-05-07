<?php
session_start();
// Pastikan hanya yang sudah login yang bisa simpan data
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

include 'config/config.php';

// ... kode include dan ambil data post lainnya ...
// --- LOGIKA FOTO (WEBCAM + UPLOAD FILE) ---
$foto_nama_db = ""; // Default jika tidak ada foto
$folderPath = "assets/uploads/";

// A. JIKA FOTO DARI WEBCAM (BASE64)
if (!empty($_POST['foto_base64'])) {
    $data_foto = $_POST['foto_base64'];
    $image_parts = explode(";base64,", $data_foto);
    $image_base64 = base64_decode($image_parts[1]);
    
    $fileName = $no_pendaftaran . "_" . time() . ".jpg";
    $file = $folderPath . $fileName;
    
    if (file_put_contents($file, $image_base64)) {
        $foto_nama_db = $fileName;
    }
} 
// B. JIKA FOTO DARI UPLOAD FILE MANUAL
elseif (!empty($_FILES['foto_file']['name'])) {
    $file_name = $_FILES['foto_file']['name'];
    $file_tmp  = $_FILES['foto_file']['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $extensions = array("jpeg", "jpg", "png");

    if (in_array($file_ext, $extensions) === true) {
        $newFileName = $no_pendaftaran . "_" . time() . "." . $file_ext;
        if (move_uploaded_file($file_tmp, $folderPath . $newFileName)) {
            $foto_nama_db = $newFileName;
        }
    }
}
// --- END LOGIKA FOTO ---

// Ambil data dari form dan amankan dengan fungsi escape (mencegah SQL Injection)
$no_pendaftaran    = escape($_POST['no_pendaftaran']);
$tgl_pendaftaran   = escape($_POST['tgl_pendaftaran']);
$nama_mhs          = escape($_POST['nama_mhs']);
$tempat_lahir      = escape($_POST['tempat_lahir']);
$tgl_lahir         = escape($_POST['tgl_lahir']);
$jenis_kelamin     = escape($_POST['jenis_kelamin']);
$sekolah_asal      = escape($_POST['sekolah_asal']);
$wilayah_asal      = escape($_POST['wilayah_asal']);
$telp_mhs          = escape($_POST['telp_mhs']);
$nama_ibu          = escape($_POST['nama_ibu']);
$nama_wali         = escape($_POST['nama_wali']);
$hub_wali          = escape($_POST['hub_wali']);
$telp_wali         = escape($_POST['telp_wali']);
$prodi             = escape($_POST['prodi']);
$rekomendasi_dari  = escape($_POST['rekomendasi_dari']);
$ket_rekomendasi   = escape($_POST['ket_rekomendasi']);
$no_kontak_rekom   = escape($_POST['no_kontak_rekom']);
$status_pendaftaran = escape($_POST['status_pendaftaran']);
$alamat_rumah = escape($_POST['alamat_rumah']);
$tahun_lulus  = escape($_POST['tahun_lulus']);
$id_operator  = $_SESSION['id_user']; // Mengambil ID orang yang login

// Query SQL untuk menyimpan data
$query = "INSERT INTO mahasiswa (
            no_pendaftaran, 
            tgl_pendaftaran, 
            nama_mhs, 
            tempat_lahir, 
            tgl_lahir, 
            jenis_kelamin, 
            telp_mhs, 
            alamat_rumah,
            sekolah_asal, 
            tahun_lulus,
            wilayah_asal, 
            nama_ibu, 
            nama_wali, 
            hub_wali, 
            telp_wali, 
            prodi, 
            rekomendasi_dari, 
            foto,
            ket_rekomendasi, 
            no_kontak_rekom, 
            status_pendaftaran, 
            id_operator
          ) VALUES (
            '$no_pendaftaran', 
            '$tgl_pendaftaran', 
            '$nama_mhs', 
            '$tempat_lahir', 
            '$tgl_lahir', 
            '$jenis_kelamin', 
            '$telp_mhs', 
            '$alamat_rumah',
            '$sekolah_asal', 
            '$tahun_lulus',
            '$wilayah_asal', 
            '$nama_ibu', 
            '$nama_wali', 
            '$hub_wali', 
            '$telp_wali', 
            '$prodi', 
            '$rekomendasi_dari', 
            '$foto_nama_db',
            '$ket_rekomendasi', 
            '$no_kontak_rekom', 
            '$status_pendaftaran', 
            '$id_operator'
          )";

if (mysqli_query($conn, $query)) {
    // Redirect ke halaman profil atau list dengan sukses
    header("Location: mahasiswa_list.php?msg=success");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>


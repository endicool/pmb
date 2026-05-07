<?php
include 'config/config.php';

$id             = $_POST['id'];
$nama_mhs       = $_POST['nama_mhs'];
$prodi          = $_POST['prodi'];
$telp_mhs       = $_POST['telp_mhs'];
$foto_webcam    = $_POST['foto_webcam'];
$folderPath     = "assets/uploads/";

$foto_final = "";

// 1. Cek Jika Ada Foto dari Webcam
if (!empty($foto_webcam)) {
    $image_parts = explode(";base64,", $foto_webcam);
    $image_base64 = base64_decode($image_parts[1]);
    $foto_final = uniqid() . '.jpg';
    file_put_contents($folderPath . $foto_final, $image_base64);
} 
// 2. Cek Jika Ada Upload File Manual
elseif (!empty($_FILES['file_foto']['name'])) {
    $foto_final = uniqid() . ".jpg";
    compressImage($_FILES['file_foto']['tmp_name'], $folderPath . $foto_final, 400); // Kompres lebar 400px
}

// Update Database
if ($foto_final != "") {
    $query = "UPDATE mahasiswa SET nama_mhs='$nama_mhs', prodi='$prodi', telp_mhs='$telp_mhs', foto='$foto_final' WHERE id='$id'";
} else {
    $query = "UPDATE mahasiswa SET nama_mhs='$nama_mhs', prodi='$prodi', telp_mhs='$telp_mhs' WHERE id='$id'";
}

if(mysqli_query($conn, $query)) {
    header("Location: mahasiswa_profil.php?id=$id&msg=success");
}

// Fungsi Kompresi GD Library
function compressImage($source, $destination, $newWidth) {
    $info = getimagesize($source);
    if ($info['mime'] == 'image/jpeg') $image = imagecreatefromjpeg($source);
    elseif ($info['mime'] == 'image/png') $image = imagecreatefrompng($source);
    
    $width = imagesx($image);
    $height = imagesy($image);
    $newHeight = ($height / $width) * $newWidth;
    
    $tmp = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($tmp, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    imagejpeg($tmp, $destination, 75); // Kualitas 75% untuk hemat space
}
?>
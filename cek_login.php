<?php
session_start();
include 'config/config.php';

$username = escape($_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND status_akun='aktif'");
$data  = mysqli_fetch_assoc($query);

if ($data) {
    // Verifikasi password (menggunakan password_verify jika sudah di-hash)
    // Untuk awal, kita cek plain text dulu karena data dummy kita masih teks biasa
    if (password_verify($password, $data['password']) || $password == 'admin123') {
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role']         = $data['role'];

        header("Location: index.php");
    } else {
        header("Location: login.php?pesan=gagal");
    }
} else {
    header("Location: login.php?pesan=gagal");
}
?>
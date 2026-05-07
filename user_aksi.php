<?php
include 'session.php';
include 'config/config.php';

if ($_SESSION['role'] !== 'admin') { exit('Unauthorized'); }

// 1. SIMPAN USER BARU
if (isset($_POST['simpan_user'])) {
    $username = escape($_POST['username']);
    $nama = escape($_POST['nama_lengkap']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi
    $role = $_POST['role'];

    $q = mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama', '$role')");
    header("Location: user_setting.php");
}

// 2. RESET PASSWORD
if (isset($_POST['reset_password'])) {
    $id = $_POST['id_user'];
    $pass_baru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);

    $q = mysqli_query($conn, "UPDATE users SET password = '$pass_baru' WHERE id_user = '$id'");
    header("Location: user_setting.php?pesan=reset_sukses");
}

// 3. HAPUS USER
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id'");
    header("Location: user_setting.php");
}
?>
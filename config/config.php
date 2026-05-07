<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pmb_methodist";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi bantu untuk menghindari SQL Injection sederhana
function escape($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}
?>
<?php
include 'session.php';
include 'config/config.php';

$id     = escape($_GET['id']);
$status = escape($_GET['status']);

$query  = mysqli_query($conn, "UPDATE mahasiswa SET status_pendaftaran='$status' WHERE id='$id'");

if ($query) {
    header("Location: mahasiswa_list.php?pesan=update_sukses");
} else {
    echo "Gagal update status";
}
?>
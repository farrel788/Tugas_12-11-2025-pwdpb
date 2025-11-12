<?php
include 'koneksi.php';

$kode = $_GET['kode'];
mysqli_query($koneksi, "DELETE FROM barang WHERE kode_brg='$kode'");

header("Location: lihat_data.php");
exit;
?>
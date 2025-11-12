<?php
include 'koneksi.php';

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$query = "UPDATE barang SET nama_brg='$nama', harga_brg='$harga' WHERE kode_brg='$kode'";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil diupdate!<br>";
    echo "<a href='lihat_data.php'>Kembali</a>";
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>
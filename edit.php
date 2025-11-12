<?php
include 'koneksi.php';
$kode = $_GET['kode'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_brg='$kode'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Data Barang</h2>
<form method="post" action="proses_edit.php">
    <input type="hidden" name="kode_brg" value="<?php echo $row['kode_brg']; ?>">

    <label>Nama Barang:</label><br>
    <input type="text" name="nama_brg" value="<?php echo $row['nama_brg']; ?>"><br><br>

    <label>Harga Barang:</label><br>
    <input type="number" name="harga_brg" value="<?php echo $row['harga_brg']; ?>"><br><br>

    <input type="submit" value="Update">
</form>
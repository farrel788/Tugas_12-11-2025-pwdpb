<!DOCTYPE html>
<html>
<head>
    <title>Simpan Data Barang</title>
</head>
<body>

<?php
include 'koneksi.php';

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$query = "INSERT INTO barang VALUES('$kode', '$nama', '$harga')";
if (mysqli_query($koneksi, $query)) {
    echo "<p align='center'>Data berhasil disimpan!</p>";
} else {
    echo "<p align='center'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</p>";
}
?>

<br>
<table width="50%" border="1" align="center" cellpadding="3" cellspacing="0">
    <tr>
        <td colspan="3" align="center" bgcolor="#CCFF66"><b>DATA BARANG</b></td>
    </tr>
    <tr bgcolor="#F0F0F0">
        <td align="center">Kode Barang</td>
        <td align="center">Nama Barang</td>
        <td align="center">Harga Barang</td>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM barang");
while ($data = mysqli_fetch_array($query)) {
    echo "<tr>
            <td align='center'>$data[kode_brg]</td>
            <td>$data[nama_brg]</td>
            <td align='right'>Rp " . number_format($data['harga_brg'], 0, ',', '.') . "</td>
          </tr>";
}
?>
</table>

<p align="center">
    <a href="form_input.php">+ Add Barang</a> |
    <a href="lihat_data.php">+ View Barang</a>
</p>

</body>
</html>

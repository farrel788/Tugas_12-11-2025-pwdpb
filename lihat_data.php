<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>
<h2 align="center">DATA BARANG</h2>

<form method="get" align="center">
    <input type="text" name="cari" placeholder="Cari nama barang...">
    <input type="submit" value="Cari">
</form>
<br>

<table width="70%" border="1" align="center" cellpadding="5" cellspacing="0">
    <tr bgcolor="#CCFF66">
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga Barang</th>
        <th>Aksi</th>
    </tr>

<?php
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $sql = "SELECT * FROM barang WHERE nama_brg LIKE '%$cari%'";
} else {
    $sql = "SELECT * FROM barang";
}
$result = mysqli_query($koneksi, $sql);
while ($data = mysqli_fetch_array($result)) {
    echo "<tr>
            <td align='center'>$data[kode_brg]</td>
            <td>$data[nama_brg]</td>
            <td align='right'>Rp " . number_format($data['harga_brg'], 0, ',', '.') . "</td>
            <td align='center'>
                <a href='edit.php?kode=$data[kode_brg]'>Edit</a> |
                <a href='hapus.php?kode=$data[kode_brg]'>Hapus</a>
            </td>
          </tr>";
}
?>
</table>
<p align="center"><a href="form_input.php">+ Tambah Barang</a></p>
</body>
</html>
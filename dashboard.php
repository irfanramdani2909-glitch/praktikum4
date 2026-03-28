<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}

// tambah data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "INSERT INTO data_barang VALUES('', '$nama', '$harga')");
}

// hapus data
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM data_barang WHERE id=".$_GET['hapus']);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
.bg-hydrangea-purple { background-color: #E6E6FA; }
.bg-hydrangea-green { background-color: #F0FFF0; }
.text-hydrangea-purple { color: #9370DB; }

body {
    font-family: Arial;
    padding: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td, th {
    border: 1px solid #9370DB;
    padding: 8px;
}
</style>
</head>
<body class="bg-hydrangea-green">

<h2 class="text-hydrangea-purple">Dashboard</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama Barang">
    <input type="number" name="harga" placeholder="jumlah donasi">
    <button name="tambah">Tambah</button>
</form>

<br>

<table>
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>total donasi</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM data_barang");
$no = 1;
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_barang'] ?></td>
    <td><?= $d['harga'] ?></td>
    <td>
        <a href="?hapus=<?= $d['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
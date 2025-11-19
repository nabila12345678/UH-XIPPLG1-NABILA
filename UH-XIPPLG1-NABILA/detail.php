<?php
include "koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM tbl_Nabila WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Data</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Detail Data Dosen</h2>

<table class="table table-bordered w-50">
    <tr><th>ID</th><td><?= $row['id']; ?></td></tr>
    <tr><th>Nama</th><td><?= $row['nama']; ?></td></tr>
    <tr><th>NIDN</th><td><?= $row['nidn']; ?></td></tr>
    <tr><th>Prodi</th><td><?= $row['prodi']; ?></td></tr>
    <tr><th>Email</th><td><?= $row['email']; ?></td></tr>
    <tr><th>Telepon</th><td><?= $row['telepon']; ?></td></tr>
    <tr><th>Alamat</th><td><?= $row['alamat']; ?></td></tr>
</table>

<a href="index.php" class="btn btn-secondary">Kembali</a>

</body>
</html>

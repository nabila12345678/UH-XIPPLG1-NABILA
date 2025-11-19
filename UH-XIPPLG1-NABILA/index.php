<?php 
include "koneksi.php";

$cari = "";
if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $query = "SELECT * FROM tbl_Nabila 
              WHERE nama LIKE '%$cari%' 
              OR nidn LIKE '%$cari%' 
              OR prodi LIKE '%$cari%'";
} else {
    $query = "SELECT * FROM tbl_Nabila";
}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Data Dosen</h2>

<form method="GET" class="mb-3">
    <input type="text" name="cari" class="form-control w-25 d-inline" placeholder="Cari data..." value="<?= $cari ?>">
    <button class="btn btn-primary">Cari</button>
</form>

<a href="tambah.php" class="btn btn-success mb-3">Tambah Data</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIDN</th>
        <th>Prodi</th>
        <th>Email</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['nidn']; ?></td>
        <td><?= $row['prodi']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['telepon']; ?></td>
        <td>
            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>

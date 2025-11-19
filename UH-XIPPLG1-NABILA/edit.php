<?php
include "koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM tbl_Nabila WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Edit Data Dosen</h2>

<form method="POST">
    <input type="text" name="nama" class="form-control mb-2" value="<?= $row['nama']; ?>" required>
    <input type="text" name="nidn" class="form-control mb-2" value="<?= $row['nidn']; ?>" required>
    <input type="text" name="prodi" class="form-control mb-2" value="<?= $row['prodi']; ?>" required>
    <input type="email" name="email" class="form-control mb-2" value="<?= $row['email']; ?>" required>
    <input type="text" name="telepon" class="form-control mb-2" value="<?= $row['telepon']; ?>" required>
    <textarea name="alamat" class="form-control mb-2" required><?= $row['alamat']; ?></textarea>

    <button name="update" class="btn btn-warning">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $nidn = $_POST['nidn'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE tbl_Nabila SET 
        nama='$nama',
        nidn='$nidn',
        prodi='$prodi',
        email='$email',
        telepon='$telepon',
        alamat='$alamat'
        WHERE id=$id");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php';</script>";
}
?>

</body>
</html>

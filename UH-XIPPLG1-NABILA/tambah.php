<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Tambah Data Dosen</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama" class="form-control mb-2" required>
    <input type="text" name="nidn" placeholder="NIDN" class="form-control mb-2" required>
    <input type="text" name="prodi" placeholder="Prodi" class="form-control mb-2" required>
    <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
    <input type="text" name="telepon" placeholder="Telepon" class="form-control mb-2" required>
    <textarea name="alamat" placeholder="Alamat" class="form-control mb-2" required></textarea>

    <button name="simpan" class="btn btn-primary">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $nidn = $_POST['nidn'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO tbl_Nabila VALUES('', '$nama', '$nidn', '$prodi', '$email', '$telepon', '$alamat')");

    echo "<script>alert('Data berhasil disimpan'); window.location='index.php';</script>";
}
?>

</body>
</html>

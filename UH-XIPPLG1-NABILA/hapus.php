<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tbl_Nabila WHERE id=$id");

echo "<script>alert('Data berhasil dihapus'); window.location='index.php';</script>";
?>

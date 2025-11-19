<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "urs_XIPPLG1_Nabilaa"; // SUDAH DIGANTI

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

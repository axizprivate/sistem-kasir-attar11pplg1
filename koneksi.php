<?php
$host = "localhost";
$user = "petugas"; 
$password = "password_petugas";
$database = "kasir";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (mysqli_connect_errno()){
    die("Koneksi database GAGAL: " . mysqli_connect_error());
}
?>
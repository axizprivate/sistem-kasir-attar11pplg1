<?php
include 'koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    if ($username === 'administrator' && $password === 'password_admin') {
        $_SESSION['login_status'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'Administrator';
        header("location: beranda_admin.php"); 
        exit();

    } elseif ($username === 'petugas' && $password === 'password_petugas') {
        $_SESSION['login_status'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'Petugas';
        header("location: beranda_petugas.php"); 
        exit();
        
    } else {
        $_SESSION['error_message'] = "Username atau password salah.";
        header("location: index.html"); 
        exit();
    }
}
?>
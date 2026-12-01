<?php
// Memulai session untuk mengakses data login pengguna
session_start();
// Memeriksa status login pengguna dan mengarahkan ke halaman utama jika belum login
if(!isset($_SESSION['login'])) {

    header("location: ../index.php");
    exit();
}

?>
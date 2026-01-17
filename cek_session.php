<?php
session_start();
// Cek apakah variabel session status sudah login
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}
?>
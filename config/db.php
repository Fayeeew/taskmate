<?php
$host = "sql105.infinityfree.com"; // Ambil dari halaman MySQL Databases di InfinityFree
$user = "if0_42405019";                  // Username MySQL kamu
$pass = "taskmate32145";         // Password akun InfinityFree/cPanel kamu
$db   = "if0_42405019_taskmateDB";       

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

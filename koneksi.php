<?php
$host = "sql109.infinityfree.com";
$user = "if0_40853884";
$pass = "argapro123";
$db   = "if0_40853884_db_restoran";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Error: " . mysqli_connect_error());
}
?>
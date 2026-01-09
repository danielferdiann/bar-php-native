<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

// Cek koneksi database
if (!$koneksi) {
    die("Koneksi database terputus.");
}

if(isset($_POST['tipe_login'])){
    $tipe_login = $_POST['tipe_login'];

    // --- LOGIN PELANGGAN ---
    if($tipe_login == "pelanggan"){
        $nama = $_POST['nama_pelanggan'];
        $meja = $_POST['no_meja'];
        
        $_SESSION['status'] = "pelanggan_login";
        $_SESSION['nama_pelanggan'] = $nama;
        $_SESSION['no_meja'] = $meja;
        
        header("location:pelanggan.php");
        exit;
    }

    // --- LOGIN ADMIN ---
    else if($tipe_login == "admin"){
        $username = $_POST['username'];
        $password = md5($_POST['password']);

        // KEMBALI KE HURUF KECIL (sesuai database kamu)
        $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
        $result = mysqli_query($koneksi, $query);

        if(!$result){
            // Kalau masih error, dia akan bilang salahnya dimana
            die("Gagal Query: " . mysqli_error($koneksi));
        }

        $cek = mysqli_num_rows($result);

        if($cek > 0){
            $_SESSION['username'] = $username;
            $_SESSION['status'] = "login";
            header("location:index.php");
            exit;
        } else {
            header("location:login.php?pesan=gagal");
            exit;
        }
    }
} else {
    echo "Akses ditolak.";
}
?>
<?php

include("koneksi.php");

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];
$nama_admin = $_POST['nama_admin'];

if ($role == 'admin') {
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($data) > 0) {
        $data = mysqli_fetch_array($data);
        session_start();
        $_SESSION['id_admin'] = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];
        header("Location:index.php");
    } else {
        echo "<script>alert('❌ Login admin gagal'); window.location.assign('login.php');</script>";
    }
} else {
    $query = "SELECT * FROM anggota WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($data) > 0) {
        $data = mysqli_fetch_array($data);
        session_start();
        $_SESSION['id_anggota'] = $data['id_anggota'];
        $_SESSION['nama_anggota'] = $data['nama_anggota'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];
        header("Location:user.php");
    } else {

        echo " <script>alert('❌ Login User(anggota) gagal'); window.location.assign('login.php');</script>";
    }
}
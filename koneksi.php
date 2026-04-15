<?php

$server = "localhost";
$root = "root";
$pass = "";
$db = "ukkbian";

$koneksi = mysqli_connect($server, $root, $pass, $db);

if (!$koneksi) {
    die("koneksi Gagal :" . mysqli_connect_error());
}

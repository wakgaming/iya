<?php
include ("koneksi.php");

$judul_buku=$_POST['judul_buku'];
$pengarang=$_POST['pengarang'];
$penerbit=$_POST['penerbit'];
$tahun_terbit=$_POST['tahun_terbit'];
$stock=$_POST['stock'];

$sql ="INSERT INTO buku (judul_buku,pengarang,penerbit,tahun_terbit,stock,status) VALUES ('$judul_buku','$pengarang','$penerbit','$tahun_terbit','$stock','Tersedia')";
mysqli_query($koneksi, $sql) or die("gagal tambah buku");
header('location:buku.php');
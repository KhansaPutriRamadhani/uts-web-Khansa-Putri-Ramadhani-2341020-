<?php
session_start();

if(!isset($_SESSION['keranjang'])){
    $_SESSION['keranjang'] = [];
}

$nama = $_GET['nama'];
$harga = $_GET['harga'];

$_SESSION['keranjang'][] = [
    "nama" => $nama,
    "harga" => $harga
];

header("Location: keranjang.php");
exit;
?>

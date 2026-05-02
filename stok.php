<?php
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'"));
$stok = $data['stok'];

if($aksi == "tambah"){
    $stok++;
} elseif($aksi == "kurang" && $stok > 0){
    $stok--;
}

mysqli_query($conn, "UPDATE produk SET stok='$stok' WHERE id='$id'");

header("Location: produk.php");
?>

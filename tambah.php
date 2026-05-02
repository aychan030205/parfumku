<?php
include 'koneksi.php';

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "assets/".$gambar);

    // insert ke DB
    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk,kategori,harga,stok,gambar) 
    VALUES ('$nama','$kategori','$harga','$stok','$gambar')");

    echo "<script>alert('Produk berhasil ditambah!'); window.location='produk.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>

<body>

<h2>Tambah Produk</h2>

<form method="POST" enctype="multipart/form-data">

    Nama:
    <input type="text" name="nama" required><br><br>

    Kategori:
    <select name="kategori">
        <option value="Wanita">Wanita</option>
        <option value="pria">Pria</option>
    </select><br><br>

    Harga:
    <input type="number" name="harga" required><br><br>

    Stok:
    <input type="number" name="stok" required><br><br>

    Gambar:
    <input type="file" name="gambar" required><br><br>

    <button type="submit" name="submit">Simpan</button>

</form>

</body>
</html>

<?php
include 'koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

// ambil data produk
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'"));

// format rupiah
function rupiah($angka){
    return number_format($angka,0,',','.');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:#fff6f2;
            font-family:'Poppins', sans-serif;
        }

        .navbar {
            background:#ffe5d9;
        }

        .navbar-brand {
            color:#e5989b;
            font-weight:bold;
        }

        .detail-box {
            background:white;
            border-radius:25px;
            padding:30px;
            margin-top:50px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
            text-align:center;
        }

        .produk-img {
            width:300px;
            border-radius:20px;
            margin-bottom:20px;
        }

        .harga {
            color:#e5989b;
            font-size:22px;
            font-weight:bold;
        }

        .btn-beli {
            background:#ffb4a2;
            color:white;
            border-radius:25px;
            padding:10px 25px;
            border:none;
            margin-top:15px;
        }

        .btn-beli:hover {
            background:#e5989b;
        }

        footer {
            background:#ffe5d9;
            margin-top:50px;
            padding:15px;
            text-align:center;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">ParfumKu</a>
    <div>
      <a href="index.php" class="btn btn-light">Home</a>
      <a href="produk.php" class="btn btn-light">Produk</a>
    </div>
  </div>
</nav>

<div class="container">

    <div class="detail-box">

        <!-- GAMBAR -->
        <img src="assets/<?php echo $data['gambar']; ?>" class="produk-img">

        <!-- NAMA -->
        <h3><?php echo $data['nama_produk']; ?></h3>

        <!-- HARGA -->
        <p class="harga">Rp <?php echo rupiah($data['harga']); ?></p>

        <!-- BUTTON -->
        <button class="btn btn-beli">Beli Sekarang</button>

        <br>

        <a href="produk.php" class="btn btn-light mt-3">Kembali</a>

    </div>

</div>

<footer>
    © 2026 ParfumKu
</footer>

</body>
</html>

<?php
include 'koneksi.php';

// 🔥 FILTER KATEGORI (ANTI CASE SENSITIVE)
if(isset($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE LOWER(kategori)=LOWER('$kategori') ORDER BY nama_produk ASC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY kategori ASC, nama_produk ASC");
}

// format rupiah
function rupiah($angka){
    return number_format($angka,0,',','.');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Produk - ParfumKu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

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

        .section-title {
            color:#e5989b;
            font-weight:600;
            margin-top:40px;
        }

        /* CARD */
        .card-produk {
            background:white;
            border-radius:20px;
            padding:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.05);
            transition:0.3s;
        }

        .card-produk:hover {
            transform:translateY(-5px);
        }

        /* GAMBAR */
        .produk-img {
            width:100%;
            height:220px;
            object-fit:cover;
            border-radius:15px;
        }

        .harga {
            color:#e5989b;
            font-weight:600;
        }

        /* BADGE */
        .badge-stok {
            padding:5px 10px;
            border-radius:20px;
            font-size:12px;
        }

        .stok-habis { background:#ffccd5; color:#b00020; }
        .stok-hampir { background:#ffe5b4; color:#d97706; }
        .stok-aman { background:#d4f4dd; color:#047857; }

        .btn-stok {
            width:28px;
            height:28px;
            border-radius:50%;
            padding:0;
        }

        .btn-detail {
            background:#ffb4a2;
            color:white;
            border:none;
            border-radius:20px;
        }

        .btn-detail:hover {
            background:#e5989b;
        }

        footer {
            background:#ffe5d9;
            padding:15px;
            margin-top:40px;
            text-align:center;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">A.L.LOXE</a>
    <div>
      <a href="index.php" class="btn btn-light">Home</a>
      <a href="produk.php" class="btn btn-light">Produk</a>
    </div>
  </div>
</nav>

<div class="container">

<?php 
$current_kategori = "";

// 🔥 JUDUL FILTER
if(isset($_GET['kategori'])) {
    echo "<h3 class='section-title text-center'>".strtoupper($kategori)."</h3>";
    echo "<div class='row'>";
}

while($row = mysqli_fetch_assoc($query)) {

    // 🔥 GROUP BY KATEGORI (kalau tanpa filter)
    if(!isset($_GET['kategori'])) {
        if($current_kategori != $row['kategori']) {
            if($current_kategori != "") echo "</div>";

            echo "<h3 class='section-title'>".strtoupper($row['kategori'])."</h3>";
            echo "<div class='row'>";

            $current_kategori = $row['kategori'];
        }
    }

    // 🔥 KONDISI STOK
    if($row['stok'] == 0){
        $badge = "<span class='badge-stok stok-habis'>Habis</span>";
    } elseif($row['stok'] < 8){
        $badge = "<span class='badge-stok stok-hampir'>Hampir Habis</span>";
    } else {
        $badge = "<span class='badge-stok stok-aman'>Tersedia</span>";
    }
?>

    <div class="col-md-3 mb-4">
        <div class="card-produk">

            <!-- 🔥 GAMBAR (KLIK KE DETAIL) -->
            <a href="detail.php?id=<?php echo $row['id']; ?>">
                <img src="assets/<?php echo $row['gambar']; ?>" class="produk-img">
            </a>

            <h6 class="mt-2"><?php echo $row['nama_produk']; ?></h6>

            <p class="harga">Rp <?php echo rupiah($row['harga']); ?></p>

            <!-- STOK -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small>Stok: <?php echo $row['stok']; ?></small>

                <div class="d-flex gap-1">
                    <a href="update_stok.php?id=<?php echo $row['id']; ?>&aksi=tambah"
                       class="btn btn-light btn-sm btn-stok">+</a>

                    <a href="update_stok.php?id=<?php echo $row['id']; ?>&aksi=kurang"
                       class="btn btn-light btn-sm btn-stok">-</a>
                </div>
            </div>

            <!-- BADGE -->
            <?php echo $badge; ?>

            <!-- BUTTON DETAIL -->
            <a href="detail.php?id=<?php echo $row['id']; ?>"
               class="btn btn-detail w-100 mt-2">
               Lihat Detail
            </a>

            <!-- HAPUS -->
            <a href="hapus.php?id=<?php echo $row['id']; ?>"
               class="btn btn-danger btn-sm w-100 mt-2"
               onclick="return confirm('Yakin hapus?')">
               Hapus
            </a>

        </div>
    </div>

<?php } ?>

</div>

<footer>
    © 2026 A.L.LOXE
</footer>

</body>
</html>

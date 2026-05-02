<!DOCTYPE html>
<html>
<head>
    <title>A.L.LOXE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #fff6f2, #ffeae3);
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255,229,217,0.8);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight:600;
            color:#e5989b;
            font-size:24px;
        }

        /* 🔥 BANNER */
        .banner-box {
            display:flex;
            align-items:center;
            justify-content:space-between;
            background: linear-gradient(135deg,#fff0ea,#ffe5d9);
            border-radius:30px;
            padding:50px;
            flex-wrap:wrap;
            margin-top:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .banner-text {
            max-width:50%;
        }

        .banner-text h1 {
            font-size:42px;
            color:#e5989b;
            font-weight:600;
        }

        .banner-text p {
            color:#6d6875;
            margin-top:10px;
        }

        .banner-icons span {
            margin-right:15px;
            font-size:14px;
            color:#6d6875;
        }

        .banner-img img {
            width:420px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
        }

        /* BUTTON */
        .btn-banner {
            background: linear-gradient(45deg,#ffb4a2,#e5989b);
            color:white;
            border-radius:30px;
            padding:12px 30px;
            border:none;
            margin-top:15px;
            transition:0.3s;
        }

        .btn-banner:hover {
            transform: scale(1.08);
            box-shadow:0 5px 15px rgba(229,152,155,0.4);
        }

        /* KATEGORI */
        .kategori-box {
            margin-top:70px;
            text-align:center;
        }

        .btn-kategori {
            background:white;
            color:#e5989b;
            border-radius:30px;
            padding:12px 30px;
            margin:10px;
            border:2px solid #ffb4a2;
            transition:0.3s;
        }

        .btn-kategori:hover {
            background:#ffb4a2;
            color:white;
            transform:scale(1.08);
        }

        /* PRODUK */
        .card {
            border:none;
            border-radius:20px;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
            transition:0.3s;
            background:white;
        }

        .card:hover {
            transform:translateY(-10px);
            box-shadow:0 15px 30px rgba(0,0,0,0.1);
        }

        .card img {
            border-radius:15px;
        }

        /* ABOUT */
        .about-box {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border-radius:25px;
            padding:40px;
            margin-top:60px;
            text-align:center;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
            color:#6d6875;
            line-height:1.8;
        }

        footer {
            background:#ffe5d9;
            margin-top:70px;
            padding:20px;
            text-align:center;
            color:#6d6875;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">A.L.LOXE</a>

        <div>
            <a href="index.php" class="btn btn-light">Home</a>
            <a href="produk.php" class="btn btn-light">Produk</a>
            <a href="tambah.php" class="btn btn-light">Tambah</a>
        </div>
    </div>
</nav>

<div class="container">

    <!-- 🔥 BANNER -->
    <div class="banner-box">

        <div class="banner-text">
            <h1>Stay Fresh,<br>Smell Amazing ✨</h1>
            <p>Temukan Parfum Terbaik Untuk Setiap Momenmu</p>

            <div class="banner-icons">
                <span>🌸 Long Lasting</span>
                <span>💎 Premium Quality</span>
                <span>🌿 Fresh Scent</span>
            </div>

            <a href="produk.php" class="btn btn-banner">
                Belanja Sekarang
            </a>
        </div>

        <div class="banner-img">
            <img src="assets/banner.png">
        </div>

    </div>

    <!-- 🔥 KATEGORI -->
    <div class="kategori-box">
        <h3 style="color:#e5989b;">Kategori</h3>

        <a href="produk.php?kategori=wanita" class="btn btn-kategori">
            Parfum Wanita
        </a>

        <a href="produk.php?kategori=pria" class="btn btn-kategori">
            Parfum Pria
        </a>
    </div>

    <!-- 🔥 PRODUK UNGGULAN -->
    <div class="mt-5">
        <h3 class="text-center mb-4" style="color:#e5989b;">Produk Unggulan</h3>

        <div class="row">

            <div class="col-md-4">
                <div class="card p-3">
                    <img src="assets/Blush_Elegance.png" class="img-fluid">
                    <h5 class="mt-3">Blush Elegance</h5>
                    <p>Aroma floral lembut dengan sentuhan elegan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <img src="assets/Crimson_Bloom.png" class="img-fluid">
                    <h5 class="mt-3">Crimson Bloom</h5>
                    <p>Aroma manis floral dengan sentuhan hangat yang memikat.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <img src="assets/Sky_Serenity.png" class="img-fluid">
                    <h5 class="mt-3">Sky Serenity</h5>
                    <p>Aroma segar dan lembut yang memberi kesan tenang dan elegan.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- 🔥 ABOUT -->
    <div class="about-box">
        Berawal dari keinginan untuk mengubah rutinitas kecantikan yang membosankan menjadi momen paling manis dalam harimu, A.L.LOXE hadir sebagai destinasi utama untuk parfum yang tidak hanya wangi, tapi juga menyenangkan untuk digunakan. Kami percaya bahwa aroma yang tepat bisa meningkatkan rasa percaya diri.
    </div>

</div>

<footer>
    © 2026 A.L.LOXE
</footer>

</body>
</html>

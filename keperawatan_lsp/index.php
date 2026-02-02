<?php 
$perawatanList = [
    ["Perawatan 1","Isi Deskripsi Perawatan 1",125000,"perawatan1.jpg"],
    ["Perawatan 2","Isi Deskripsi Perawatan 2",135000,"perawatan2.jpg"],
    ["Perawatan 3","Isi Deskripsi Perawatan 3",145000,"perawatan3.jpg"],
    ["Perawatan 4","Isi Deskripsi Perawatan 4",155000,"perawatan4.jpg"]
];

// Base path agar src gambar tetap benar saat dijalankan di subfolder
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Kecantikan</title>

    <style>
        .carousel-item img {
            height: 450px;
            object-fit: cover;
        }
        .produk-card img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:20px;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Perawatan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="transaksi.php">Transaksi</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CAROUSEL -->
<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="<?= $base ?>/img/perawatan1.jpg" class="d-block w-100" alt="">
            <div class="carousel-caption d-none d-md-block">
                <h5>Perawatan Terbaik</h5>
                <p>Perawatan berkualitas tinggi</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="<?= $base ?>/img/perawatan2.jpg" class="d-block w-100" alt="">
        </div>

        <div class="carousel-item">
            <img src="<?= $base ?>/img/perawatan3.jpg" class="d-block w-100" alt="">
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- PRODUK -->
<section id="produk">
    <div class="container mt-5">
        <h2 class="text-center fw-bold mb-4">Daftar Perawatan Klinik Kecantikan</h2>
        <div class="row">

            <?php foreach ($perawatanList as $perawatan => $tampil) { ?>
            <div class="col-md-3 mb-4">
                <div class="produk-card border p-3 rounded shadow-sm h-100 text-center">
                    <img src="<?= $base ?>/img/<?=$tampil[3]?>" alt="<?=$tampil[0]?>">
                    <h5 class="mt-3 fw-bold"><?=$tampil[0]?></h5>
                    <p><?=$tampil[1]?></p>
                    <h6 class="fw-bold text-success">
                        Rp <?=number_format($tampil[2],0,',','.')?>
                    </h6>
                    <a href="transaksi.php?perawatan=<?= $perawatan ?>" class="btn btn-primary btn-sm mt-2 w-100">Pilih Perawatan</a>
                </div>
            </div>
            <?php } ?>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-light mt-5 pt-4">
    <div class="container">
        <div class="row">

            <!-- Tentang Klinik -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Klinik Kecantikan</h5>
                <p class="small">
                    Klinik kecantikan terpercaya dengan layanan perawatan wajah, rambut,
                    dan tubuh menggunakan tenaga profesional.
                </p>
            </div>

            <!-- Menu -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Menu</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                    <li><a href="#produk" class="text-light text-decoration-none">Perawatan</a></li>
                    <li><a href="transaksi.php" class="text-light text-decoration-none">Transaksi</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Kontak Kami</h5>
                <p class="small mb-1">📍 Jl. Perintis Kemerdekaan No. 10</p>
                <p class="small mb-1">📞 0812-3456-7890</p>
                <p class="small">✉️ klinikkecantikan@email.com</p>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center pb-3">
            <small>
                &copy; <?= date("Y"); ?> Klinik Kecantikan. All Rights Reserved.
            </small>
        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
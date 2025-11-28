<?php
session_start();

$menu = [
    ["nama"=>"Roti Coklat", "harga"=>8000, "gambar"=>"roti-coklat.jpg"],
    ["nama"=>"Roti Keju", "harga"=>9000, "gambar"=>"roti-keju.jpg"],
    ["nama"=>"Roti Sosis", "harga"=>12000, "gambar"=>"roti-sosis.jpg"],
    ["nama"=>"Donat Gula", "harga"=>5000, "gambar"=>"donat.jpg"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu</title>
    <link rel="stylesheet" href="stylenew.css">
</head>

<body>

<header>
    <h1>🍰 SweetCake Bakery</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu Kue</a>
        <a href="keranjang.php">Keranjang</a>
    </nav>
</header>

<section class="menu-section">
    <h2 class="menu-title">Daftar Menu Kue</h2>

    <div class="menu-grid">
        <?php foreach($menu as $m): ?>
            <div class="menu-card">
                <img src="<?= $m['gambar'] ?>">
                <h3><?= $m['nama'] ?></h3>
                <p class="harga">Rp <?= number_format($m['harga'], 0, ',', '.') ?></p>

                <a href="tambah.php?nama=<?= urlencode($m['nama']) ?>&harga=<?= $m['harga'] ?>" 
                   class="btn-tambah">
                   Tambah ke Keranjang
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>

</body>
</html>

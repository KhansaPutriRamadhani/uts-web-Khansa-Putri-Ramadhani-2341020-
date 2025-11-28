<?php
session_start();

if(isset($_GET['hapus'])){
    unset($_SESSION['keranjang'][$_GET['hapus']]);
    $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Keranjang</title>
    <link rel="stylesheet" href="stylenew.css">
</head>
<body>

<header>
    <h1>Keranjang Belanja</h1>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu Kue</a>
        <a href="keranjang.php">Keranjang</a>
    </nav>
</header>

<section class="container">
    <div class="box">

        <h2>Isi Keranjang</h2>

        <?php if(empty($_SESSION['keranjang'])): ?>
            <p>Keranjang masih kosong.</p>
        <?php else: ?>
            <ul>
            <?php foreach($_SESSION['keranjang'] as $i=>$item): ?>
                <li>
                    <?= $item['nama'] ?> — 
                    Rp <?= number_format($item['harga'],0,',','.') ?>

                    <a href="?hapus=<?= $i ?>" 
                       class="btn-hapus">Hapus</a>
                </li>
            <?php endforeach ?>
            </ul>

            <a href="checkout.php" class="btn-tambah">Lanjut ke Checkout</a>
        <?php endif ?>

    </div>
</section>

</body>
</html>

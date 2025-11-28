<?php
session_start();

// Buat array penyimpanan riwayat jika belum ada
if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
}

// Jika user menekan tombol submit
if (isset($_POST['submit'])) {
    $data = [
        "nama"   => $_POST['nama'],
        "alamat" => $_POST['alamat'],
        "bayar"  => $_POST['bayar'],
        "waktu"  => date("d-m-Y H:i")
    ];

    // Masukkan ke array session
    $_SESSION['riwayat'][] = $data;
}

// Jika tombol hapus ditekan
if (isset($_POST['hapus'])) {
    $_SESSION['riwayat'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="stylenew.css">
</head>
<body>

<h2>Checkout</h2>

<!-- FORM -->
<form method="post">
    <label>Nama Lengkap:</label>
    <input type="text" name="nama" required>

    <label>Alamat Pengiriman:</label>
    <textarea name="alamat" required></textarea>

    <label>Metode Pembayaran:</label>
    <select name="bayar">
        <option>Transfer Bank</option>
        <option>Dana</option>
        <option>COD</option>
    </select>

    <button type="submit" name="submit" class="btn">Kirim Pesanan</button>
</form>

<?php if (isset($_POST['submit'])) { ?>
    <h3>Terima kasih, pesanan Anda sudah diterima!</h3>
    <p><b><?php echo $_POST['nama']; ?></b>, pesanan Anda sedang diproses.</p>
<?php } ?>

<!-- TABEL RIWAYAT -->
<h3>Riwayat Pembelian</h3>

<?php if (!empty($_SESSION['riwayat'])) { ?>

<table border="1" cellpadding="10" width="100%">
    <tr style="background:#6dc3b8;color:white;">
        <th>Nama</th>
        <th>Alamat</th>
        <th>Pembayaran</th>
        <th>Waktu</th>
    </tr>

    <?php
    foreach ($_SESSION['riwayat'] as $r) {
        echo "
        <tr>
            <td>{$r['nama']}</td>
            <td>{$r['alamat']}</td>
            <td>{$r['bayar']}</td>
            <td>{$r['waktu']}</td>
        </tr>";
    }
    ?>
</table>

<form method="post">
    <button type="submit" name="hapus" class="btn-danger">Hapus Riwayat</button>
</form>

<?php } else { ?>

<p><i>Belum ada riwayat pembelian.</i></p>

<?php } ?>

</body>
</html>

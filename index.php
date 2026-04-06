<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Baju</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">TokoBaju</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Selamat Datang</h1>
    <p>Belanja baju kekinian 🔥</p>
</section>

<section class="produk">
    <h2>Produk</h2>

    <div class="product-grid">
        <?php while($row = $result->fetch_assoc()) { ?>
            <div class="card">
                <img src="https://via.placeholder.com/250x200">
                <h3><?= $row['nama']; ?></h3>
                <p class="harga">Rp <?= number_format($row['harga']); ?></p>

                <form action="keranjang.php" method="post">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit">Beli</button>
                </form>
            </div>
        <?php } ?>
    </div>
</section>

</body>
</html>
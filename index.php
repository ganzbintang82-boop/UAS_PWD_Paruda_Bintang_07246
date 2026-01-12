<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Produk</title>
<style>
body { font-family: Arial; padding: 30px; }
.card { border:1px solid #ccc; padding:20px; width:300px; margin-bottom:20px; }
button { padding:10px; }
</style>
</head>
<body>

<h2>Daftar Produk</h2>

<div class="card">
    <h3>Meja Kayu</h3>
    <p>Rp 1.200.000</p>
    <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="id" value="12">
        <input type="hidden" name="nama" value="Meja Kayu">
        <input type="hidden" name="harga" value="1200000">
        <button type="submit">Tambah ke Keranjang</button>
    </form>
</div>

<div class="card">
    <h3>Kursi Sofa</h3>
    <p>Rp 900.000</p>
    <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="id" value="15">
        <input type="hidden" name="nama" value="Kursi Sofa">
        <input type="hidden" name="harga" value="900000">
        <button type="submit">Tambah ke Keranjang</button>
    </form>
</div>

<br>
<a href="keranjang.php">🛒 Lihat Keranjang</a>

</body>
</html>

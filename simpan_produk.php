<?php
session_start();

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$harga  = (int)$_POST['harga'];
$gambar = $_POST['gambar'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty']++;
} else {
    $_SESSION['cart'][$id] = [
        'nama'   => $nama,
        'harga'  => $harga,
        'qty'    => 1,
        'gambar' => $gambar
    ];
}

/* TIDAK ADA INSERT PRODUK */
/* TIDAK ADA HEADER */
/* TIDAK ADA ECHO */

header("Location: index.php");
exit;

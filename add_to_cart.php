<?php
session_name('FurnitureParuda');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: kategori.php");
    exit;
}

$id    = $_POST['id'];
$name  = $_POST['name'];
$price = (int) $_POST['price'];
$qty   = (int) $_POST['qty'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Jika produk sudah ada → tambah qty */
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['qty'] += $qty;
} else {
    $_SESSION['cart'][$id] = [
        'name'  => $name,
        'price' => $price,
        'qty'   => $qty
    ];
}

header("Location: keranjang.php");
exit;

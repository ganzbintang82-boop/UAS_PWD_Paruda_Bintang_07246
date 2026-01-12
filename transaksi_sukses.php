<?php
session_name('FurnitureParuda');
session_start();
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM tabel_penjualan WHERE id_penjualan='$id'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Berhasil</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f8;
    text-align:center;
    padding-top:90px;
}
.box{
    background:white;
    width:480px;
    margin:auto;
    padding:35px;
    border-radius:16px;
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}
.success{
    color:#22c55e;
    font-size:24px;
    font-weight:bold;
}
.btn{
    display:block;
    margin-top:18px;
    padding:14px;
    background:#4f46e5;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
}
.btn-print{
    background:#0ea5e9;
}
</style>
</head>

<body>

<div class="box">
    <div class="success">✅ Transaksi Berhasil</div>

    <p>Terima kasih, <b><?= $data['nama_pembeli'] ?></b></p>
    <p>Total Pembayaran:</p>
    <h2>Rp <?= number_format($data['harga'],0,',','.') ?></h2>

    <!-- 🔥 TOMBOL CETAK PDF -->
    <a href="/FurnitureParuda/invoice.php" class="btn btn-print">
        🖨 Cetak / Simpan PDF
    </a>

    <a href="home.php" class="btn">
        🏠 Kembali ke Beranda
    </a>
</div>

</body>
</html>

<?php
include "koneksi.php";

mysqli_query($koneksi,"INSERT INTO produk
(kode_produk,nama_produk,bahan,warna,ukuran,harga,jumlah,deskripsi,id_kategori,gambar)
VALUES(
'$_POST[kode_produk]',
'$_POST[nama_produk]',
'$_POST[bahan]',
'$_POST[warna]',
'$_POST[ukuran]',
'$_POST[harga]',
'$_POST[jumlah]',
'$_POST[deskripsi]',
'$_POST[id_kategori]',
'default.jpg'
)");

header("Location: index.php");

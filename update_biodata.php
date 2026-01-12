<?php
session_start();
include "koneksi.php";

/* cek login */
if(!isset($_SESSION['user_id'])){
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ambil data */
$nama    = trim($_POST['nama']);
$no_telp = trim($_POST['no_telp']);

/* validasi */
if($nama == '' || $no_telp == ''){
    $_SESSION['flash_msg'] = "Nama dan Nomor HP wajib diisi!";
    header("Location: profil.php");
    exit;
}

/* update biodata (TANPA alamat) */
$stmt = $koneksi->prepare("
    UPDATE pelanggan 
    SET nama = ?, no_telp = ?
    WHERE id_pelanggan = ?
");
$stmt->bind_param("ssi", $nama, $no_telp, $user_id);
$stmt->execute();
$stmt->close();

$_SESSION['flash_msg'] = "Biodata berhasil diperbarui ✔️";
header("Location: profil.php");
exit;

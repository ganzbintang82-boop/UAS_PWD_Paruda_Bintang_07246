<?php
session_start();
include "koneksi.php";

/* cek login */
if(!isset($_SESSION['user_id'])){
    header("Location: login_user.php");
    exit;
}

$user_id    = $_SESSION['user_id'];
$email_baru = trim($_POST['email_baru']);

/* validasi */
if($email_baru == ''){
    $_SESSION['flash_msg'] = "Email baru tidak boleh kosong!";
    header("Location: profil.php");
    exit;
}

/* cek email sudah dipakai */
$cek = $koneksi->prepare("
    SELECT id_pelanggan FROM pelanggan 
    WHERE email = ? AND id_pelanggan != ?
");
$cek->bind_param("si", $email_baru, $user_id);
$cek->execute();
$cek->store_result();

if($cek->num_rows > 0){
    $_SESSION['flash_msg'] = "Email sudah digunakan oleh akun lain!";
    header("Location: profil.php");
    exit;
}
$cek->close();

/* update email */
$stmt = $koneksi->prepare("
    UPDATE pelanggan SET email = ?
    WHERE id_pelanggan = ?
");
$stmt->bind_param("si", $email_baru, $user_id);
$stmt->execute();
$stmt->close();

/* update session */
$_SESSION['user_email'] = $email_baru;

$_SESSION['flash_msg'] = "Email berhasil diperbarui ✔️";
header("Location: profil.php");
exit;

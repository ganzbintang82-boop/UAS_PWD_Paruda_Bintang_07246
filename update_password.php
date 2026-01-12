<?php
session_start();
include "koneksi.php";

/* Pastikan sudah login */
if(!isset($_SESSION['user_id']) || $_SESSION['user_id'] == ''){
    $_SESSION['flash_msg'] = "Silakan login terlebih dahulu!";
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $password_konf = $_POST['password_konf'];

    /* Ambil data user */
    $q = mysqli_query($koneksi, "SELECT password FROM pelanggan WHERE id_pelanggan='$user_id'");
    $user = mysqli_fetch_assoc($q);

    // Jika password di database belum di-hash (plain text)
    if($password_lama !== $user['password']){
        $_SESSION['flash_msg'] = "Password lama salah!";
        header("Location: profil.php");
        exit;
    }

    // Cek konfirmasi password
    if($password_baru !== $password_konf){
        $_SESSION['flash_msg'] = "Konfirmasi password baru tidak sesuai!";
        header("Location: profil.php");
        exit;
    }

    // Update password di database
    $update = mysqli_query($koneksi,
        "UPDATE pelanggan SET password='$password_baru' WHERE id_pelanggan='$user_id'"
    );

    if($update){
        $_SESSION['flash_msg'] = "Password berhasil diubah!";
    }else{
        $_SESSION['flash_msg'] = "Terjadi kesalahan saat mengubah password!";
    }

    header("Location: profil.php");
    exit;
}
?>

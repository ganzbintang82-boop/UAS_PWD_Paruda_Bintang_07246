<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){

    $file = $_FILES['foto'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $allowed = ['jpg','jpeg','png','webp'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        $_SESSION['flash_msg'] = "Format foto harus JPG / PNG / WEBP";
        header("Location: profil.php");
        exit;
    }

    if($file['size'] > $maxSize){
        $_SESSION['flash_msg'] = "Ukuran foto maksimal 2MB";
        header("Location: profil.php");
        exit;
    }

    if(!is_dir('uploads')) mkdir('uploads', 0755, true);

    $filename = "profile_$user_id.$ext";
    move_uploaded_file($file['tmp_name'], "uploads/$filename");

    $stmt = $koneksi->prepare("
        UPDATE pelanggan SET foto = ? WHERE id_pelanggan = ?
    ");
    $stmt->bind_param("si", $filename, $user_id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['flash_msg'] = "Foto profil berhasil diperbarui ✅";
}

header("Location: profil.php");
exit;

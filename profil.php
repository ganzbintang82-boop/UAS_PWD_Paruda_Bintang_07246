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

/* Ambil data user */
$q = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$user_id'");
$user = mysqli_fetch_assoc($q);

/* Flash message */
if(isset($_SESSION['flash_msg'])){
    $flash = $_SESSION['flash_msg'];
    unset($_SESSION['flash_msg']);
} else { $flash = ''; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Saya</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg, #ffecd2, #fcb69f, #a1c4fd);
    background-size: 600% 600%;
    animation: gradientBG 15s ease infinite;
    margin:0;
    padding:0;
}
.container{
    max-width:600px;
    margin:50px auto;
    background: rgba(255,255,255,0.95);
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
}
h2{color:#8b5a2b; margin-bottom:20px;}
label{display:block; margin-top:15px; font-weight:600;}
input[type=text], input[type=email], input[type=password], input[type=file]{
    width:100%; padding:12px; border-radius:10px; border:1px solid #ccc; margin-top:5px;
}
button{
    margin-top:20px;
    padding:12px 20px;
    border:none;
    border-radius:12px;
    background: linear-gradient(135deg,#8b5a2b,#c79081);
    color:white;
    font-weight:700;
    cursor:pointer;
    transition: all 0.3s ease;
}
button:hover{
    background: linear-gradient(135deg,#c79081,#8b5a2b);
}

/* Flash message */
.alert-login {
    background: rgba(255,243,224,0.95);
    border-left:6px solid #ffcc00;
    padding:15px 20px;
    border-radius:12px;
    font-weight:600;
    margin-bottom:20px;
}

/* Tombol Kembali */
.back-btn{
    background:#555;
    margin-bottom:20px;
}
.back-btn:hover{
    background:#333;
}

/* Profile Picture */
.profile-pic{
    text-align:center;
    margin-bottom:20px;
}
.profile-pic img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    box-shadow:0 0 20px rgba(139,90,43,.5);
}
</style>
</head>
<body>

<div class="container">

    <!-- Tombol Kembali -->
    <button class="back-btn" onclick="window.location.href='home.php'">⬅ Kembali</button>

    <!-- Flash message -->
    <?php if($flash): ?>
        <div class="alert-login"><?= $flash; ?></div>
    <?php endif; ?>

    <h2>Profil Saya</h2>

    <!-- Foto Profil -->
    <div class="profile-pic">
        <img src="uploads/<?= $user['foto'] ?? 'default.png' ?>" alt="Profile Picture">
        <form method="post" action="update_foto.php" enctype="multipart/form-data">
            <label>Upload Foto Baru (Max 2MB)</label>
            <input type="file" name="foto" accept="image/*" required>
            <button type="submit">Upload Foto</button>
        </form>
    </div>

    <!-- Biodata -->
    <form method="post" action="update_biodata.php">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>">

        <label>Nomor HP</label>
        <input type="text" name="no_telp" value="<?= htmlspecialchars($user['no_telp']) ?>">

        <label>Alamat Lengkap</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($user['alamat'] ?? '') ?>">

        <button type="submit">Simpan Biodata</button>
    </form>

    <!-- Update Email -->
    <form method="post" action="update_email.php">
        <label>Email Saat Ini</label>
        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>

        <label>Email Baru</label>
        <input type="email" name="email_baru" placeholder="Masukkan email baru">

        <button type="submit">Simpan Email</button>
    </form>

    <!-- Update Password -->
    <form method="post" action="update_password.php">
        <label>Password Lama</label>
        <input type="password" name="password_lama" placeholder="Masukkan password saat ini" required>

        <label>Password Baru</label>
        <input type="password" name="password_baru" placeholder="Minimal 6 karakter" required>

        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_konf" placeholder="Ulangi password baru" required>

        <button type="submit">Update Password</button>
    </form>

</div>

</body>
</html>

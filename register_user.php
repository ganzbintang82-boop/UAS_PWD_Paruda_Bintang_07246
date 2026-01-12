<?php
session_start();
include "koneksi.php";

/* 🔒 JIKA SUDAH LOGIN, TIDAK BOLEH REGISTER LAGI */
if(isset($_SESSION['user_id']) && $_SESSION['user_id'] != ''){
    header("Location: home.php");
    exit;
}

/* ================= PROSES REGISTRASI ================= */
if(isset($_POST['register'])){
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_telp  = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    /* CEK EMAIL SUDAH TERDAFTAR */
    $cek = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['flash_msg'] = "Email sudah terdaftar!";
        header("Location: register_user.php");
        exit;
    }

    /* SIMPAN DATA */
    $simpan = mysqli_query($koneksi, "INSERT INTO pelanggan (nama,no_telp,email,password) VALUES ('$nama','$no_telp','$email','$password')");
    if($simpan){
        $_SESSION['flash_msg'] = "Registrasi berhasil! Silakan login";
        header("Location: login_user.php");
        exit;
    }else{
        $_SESSION['flash_msg'] = "Registrasi gagal!";
        header("Location: register_user.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Interaktif</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif;}
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ffecd2, #fcb69f, #a1c4fd);
    background-size: 600% 600%;
    animation: gradientBG 15s ease infinite;
}

/* Kotak registrasi */
.container {
    width: 100%;
    max-width: 400px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 50px 40px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    text-align: center;
    animation: fadeIn 1s ease forwards;
}

/* Heading */
.container h2 {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin-bottom: 40px;
}

/* Floating input */
.input-group {
    position: relative;
    margin-bottom: 25px;
}

.input-group input {
    width: 100%;
    padding: 14px 16px;
    border-radius: 12px;
    border: none;
    background: rgba(255,255,255,0.9);
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    font-size: 16px;
    transition: all 0.3s ease;
}

.input-group input:focus {
    outline: none;
    background: rgba(255,255,255,1);
    box-shadow: 0 0 0 2px #8b5a2b;
}

.input-group label {
    position: absolute;
    top: 50%;
    left: 16px;
    transform: translateY(-50%);
    color: #999;
    pointer-events: none;
    transition: all 0.3s ease;
    font-weight: 500;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    left: 12px;
    font-size: 12px;
    color: #8b5a2b;
    background: rgba(255,255,255,0.85);
    padding: 0 4px;
}

/* Tombol ripple */
button {
    position: relative;
    overflow: hidden;
    display: inline-block;
    width: 100%;
    padding: 14px 0;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #8b5a2b, #c79081);
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
}

button:hover {
    background: linear-gradient(135deg, #c79081, #8b5a2b);
    transform: translateY(-2px);
}

button.ripple span {
    position: absolute;
    border-radius: 50%;
    transform: scale(0);
    animation: ripple 0.6s linear;
    background: rgba(255,255,255,0.5);
    pointer-events: none;
}

/* Flash message */
.alert-login {
    margin-bottom: 20px;
    background: rgba(255,243,224,0.95);
    border-left: 6px solid #ffcc00;
    padding: 15px 20px;
    border-radius: 12px;
    font-weight: 600;
    color: #333;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Link login */
.register-link {
    margin-top: 15px;
    font-size: 14px;
}

.register-link a {
    color: #8b5a2b;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s;
}

.register-link a:hover {
    color: #c79081;
}

/* Animations */
@keyframes fadeIn {
    0% {opacity:0; transform: translateY(20px);}
    100% {opacity:1; transform: translateY(0);}
}

@keyframes ripple {
    to {transform: scale(4); opacity: 0;}
}

@keyframes gradientBG {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}
</style>
</head>
<body>

<?php if(isset($_SESSION['flash_msg'])): ?>
<div class="alert-login"><?= $_SESSION['flash_msg']; ?></div>
<?php unset($_SESSION['flash_msg']); endif; ?>

<div class="container">
    <h2>Registrasi Akun</h2>
    <form method="post">
        <div class="input-group">
            <input type="text" name="nama" placeholder=" " required>
            <label>Nama Lengkap</label>
        </div>
        <div class="input-group">
            <input type="text" name="no_telp" placeholder=" " required>
            <label>No Telepon</label>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder=" " required>
            <label>Email</label>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder=" " required>
            <label>Password</label>
        </div>
        <button type="submit" name="register" class="ripple">Daftar</button>
    </form>
    <p class="register-link">Sudah punya akun? <a href="login_user.php">Login</a></p>
</div>

<script>
// Ripple effect
const btn = document.querySelector("button.ripple");
btn.addEventListener("click", function(e){
    const circle = document.createElement("span");
    const rect = btn.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    circle.style.width = circle.style.height = size + "px";
    circle.style.left = e.clientX - rect.left - size/2 + "px";
    circle.style.top = e.clientY - rect.top - size/2 + "px";
    btn.appendChild(circle);
    setTimeout(() => circle.remove(), 600);
});
</script>

</body>
</html>

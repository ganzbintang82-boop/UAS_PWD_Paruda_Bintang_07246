<?php
session_start();
if(isset($_SESSION['flash_msg'])){
    
    echo "<div class='alert-login'>".$_SESSION['flash_msg']."</div>";
    unset($_SESSION['flash_msg']);
}

include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

.alert-login{
  background:#fff4cc;
  border-left:6px solid #ffcc00;
  padding:14px 18px;
  margin:15px;
  border-radius:8px;
  font-weight:600;
}

:root{
    --bg:#f4f4f4;
    --text:#333;
    --nav-bg:rgba(255,255,255,.85);
    --card:#ffffff;
    --accent:#8b5a2b;
    --glow:rgba(255,181,107,.7);
}
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:var(--bg);
    color:var(--text);
    transition:.4s;
}
body.dark{
    --bg:#121212;
    --text:#eaeaea;
    --nav-bg:rgba(30,30,30,.92);
    --card:#1f1f1f;
}

/* ================= NAVBAR ================= */
.navbar{
    position:sticky;
    top:15px;
    margin:15px auto;
    width:95%;
    max-width:1200px;
    background:var(--nav-bg);
    backdrop-filter:blur(16px);
    border-radius:20px;
    padding:14px 25px;
    display:flex;
    align-items:center;
    box-shadow:0 15px 40px rgba(0,0,0,.18);
    z-index:1000;
}
.logo{
    font-size:20px;
    font-weight:800;
    color:var(--accent);
    text-shadow:0 0 8px var(--glow);
}
.nav-right{
    margin-left:auto;
    display:flex;
    align-items:center;
    gap:20px;
}
.nav-links a{
    text-decoration:none;
    font-weight:600;
    color:var(--text);
    margin-right:15px;
    transition:.3s;
}
.nav-links a:hover{
    text-shadow:0 0 12px var(--glow);
}

/* ================= HAMBURGER SVG ================= */
.dropdown{position:relative}
.hamburger{
    width:30px;
    height:30px;
    cursor:pointer;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
}
.hamburger svg{
    width:100%;
    height:100%;
    transition: transform .5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
}
.hamburger.active svg{
    transform: rotate(90deg);
}

/* ================= DROPDOWN ================= */
.dropdown-menu{
    position:absolute;
    right:0;
    top:50px;
    background:var(--nav-bg);
    backdrop-filter:blur(16px);
    border-radius:16px;
    box-shadow:0 0 0 rgba(0,0,0,0);
    overflow:hidden;
    min-width:220px;

    opacity:0;
    transform:translateY(-20px);
    pointer-events:none;
    transition:opacity .35s ease, transform .5s cubic-bezier(0.68, -0.55, 0.27, 1.55), box-shadow .4s ease;
}
.dropdown-menu.show{
    opacity:1;
    transform:translateY(0);
    pointer-events:auto;
    box-shadow:0 15px 40px var(--glow);
}
.dropdown-menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 18px;
    text-decoration:none;
    font-weight:600;
    color:var(--text);
}
.dropdown-menu a:hover{
    background:rgba(0,0,0,.08);
}

/* ================= HERO ================= */
.hero{
    min-height:80vh;
    background:url('gambar/rumah.jpeg') center/cover no-repeat;
    display:flex;
    align-items:center;
    padding:0 80px;
    box-shadow:0 0 35px var(--glow) inset;
}
.hero-box{
    background:rgba(0,0,0,.55);
    color:white;
    padding:40px;
    border-radius:18px;
    max-width:520px;
    box-shadow:0 0 25px var(--glow);
}

/* ================= SECTION ================= */
.section{
    padding:70px 80px;
    text-align:center;
}
.section h2{
    font-size:32px;
    margin-bottom:40px;
    text-shadow:0 0 12px var(--glow);
}

/* ================= KATEGORI ================= */
.furniture-box{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:26px;
}
.furniture-item{
    height:240px;
    border-radius:22px;
    overflow:hidden;
    position:relative;
    box-shadow:0 16px 35px rgba(0,0,0,.18), 0 0 15px var(--glow) inset;
    transition:.35s ease;
}
.furniture-item:hover{
    transform:translateY(-12px);
    box-shadow:0 22px 45px rgba(0,0,0,.25),
               0 0 35px var(--glow);
}
.furniture-item img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.furniture-item span{
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    padding:16px;
    font-size:18px;
    font-weight:700;
    color:white;
    background:linear-gradient(to top,rgba(0,0,0,.75),transparent);
    text-shadow:0 0 8px var(--glow);
}

/* ===== BUTTON MORE INFO ===== */
.more-info{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    background:rgba(255,255,255,.92);
    color:#333;
    padding:10px 22px;
    border-radius:30px;
    font-weight:700;
    text-decoration:none;
    opacity:0;
    transition:.35s, box-shadow .35s ease, transform .3s ease;
}
.furniture-item:hover .more-info{
    opacity:1;
    box-shadow:0 0 25px var(--glow);
    transform:translate(-50%,-50%) scale(1.1);
}

/* ===== DARK TOGGLE PREMIUM ===== */
.dark-toggle {
    border: none;
    padding: 10px 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, #8b5a2b, #c79081);
    color: white;
    font-size: 20px;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 181, 107, 0.6);
}
.dark-toggle::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    left: 0;
    top: 0;
    background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 12px;
}
.dark-toggle:hover::after {
    opacity: 1;
}
.dark-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(255, 181, 107, 0.8), 0 0 15px rgba(255, 181, 107, 0.5) inset;
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
    .furniture-box{grid-template-columns:repeat(2,1fr)}
    .hero{padding:40px}
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🪑 INTERIOR PARUDA DESIGN</div>

    <div class="nav-right">
        <div class="nav-links">
            <a href="home.php">Home</a>
            <a href="#kategori">Kategori</a>
        </div>

        <span class="dark-toggle" id="darkToggle">🌙</span>

        <?php if(isset($_SESSION['user_id'])): ?>
    <!-- LOGO AKUN JIKA SUDAH LOGIN -->
    <div class="dropdown">
        <div class="hamburger" id="menuBtn">
            👤 <?= htmlspecialchars($_SESSION['user_nama']); ?>
        </div>

        <div class="dropdown-menu" id="menu">
            <a href="profil.php">👤 Profil</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
<?php else: ?>
    <!-- HAMBURGER JIKA BELUM LOGIN -->
    <div class="dropdown">
        <div class="hamburger" id="menuBtn">
            <!-- SVG Hamburger -->
            <svg viewBox="0 0 100 80" width="30" height="30">
                <rect width="100" height="15" rx="8"></rect>
                <rect y="30" width="100" height="15" rx="8"></rect>
                <rect y="60" width="100" height="15" rx="8"></rect>
            </svg>
        </div>

        <div class="dropdown-menu" id="menu">
            <a href="login_user.php">👤 Login Pengguna</a>
        </div>
    </div>
<?php endif; ?>

</nav>

<section class="hero">
    <div class="hero-box">
        <h1>Modern Home Furniture</h1>
        <p>Furniture modern dengan kualitas terbaik untuk hunian Anda.</p>
    </div>
</section>

<section class="section" id="kategori">
<h2>Kategori Furniture</h2>

<div class="furniture-box">
<?php
$kategori = [
    1=>"Kursi",2=>"Meja",3=>"Sofa",4=>"Lemari",
    5=>"Tempat Tidur",6=>"Rak",7=>"Meja Makan",8=>"Dekorasi"
];
foreach($kategori as $id=>$nama){
    $img=strtolower(str_replace(' ','_',$nama)).".jpg";
    echo "
    <div class='furniture-item'>
        <img src='gambar/$img'>
        <span>$nama</span>
        <a class='more-info' href='kategori.php?id=$id'>More Info</a>
    </div>";
}
?>
</div>
</section>

<script>
/* DARK MODE */
const toggle=document.getElementById("darkToggle");
if(localStorage.getItem("dark")==="on"){
    document.body.classList.add("dark");
    toggle.textContent="☀️";
}
toggle.onclick=()=>{
    document.body.classList.toggle("dark");
    toggle.textContent=document.body.classList.contains("dark")?"☀️":"🌙";
    localStorage.setItem("dark",
        document.body.classList.contains("dark")?"on":"off"
    );
};

/* HAMBURGER + DROPDOWN BOUNCE SPRING */
const menuBtn=document.getElementById("menuBtn");
const menu=document.getElementById("menu");
menuBtn.onclick=(e)=>{
    e.stopPropagation();
    menuBtn.classList.toggle("active");
    menu.classList.toggle("show");
};
document.onclick=()=>{
    menuBtn.classList.remove("active");
    menu.classList.remove("show");
};
</script>

<?php if(isset($_SESSION['flash_msg'])): ?>
<div class="alert-login">
    <?= $_SESSION['flash_msg']; ?>
</div>
<?php unset($_SESSION['flash_msg']); endif; ?>
</body>


</html>

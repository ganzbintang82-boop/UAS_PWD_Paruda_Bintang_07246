<?php
session_name('FurnitureParuda');
session_start();
include "koneksi.php";

/* ================= LOGIN ================= */
$user_id = $_SESSION['user_id'] ?? null;
$user_nama = $_SESSION['user_nama'] ?? null;
$username = $_SESSION['username'] ?? null;

/* ================= ID KATEGORI ================= */
$id_kategori = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kategori_list = [
    1=>"Kursi",2=>"Meja",3=>"Sofa",4=>"Lemari",
    5=>"Tempat Tidur",6=>"Rak",7=>"Meja Makan",8=>"Dekorasi"
];

if(!isset($kategori_list[$id_kategori])){
    echo "<h2 style='text-align:center;margin-top:50px'>Kategori tidak ditemukan</h2>";
    exit;
}

/* ================= DATA GAMBAR ================= */
$gambar_kategori = [
    1=>["gambar/kursi1.jpg","gambar/kursi2.jpg","gambar/kursi3.jpg"],
    2=>["gambar/meja1.jpg","gambar/meja2.jpg","gambar/meja3.jpg"],
    3=>["gambar/sofa1.jpg","gambar/sofa2.jpg","gambar/sofa3.jpg"],
    4=>["gambar/lemari1.jpg","gambar/lemari2.jpg","gambar/lemari3.jpg"],
    5=>["gambar/tempattidur1.jpg","gambar/tempattidur2.jpg","gambar/tempattidur3.jpg"],
    6=>["gambar/rak1.jpg","gambar/rak2.jpg","gambar/rak3.jpg"],
    7=>["gambar/mejamakan1.jpg","gambar/mejamakan2.jpg","gambar/mejamakan3.jpg"],
    8=>["gambar/dekorasi1.jpg","gambar/dekorasi2.jpg","gambar/dekorasi3.jpg"]
];

/* ================= DATA PRODUK ================= */
$produk_data = [
    1=>[
        ["nama"=>"Kursi Kayu Solid","warna"=>"Cokelat","stok"=>10,"harga"=>500000],
        ["nama"=>"Kursi Rotan Elegan","warna"=>"Natural","stok"=>5,"harga"=>650000],
        ["nama"=>"Kursi Kantor Modern","warna"=>"Hitam","stok"=>7,"harga"=>750000]
    ],
    2=>[
        ["nama"=>"Meja Makan Kayu Jati","warna"=>"Natural","stok"=>3,"harga"=>1500000],
        ["nama"=>"Meja Kopi Minimalis","warna"=>"Putih","stok"=>8,"harga"=>850000],
        ["nama"=>"Meja Kerja Modern","warna"=>"Hitam","stok"=>4,"harga"=>1200000]
    ],
    3=>[
        ["nama"=>"Sofa 3-Seater","warna"=>"Cokelat","stok"=>2,"harga"=>3500000],
        ["nama"=>"Sofa L-Shape","warna"=>"Abu-abu","stok"=>1,"harga"=>4200000],
        ["nama"=>"Sofa Single","warna"=>"Biru","stok"=>5,"harga"=>1800000]
    ],
    4=>[
        ["nama"=>"Lemari Pakaian Minimalis","warna"=>"Cokelat","stok"=>3,"harga"=>2500000],
        ["nama"=>"Lemari 2 Pintu Modern","warna"=>"Putih","stok"=>5,"harga"=>2000000],
        ["nama"=>"Lemari Anak","warna"=>"Pink","stok"=>4,"harga"=>1500000]
    ],
    5=>[
        ["nama"=>"Tempat Tidur King Size","warna"=>"Cokelat","stok"=>2,"harga"=>4000000],
        ["nama"=>"Tempat Tidur Queen Size","warna"=>"Putih","stok"=>3,"harga"=>3500000],
        ["nama"=>"Tempat Tidur Single","warna"=>"Cokelat","stok"=>5,"harga"=>2000000]
    ],
    6=>[
        ["nama"=>"Rak Buku Minimalis","warna"=>"Cokelat","stok"=>6,"harga"=>750000],
        ["nama"=>"Rak Besi Industrial","warna"=>"Hitam","stok"=>4,"harga"=>900000],
        ["nama"=>"Rak Dinding Kayu","warna"=>"Natural","stok"=>3,"harga"=>1200000]
    ],
    7=>[
        ["nama"=>"Meja Makan 6 Kursi","warna"=>"Cokelat","stok"=>3,"harga"=>2200000],
        ["nama"=>"Meja Makan Bulat","warna"=>"Putih","stok"=>4,"harga"=>1800000],
        ["nama"=>"Meja Makan Lipat","warna"=>"Cokelat","stok"=>5,"harga"=>1500000]
    ],
    8=>[
        ["nama"=>"Dekorasi Dinding Kayu","warna"=>"Cokelat","stok"=>10,"harga"=>500000],
        ["nama"=>"Vas Bunga Modern","warna"=>"Putih","stok"=>8,"harga"=>350000],
        ["nama"=>"Lampu Hias","warna"=>"Emas","stok"=>6,"harga"=>400000]
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $kategori_list[$id_kategori] ?></title>

<style>
:root{
    --pulse-speed: 4.8s;   /* lebih kecil = lebih cepat */
    --glow-width: 2px;
}

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:url('gambar/rumah.jpeg') center/cover no-repeat fixed;
}

.navbar{
    background:rgba(255,255,255,.95);
    padding:16px 28px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.backButton{
    background:#8b5a2b;
    color:white;
    padding:6px 16px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}

h1{
    text-align:center;
    margin:35px 0;
    color:#fff;
    text-shadow:0 0 10px rgba(255,180,100,.9);
}

.products{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
    padding-bottom:80px;
}

/* ================= ANIMASI PULSE ================= */
@keyframes softPulse{
    0%{opacity:.35;filter:blur(6px);background-position:0% 50%;}
    50%{opacity:.9;filter:blur(10px);background-position:100% 50%;}
    100%{opacity:.35;filter:blur(6px);background-position:0% 50%;}
}

/* ================= KOTAK PRODUK ================= */
.product{
    width:300px;
    background:white;
    border-radius:22px;
    overflow:hidden;
    position:relative;
    transition:transform .45s cubic-bezier(.4,0,.2,1), box-shadow .45s ease;
    box-shadow:0 18px 40px rgba(0,0,0,.3);
}

/* BORDER GLOW PINGGIR SAJA */
.product::before{
    content:'';
    position:absolute;
    inset:0;
    border-radius:22px;
    padding:var(--glow-width);
    background:linear-gradient(
        270deg,
        rgba(255,190,120,.95),
        rgba(200,140,90,.9),
        rgba(255,210,150,.95),
        rgba(255,180,120,.95)
    );
    background-size:300% 300%;
    -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite:xor;
            mask-composite:exclude;
    opacity:0;
    pointer-events:none;
}

/* Hover + Mobile Tap */
.product:hover::before,
.product:active::before,
.product:focus-visible::before{
    opacity:1;
    animation:softPulse var(--pulse-speed) ease-in-out infinite;
}

.product:hover,
.product:active{
    transform:translateY(-16px) scale(1.02);
    box-shadow:
        0 28px 60px rgba(0,0,0,.45),
        0 0 18px rgba(255,190,120,.35);
}

.product img{
    width:100%;
    height:230px;
    object-fit:cover;
    transition:transform .6s ease;
}

.product:hover img{
    transform:scale(1.08);
}

.product-body{
    padding:18px;
}

.price{
    font-size:22px;
    font-weight:900;
    color:#2e7d32;
}

.btn-cart{
    margin-top:8px;
    padding:8px 16px;
    border:none;
    border-radius:16px;
    color:white;
    font-weight:800;
    cursor:pointer;
    background:linear-gradient(135deg,#8b5a2b,#c79081);
    transition:.3s;
}

.btn-cart:hover{
    transform:translateY(-2px);
    box-shadow:0 0 18px rgba(255,200,140,.8);
}
</style>
</head>

<body>

<div class="navbar">
    <strong>🪑 <?= $kategori_list[$id_kategori] ?></strong>
    <a href="home.php" class="backButton">⬅ Kembali</a>
</div>

<h1><?= $kategori_list[$id_kategori] ?></h1>

<div class="products">
<?php foreach($gambar_kategori[$id_kategori] as $i=>$img):
$p = $produk_data[$id_kategori][$i]; ?>
<div class="product" tabindex="0">
    <img src="<?= $img ?>">
    <div class="product-body">
        <h4><?= $p['nama'] ?></h4>
        <div><?= $p['warna'] ?> • Stok <?= $p['stok'] ?></div>
        <div class="price">Rp <?= number_format($p['harga'],0,',','.') ?></div>

        <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="id" value="<?= md5($p['nama']) ?>">
            <input type="hidden" name="name" value="<?= $p['nama'] ?>">
            <input type="hidden" name="price" value="<?= $p['harga'] ?>">
            <input type="hidden" name="qty" value="1">
            <button class="btn-cart">🛒 Masukkan Keranjang</button>
        </form>
    </div>
</div>
<?php endforeach; ?>
</div>

</body>
</html>

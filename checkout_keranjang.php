<?php
session_name('FurnitureParuda');
session_start();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die("Keranjang kosong");
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

/* ==============================
   JIKA BELUM SUBMIT → FORM
============================== */
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<style>
/* ===== ANIMATION ===== */
@keyframes fadeUp{
    from{ opacity:0; transform:translateY(18px); }
    to{ opacity:1; transform:translateY(0); }
}

body{
    background:#020617;
    color:white;
    font-family:'Segoe UI',sans-serif;
}

/* ===== CONTAINER ===== */
.container{
    max-width:520px;
    margin:70px auto;
    background:#0f172a;
    padding:36px;
    border-radius:22px;
    box-shadow:0 25px 60px rgba(0,0,0,.65);
    animation:fadeUp .8s ease forwards;
}

/* ===== TITLE ===== */
h2{
    text-align:center;
    font-size:28px;
    font-weight:700;
    margin-bottom:24px;
    background:linear-gradient(135deg,#8b5a2b,#c79081);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 18px rgba(139,90,43,.55);
}

/* ===== INPUT ===== */
label{
    font-size:13px;
    color:#94a3b8;
    margin-top:16px;
    display:block;
}

input, textarea{
    width:100%;
    margin-top:6px;
    padding:14px;
    border-radius:14px;
    background:#020617;
    border:1px solid #1e293b;
    color:white;
    font-size:15px;
    transition:.3s;
}

input:focus, textarea:focus{
    outline:none;
    border-color:#c79081;
    box-shadow:0 0 0 2px rgba(199,144,129,.25);
}

/* ===== TOTAL ===== */
.total{
    margin-top:26px;
    text-align:right;
    font-size:22px;
    font-weight:700;
    background:linear-gradient(135deg,#8b5a2b,#c79081);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* ===== BUTTON ===== */
.btn-pay{
    width:100%;
    margin-top:30px;
    padding:17px;
    border-radius:18px;
    background:linear-gradient(135deg,#8b5a2b,#c79081);
    color:white;
    font-size:18px;
    font-weight:700;
    border:none;
    cursor:pointer;
    letter-spacing:1px;
    box-shadow:
        0 0 16px rgba(139,90,43,.45),
        0 18px 45px rgba(0,0,0,.6);
    transition:.3s ease;
}

.btn-pay:hover{
    transform:translateY(-2px);
    box-shadow:
        0 0 26px rgba(199,144,129,.6),
        0 28px 55px rgba(0,0,0,.75);
}
</style>
</head>

<body>

<div class="container">
    <h2>📦 Data Pengiriman</h2>

    <form method="post">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>No HP / WhatsApp</label>
        <input type="text" name="hp" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Alamat Lengkap</label>
        <textarea name="alamat" rows="4" required></textarea>

        <div class="total">
            Total Bayar: Rp <?= number_format($total,0,',','.') ?>
        </div>

        <button type="submit" class="btn-pay">
            💳 Bayar Sekarang
        </button>
    </form>
</div>

</body>
</html>
<?php
exit;
}


/* ==============================
   JIKA SUDAH SUBMIT → SUKSES
============================== */

$nama   = $_POST['nama'];
$hp     = $_POST['hp'];
$email  = $_POST['email'];
$alamat = $_POST['alamat'];

$_SESSION['invoice'] = [
    'nama'   => $nama,
    'hp'     => $hp,
    'email'  => $email,
    'alamat' => $alamat,
    'cart'   => $cart,
    'total'  => $total,
    'tanggal'=> date('d F Y')
];

unset($_SESSION['cart']);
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
    background:#0ea5e9;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
}
.btn-home{
    background:#4f46e5;
}
</style>
</head>

<body>

<div class="box">
    <div class="success">✅ Transaksi Berhasil</div>

    <p>Terima kasih, <b><?= htmlspecialchars($nama) ?></b></p>
    <p>Total Pembayaran:</p>
    <h2>Rp <?= number_format($total,0,',','.') ?></h2>

    <a href="invoice.php" class="btn">🖨 Cetak / Simpan PDF</a>
    <a href="home.php" class="btn btn-home">🏠 Kembali ke Beranda</a>
</div>

</body>
</html>

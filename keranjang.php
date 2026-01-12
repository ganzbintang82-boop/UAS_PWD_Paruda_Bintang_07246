<?php
session_name('FurnitureParuda');
session_start();


/* ===== HAPUS ITEM ===== */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['cart'][$id]);
    header("Location: keranjang.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja</title>

<style>

/* ===== ANIMATION ===== */
@keyframes titleGlow{
    from{
        opacity:0;
        transform:translateY(-10px);
        text-shadow:0 0 0 rgba(139,90,43,0);
    }
    to{
        opacity:1;
        transform:translateY(0);
        text-shadow:0 0 18px rgba(139,90,43,.55);
    }
}

@keyframes dividerGlow{
    from{
        opacity:0;
        width:40px;
        box-shadow:0 0 0 rgba(139,90,43,0);
    }
    to{
        opacity:1;
        width:140px;
        box-shadow:0 0 18px rgba(139,90,43,.6);
    }
}

body{
    background:#020617;
    color:white;
    font-family:'Segoe UI',sans-serif;
}
.container{
    max-width:1000px;
    margin:50px auto;
    background:#0f172a;
    padding:30px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.6);
}
h2{
    text-align:center;
    margin-bottom:18px;

    font-size:32px;
    font-weight:700;

    background:linear-gradient(135deg,#8b5a2b,#c79081);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;

    text-shadow:0 0 18px rgba(139,90,43,.55);

    animation:titleGlow 1.4s ease forwards;
}

/* ===== DIVIDER GRADIENT ===== */
h2::after{
    content:"";
    display:block;
    width:140px;
    height:4px;
    margin:16px auto 0;

    border-radius:10px;
    background:linear-gradient(90deg,
        transparent,
        #8b5a2b,
        #c79081,
        #8b5a2b,
        transparent
    );

    box-shadow:0 0 18px rgba(139,90,43,.6);
    animation:dividerGlow 1.6s ease forwards;
}

table{
    width:100%;
    border-collapse:collapse;
}
th, td{
    padding:14px;
    border-bottom:1px solid #1e293b;
    text-align:center;
}
th{
    color:#38bdf8;
    font-size:14px;
}
td{
    font-size:15px;
}
.total{
    text-align:right;
    font-size:24px;
    font-weight:700;
    padding-top:25px;

    background:linear-gradient(135deg,#8b5a2b,#c79081);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    text-shadow:0 0 14px rgba(139,90,43,.55);
}

.btn{
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
}
.btn-delete{
    background:#ef4444;
    color:white;
}
/* ===== TOMBOL CHECKOUT (SAMA DENGAN BAYAR SEKARANG) ===== */
.btn-checkout{
    display:block;
    width:100%;
    padding:17px;
    margin-top:30px;
    border-radius:18px;
    text-align:center;
    text-decoration:none;

    background:linear-gradient(135deg,#8b5a2b,#c79081);
    color:white;

    font-size:18px;
    font-weight:700;
    letter-spacing:1px;

    box-shadow:
        0 0 16px rgba(139,90,43,.45),
        0 18px 45px rgba(0,0,0,.6);

    transition:.3s ease;
}

.btn-checkout:hover{
    transform:translateY(-2px);
    box-shadow:
        0 0 26px rgba(199,144,129,.6),
        0 28px 55px rgba(0,0,0,.75);
}

/* ===== TOMBOL BELANJA LAGI (SECONDARY PREMIUM) ===== */
.btn-belanja{
    display:block;
    width:100%;
    margin-top:16px;
    padding:15px;
    text-align:center;
    text-decoration:none;

    font-size:16px;
    font-weight:600;
    letter-spacing:.5px;

    color:#e5e7eb;
    background:rgba(255,255,255,.03);

    border-radius:18px;
    border:1px solid rgba(199,144,129,.45);

    backdrop-filter:blur(10px);

    box-shadow:
        inset 0 0 0 1px rgba(255,255,255,.05),
        0 10px 25px rgba(0,0,0,.45);

    transition:.3s ease;
}

.btn-belanja:hover{
    background:rgba(199,144,129,.12);
    color:white;
    transform:translateY(-1px);
    box-shadow:
        inset 0 0 0 1px rgba(199,144,129,.65),
        0 18px 40px rgba(0,0,0,.6);
}

.empty{
    text-align:center;
    padding:50px 20px;
    color:#94a3b8;
}
.btn-start{
    display:inline-block;
    margin-top:25px;
    padding:14px 30px;
    background:linear-gradient(135deg,#8b5a2b,#c79081);
    color:white;
    font-weight:700;
    border-radius:16px;
    text-decoration:none;
    box-shadow:0 10px 30px rgba(139,90,43,.5);
}
</style>
</head>
<body>

<div class="container">
<h2>🛒 Keranjang Belanja</h2>

<?php if(empty($cart)): ?>

    <!-- ===== KERANJANG KOSONG ===== -->
    <div class="empty">
        <h3>Keranjang Anda masih kosong</h3>
        <p>Silakan mulai belanja untuk menambahkan produk.</p>

        <a href="kategori.php?id=1" class="btn-belanja">
    ← Lanjutkan Belanja
</a>
    </div>

<?php else: ?>

<table>
<thead>
<tr>
    <th>NO</th>
    <th>PRODUK</th>
    <th>HARGA</th>
    <th>QTY</th>
    <th>SUBTOTAL</th>
    <th>AKSI</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
foreach($cart as $id => $item):
    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td>Rp <?= number_format($item['price'],0,',','.') ?></td>
    <td><?= $item['qty'] ?></td>
    <td>Rp <?= number_format($subtotal,0,',','.') ?></td>
    <td>
        <a href="?hapus=<?= $id ?>" class="btn btn-delete"
           onclick="return confirm('Hapus produk ini?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

<div class="total">
    TOTAL BAYAR : Rp <?= number_format($total,0,',','.') ?>
</div>

<a href="/FurnitureParuda/checkout_keranjang.php" class="btn-checkout">
    💳 Bayar Sekarang
</a>

<a href="kategori.php?id=1" class="btn-belanja">
    🔄 Belanja Lagi
</a>

<?php endif; ?>
</div>

</body>
</html>

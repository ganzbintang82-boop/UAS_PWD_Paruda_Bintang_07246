<?php
session_name('FurnitureParuda');
session_start();

$invoice = $_SESSION['invoice'] ?? null;
if (!$invoice) {
    die("Invoice tidak tersedia.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice</title>

<script>
window.onload = function () {
    window.print();
};
</script>

<style>
body{
    font-family:Arial;
}
.invoice{
    width:800px;
    margin:auto;
}
h1{
    text-align:center;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th{
    background:#f1f5f9;
}
.total{
    text-align:right;
    font-weight:bold;
}
@media print{
    button{display:none;}
}
</style>
</head>

<body>

<div class="invoice">
<h1>INVOICE</h1>

<p>
<b>Nama:</b> <?= $invoice['nama'] ?><br>
<b>Email:</b> <?= $invoice['email'] ?><br>
<b>Tanggal:</b> <?= $invoice['tanggal'] ?>
</p>

<table>
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>

<?php foreach ($invoice['cart'] as $item): ?>
<tr>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td>Rp <?= number_format($item['price'],0,',','.') ?></td>
    <td><?= $item['qty'] ?></td>
    <td>Rp <?= number_format($item['price']*$item['qty'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>

<tr>
    <td colspan="3" class="total">TOTAL</td>
    <td><b>Rp <?= number_format($invoice['total'],0,',','.') ?></b></td>
</tr>
</table>

</div>

</body>
</html>

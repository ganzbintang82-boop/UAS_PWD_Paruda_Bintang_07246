<?php
session_name('FurnitureParuda');
session_start();
include "koneksi.php";

/* ================= VALIDASI ID ================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID pesanan tidak valid');
        window.location='kategori.php';
    </script>";
    exit;
}

$id = (int)$_GET['id'];

/* ================= AMBIL DATA PESANAN ================= */
$query = mysqli_query($koneksi,"
    SELECT * FROM tabel_penjualan
    WHERE id='$id'
    LIMIT 1
");

$order = mysqli_fetch_assoc($query);

if (!$order) {
    echo "<script>
        alert('Pesanan tidak ditemukan');
        window.location='kategori.php';
    </script>";
    exit;
}

/* ================= CEK STATUS ================= */
if ($order['status_pembayaran'] === 'Lunas') {
    echo "<script>
        alert('Pesanan ini sudah lunas');
        window.location='kategori.php';
    </script>";
    exit;
}

/* ================= PROSES UPLOAD BUKTI ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['bukti'])) {
        echo "<script>alert('File tidak ditemukan');</script>";
    } else {

        $file = $_FILES['bukti'];
        $allowed = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format file harus JPG atau PNG');</script>";
        } else {

            if (!is_dir('bukti')) {
                mkdir('bukti', 0755, true);
            }

            $namaFile = 'bukti_'.$id.'_'.time().'.'.$ext;
            $path = 'bukti/'.$namaFile;

            move_uploaded_file($file['tmp_name'], $path);

            mysqli_query($koneksi,"
                UPDATE tabel_penjualan SET
                    bukti_pembayaran='$namaFile',
                    status_pembayaran='Pending Verifikasi'
                WHERE id='$id'
            ");

            echo "<script>
                alert('Transaksi Berhasil!');
                window.location='kategori.php';
            </script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#0f172a;
            color:#e5e7eb;
        }
        .bayar-box{
            max-width:500px;
            margin:60px auto;
            padding:30px;
            background:rgba(255,255,255,.08);
            backdrop-filter:blur(14px);
            border-radius:18px;
            box-shadow:0 0 30px rgba(34,197,94,.25);
        }
        h2{
            text-align:center;
            margin-bottom:20px;
        }
        .detail-bayar p{
            margin:6px 0;
        }
        .detail-bayar h3{
            margin-top:15px;
            color:#4ade80;
        }
        .rekening{
            margin-top:15px;
            font-size:14px;
        }
        form{
            margin-top:20px;
        }
        input[type=file]{
            width:100%;
            margin-top:6px;
            padding:8px;
            border-radius:8px;
            background:#020617;
            color:#fff;
            border:1px solid rgba(255,255,255,.2);
        }
        .btn-kirim{
            width:100%;
            margin-top:15px;
            padding:12px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#22c55e,#16a34a);
            color:#fff;
            font-size:16px;
            cursor:pointer;
            transition:.3s;
        }
        .btn-kirim:hover{
            transform:translateY(-2px);
            box-shadow:0 0 20px rgba(34,197,94,.6);
        }
        .back-link{
            display:block;
            text-align:center;
            margin-top:20px;
            color:#93c5fd;
            text-decoration:none;
        }
        .back-link:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="bayar-box">
    <h2>💸 Konfirmasi Pembayaran</h2>

    <div class="detail-bayar">
        <p>ID Pesanan: <strong>#<?= $order['id']; ?></strong></p>
        <p>Produk: <?= $order['nama_produk']; ?></p>
        <h3>Total Tagihan: Rp <?= number_format($order['harga']); ?></h3>
    </div>

    <div class="rekening">
        <p><strong>Transfer ke:</strong></p>
        <p>BCA : 123-456-7890</p>
        <p>Mandiri : 098-765-4321</p>
        <p>OVO / Gopay : 0812-3456-7890</p>
        <p>a.n Furniture Star</p>
    </div>

    <form method="post" enctype="multipart/form-data">
        <label>Upload Bukti Transfer (JPG / PNG)</label>
        <input type="file" name="bukti" accept=".jpg,.jpeg,.png" required>
        <button class="btn-kirim">Kirim Bukti Pembayaran</button>
    </form>

    <a href="kategori.php" class="back-link">← Kembali ke Kategori</a>
</div>

</body>
</html>

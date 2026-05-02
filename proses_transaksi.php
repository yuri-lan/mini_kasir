<?php
include "koneksi.php";

function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * ($diskon / 100));
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

$harga = 0;
$diskon = 0;
$bayar = 0;
$total = 0;
$kembalian = 0;

if (isset($_POST['harga'])) {
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'] ?: 0;
    $bayar = $_POST['bayar'];

    $total = hitungDiskon($harga, $diskon);
    $kembalian = hitungKembalian($bayar, $total);

    if ($bayar < $total) {
        echo "<script>alert('Uang tidak cukup!'); window.location='kasir.php';</script>";
        exit;
    }

    mysqli_query($conn, "INSERT INTO transaksi (tanggal, total, bayar, kembalian, user_id) 
    VALUES (NOW(), '$total', '$bayar', '$kembalian', '1')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 text-center">
    <h3>Transaksi Berhasil ✅</h3>

    <button class="btn btn-success mt-3" data-bs-toggle="modal" data-bs-target="#strukModal">
        Lihat Struk
    </button>

    <br><br>
    <a href="kasir.php" class="btn btn-primary">Kembali</a>
</div>

<!-- MODAL -->
<div class="modal fade" id="strukModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">🧾 Struk</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Harga: Rp <?= number_format($harga) ?></p>
        <p>Diskon: <?= $diskon ?>%</p>
        <hr>
        <p><strong>Total: Rp <?= number_format($total) ?></strong></p>
        <p>Bayar: Rp <?= number_format($bayar) ?></p>
        <p><strong>Kembalian: Rp <?= number_format($kembalian) ?></strong></p>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
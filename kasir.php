<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Mini Kasir</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #d4fc79, #96e6a1);
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background: #16a34a;
        }
        .card {
            border-radius: 20px;
            border: none;
        }
        .btn-success {
            background: #16a34a;
            border: none;
        }
        .btn-success:hover {
            background: #15803d;
        }
        .container-box {
            min-height: 100vh;
        }
    </style>
</head>

<body>

<nav class="navbar px-4">
    <span class="navbar-brand text-white">🌿 Mini Kasir</span>
</nav>

<div class="container d-flex justify-content-center align-items-center container-box">

    <div class="card p-4 shadow" style="width: 420px;">

        <h3 class="text-center mb-4">
            <i class="bi bi-cart-fill"></i> Transaksi
        </h3>

        <form method="POST" action="proses_transaksi.php">

            <div class="mb-3">
                <label>Pilih Barang</label>
                <select name="harga" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php
                    $data = mysqli_query($conn, "SELECT * FROM barang");
                    while ($d = mysqli_fetch_array($data)) {
                        echo "<option value='".$d['harga']."'>";
                        echo $d['nama_barang']." - Rp ".number_format($d['harga']);
                        echo "</option>";
                    }
                    ?>
                </select>
            </div>

            <input type="number" name="diskon" class="form-control mb-3" placeholder="Diskon (%)">
            <input type="number" name="bayar" class="form-control mb-3" placeholder="Bayar" required>

            <button class="btn btn-success w-100">
                <i class="bi bi-cash-stack"></i> Proses
            </button>
        </form>

        <hr>

        <a href="tampil_transaksi.php" class="btn btn-info w-100 mb-2">Laporan</a>
        <a href="logout.php" class="btn btn-danger w-100">Logout</a>

    </div>

</div>

</body>
</html>
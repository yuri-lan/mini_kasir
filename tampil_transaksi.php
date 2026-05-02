<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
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

        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        .table th {
            background: #bbf7d0;
        }

        .btn-success {
            background: #16a34a;
            border: none;
        }

        .btn-success:hover {
            background: #15803d;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar px-4">
    <span class="navbar-brand text-white">🌿 Mini Kasir</span>
</nav>

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h3 class="mb-4">
            <i class="bi bi-bar-chart-line"></i> Laporan Transaksi
        </h3>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM transaksi");
        ?>

        <table class="table table-bordered">
            <tr>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
                <th>Tanggal</th>
            </tr>

            <?php while ($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td>Rp <?= number_format($d['total']) ?></td>
                <td>Rp <?= number_format($d['bayar']) ?></td>
                <td>Rp <?= number_format($d['kembalian']) ?></td>
                <td><?= $d['tanggal'] ?></td>
            </tr>
            <?php } ?>

        </table>

        <a href="kasir.php" class="btn btn-success mt-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

    </div>

</div>

</body>
</html>
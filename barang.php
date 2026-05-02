<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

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

        .btn-success {
            background: #16a34a;
            border: none;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        .container-box {
            min-height: 100vh;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar px-4">
    <span class="navbar-brand text-white">🌿 Mini Kasir</span>
</nav>

<div class="container mt-5">

    <!-- FORM TAMBAH -->
    <div class="card p-4 shadow mb-4">
        <h4 class="mb-3">
            <i class="bi bi-box-seam"></i> Tambah Barang
        </h4>

        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Barang" class="form-control mb-2" required>
            <input type="number" name="harga" placeholder="Harga" class="form-control mb-2" required>
            <input type="number" name="stok" placeholder="Stok" class="form-control mb-3" required>

            <button class="btn btn-success w-100">
                <i class="bi bi-plus-circle"></i> Simpan
            </button>
        </form>
    </div>

<?php
if (isset($_POST['nama'])) {
    mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) 
    VALUES ('$_POST[nama]', '$_POST[harga]', '$_POST[stok]')");
}

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

    <!-- TABEL -->
    <div class="card p-4 shadow">
        <h4 class="mb-3">
            <i class="bi bi-table"></i> Data Barang
        </h4>

        <table class="table table-bordered">
            <tr class="table-success">
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php while ($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $d['nama_barang'] ?></td>
                <td>Rp <?= number_format($d['harga']) ?></td>
                <td><?= $d['stok'] ?></td>
                <td>
                    <a href="hapus_barang.php?id=<?= $d['id_barang'] ?>" 
                       class="btn btn-danger btn-sm">
                       <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
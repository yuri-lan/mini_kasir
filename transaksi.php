<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #d4fc79, #96e6a1);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 20px;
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

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card p-4 shadow" style="width: 350px;">

        <h3 class="text-center mb-4">🌿 Transaksi</h3>

        <form method="POST" action="proses_transaksi.php">

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Diskon (%)</label>
                <input type="number" name="diskon" class="form-control">
            </div>

            <div class="mb-3">
                <label>Bayar</label>
                <input type="number" name="bayar" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Proses
            </button>

        </form>

    </div>

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Mini Kasir</title>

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

        .login-box {
            max-width: 400px;
            margin: 80px auto;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar px-4">
    <span class="navbar-brand text-white">
        🌿 Mini Kasir
    </span>
</nav>

<div class="container">

    <div class="card p-4 shadow login-box">

        <h3 class="text-center mb-4">
            <i class="bi bi-person-circle"></i> Login
        </h3>

        <form method="POST" action="proses_login.php">
            
            <div class="mb-2">
                <input type="text" name="username" placeholder="Username" class="form-control">
            </div>

            <div class="mb-3">
                <input type="password" name="password" placeholder="Password" class="form-control">
            </div>

            <button class="btn btn-success w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

        </form>

    </div>

</div>

</body>
</html>
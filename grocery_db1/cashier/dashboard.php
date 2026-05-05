<?php
include('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cashier Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .card {
            border-radius: 15px;
            transition: 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .icon {
            font-size: 40px;
        }
        .navbar {
            background: #343a40;
        }
        .navbar h4 {
            color: white;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar px-3">
    <h4>💰 Cashier Panel</h4>

</nav>

<div class="container mt-4">

    <h3 class="mb-4">Welcome, Cashier 👋</h3>

    <div class="row">

        <!-- MANAGE ORDERS -->
        <div class="col-md-4 mb-4">
            <a href="orders.php" class="text-decoration-none">
                <div class="card shadow-sm text-center p-4">
                    <div class="icon">🧾</div>
                    <h5 class="mt-2">Manage Orders</h5>
                    <p class="text-muted">View and complete orders</p>
                </div>
            </a>
        </div>

        <!-- STORE -->
        <div class="col-md-4 mb-4">
            <a href="../index.php" class="text-decoration-none">
                <div class="card shadow-sm text-center p-4">
                    <div class="icon">🛒</div>
                    <h5 class="mt-2">Store</h5>
                    <p class="text-muted">Browse products</p>
                </div>
            </a>
        </div>

        <!-- LOGOUT -->
        <div class="col-md-4 mb-4">
            <a href="../logout.php" class="text-decoration-none">
                <div class="card shadow-sm text-center p-4">
                    <div class="icon">🚪</div>
                    <h5 class="mt-2">Logout</h5>
                    <p class="text-muted">Exit system</p>
                </div>
            </a>
        </div>

    </div>

</div>

</body>
</html>
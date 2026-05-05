<?php
include('../includes/db.php');

// Allow admin + cashier
if (!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'cashier')) {

    header("Location: ../index.php");
    exit();
}

// Get orders
$result = mysqli_query($conn, "
    SELECT o.*, u.name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f5f5; }
        .card { border-radius: 12px; }
        .item { font-size: 14px; }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📦 Manage Orders</h2>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="../index.php" class="btn btn-dark btn-sm">Store</a>
        </div>
    </div>

    <!-- ORDERS -->
    <?php while ($order = mysqli_fetch_assoc($result)): ?>

        <div class="card shadow-sm mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <!-- LEFT -->
                    <div>
                        <h5>Order #<?php echo $order['id']; ?></h5>
                        <p class="mb-1"><strong>Customer:</strong> <?php echo $order['name']; ?></p>
                        <p class="mb-1"><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
                    </div>

                    <!-- RIGHT -->
                    <div class="text-end">
                        <h5 class="text-success">₱<?php echo number_format($order['total_price'], 2); ?></h5>

                        <?php if ($order['status'] == 'pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span><br>

                            <a href="update-status.php?id=<?php echo $order['id']; ?>&status=completed" 
                               class="btn btn-success btn-sm mt-2">
                                Mark as Completed
                            </a>

                        <?php else: ?>
                            <span class="badge bg-success">Completed</span>
                        <?php endif; ?>
                    </div>

                </div>

                <hr>

                <!-- ITEMS -->
                <h6>Items:</h6>

                <?php
                $stmt = mysqli_prepare($conn, "
                    SELECT p.name, oi.quantity, oi.subtotal
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                ");
                mysqli_stmt_bind_param($stmt, "i", $order['id']);
                mysqli_stmt_execute($stmt);
                $items = mysqli_stmt_get_result($stmt);
                ?>

                <ul class="list-group">
                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                        <li class="list-group-item d-flex justify-content-between item">
                            <span>
                                <?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)
                            </span>
                            <span>₱<?php echo number_format($item['subtotal'], 2); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>

            </div>
        </div>

    <?php endwhile; ?>

</div>

</body>
</html>
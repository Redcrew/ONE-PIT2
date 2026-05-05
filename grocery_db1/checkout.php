<?php
include('includes/db.php');

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check cart
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;
$items = [];

// =====================
// GET CART DETAILS
// =====================
foreach ($_SESSION['cart'] as $id => $qty) {

    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;

    $items[] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'qty' => $qty,
        'subtotal' => $subtotal
    ];
}

// =====================
// PLACE ORDER
// =====================
if (isset($_POST['place_order'])) {

    // Insert order
    $stmt = mysqli_prepare($conn, "
        INSERT INTO orders (user_id, total_price, status)
        VALUES (?, ?, 'pending')
    ");
    mysqli_stmt_bind_param($stmt, "id", $user_id, $total);
    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);

    // Insert items + update stock
    foreach ($_SESSION['cart'] as $id => $qty) {

        $stmt = mysqli_prepare($conn, "SELECT price, stock FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);

        $subtotal = $product['price'] * $qty;

        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, quantity, subtotal)
            VALUES ($order_id, $id, $qty, $subtotal)
        ");

        $new_stock = $product['stock'] - $qty;

        mysqli_query($conn, "
            UPDATE products SET stock = $new_stock WHERE id = $id
        ");
    }

    unset($_SESSION['cart']);

    header("Location: orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f5f5; }
        .card { border-radius: 12px; }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🧾 Checkout</h2>
        <a href="cart.php" class="btn btn-secondary">← Back to Cart</a>
    </div>

    <div class="row">

        <!-- ORDER ITEMS -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Order Summary
                </div>

                <div class="card-body">

                    <table class="table">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>

                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td>₱<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['qty']; ?></td>
                            <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>

                </div>
            </div>
        </div>

        <!-- TOTAL -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">

                    <h4>Total</h4>
                    <h2 class="text-success">₱<?php echo number_format($total, 2); ?></h2>

                    <form method="POST">
                        <button name="place_order" class="btn btn-success w-100 mt-3">
                            Place Order
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
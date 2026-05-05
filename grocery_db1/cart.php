<?php
include('includes/db.php');

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ADD TO CART
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit();
}

// REMOVE
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f5f5; }
        .card { border-radius: 12px; }
        .old-price {
            text-decoration: line-through;
            color: gray;
            font-size: 12px;
        }
        .new-price {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🛒 Your Cart</h2>
        <a href="index.php" class="btn btn-secondary">← Continue Shopping</a>
    </div>

    <div class="row">

        <!-- CART TABLE -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Cart Items
                </div>

                <div class="card-body">

                    <?php if (!empty($_SESSION['cart'])): ?>

                    <table class="table table-bordered align-middle text-center">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>

                        <?php foreach ($_SESSION['cart'] as $id => $qty): ?>

                        <?php
                        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, "i", $id);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        $product = mysqli_fetch_assoc($result);

                        $price = $product['price'];
                        $final_price = $price;

                        // DISCOUNT
                        $discount_query = mysqli_query($conn, "
                            SELECT * FROM discounts WHERE product_id = $id
                        ");

                        if (mysqli_num_rows($discount_query) > 0) {
                            $discount = mysqli_fetch_assoc($discount_query);
                            $percent = $discount['discount_percent'];
                            $final_price = $price - ($price * $percent / 100);
                        }

                        $subtotal = $final_price * $qty;
                        $total += $subtotal;
                        ?>

                        <tr>
                            <td><?php echo $product['name']; ?></td>

                            <td>
                                <?php if ($final_price < $price): ?>
                                    <span class="old-price">₱<?php echo $price; ?></span><br>
                                    <span class="new-price">₱<?php echo number_format($final_price, 2); ?></span>
                                <?php else: ?>
                                    ₱<?php echo number_format($price, 2); ?>
                                <?php endif; ?>
                            </td>

                            <td><?php echo $qty; ?></td>

                            <td>₱<?php echo number_format($subtotal, 2); ?></td>

                            <td>
                                <a href="cart.php?remove=<?php echo $id; ?>" 
                                   class="btn btn-danger btn-sm">
                                   Remove
                                </a>
                            </td>
                        </tr>

                        <?php endforeach; ?>
                    </table>

                    <?php else: ?>
                        <p class="text-center">Your cart is empty 🛒</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- TOTAL CARD -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">

                    <h4>Total</h4>
                    <h2 class="text-success">₱<?php echo number_format($total, 2); ?></h2>

                    <?php if (!empty($_SESSION['cart'])): ?>
                        <a href="checkout.php" class="btn btn-success w-100 mt-3">
                            Proceed to Checkout
                        </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
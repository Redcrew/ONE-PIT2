<?php
include('includes/db.php');
$cart_count = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

// Fetch products
$query = "SELECT * FROM products WHERE 1";

// SEARCH
if (!empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $query .= " AND name LIKE ?";
}

// PRICE FILTER
if (!empty($_GET['min_price'])) {
    $query .= " AND price >= ?";
}

if (!empty($_GET['max_price'])) {
    $query .= " AND price <= ?";
}

// PREPARE
$stmt = mysqli_prepare($conn, $query);

// PARAMETERS
$params = [];
$types = "";

// SEARCH
if (!empty($_GET['search'])) {
    $params[] = $search;
    $types .= "s";
}

// MIN PRICE
if (!empty($_GET['min_price'])) {
    $params[] = $_GET['min_price'];
    $types .= "d";
}

// MAX PRICE
if (!empty($_GET['max_price'])) {
    $params[] = $_GET['max_price'];
    $types .= "d";
}

// Bind if needed
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Store</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f5f5; }
        .product-card {
            border-radius: 10px;
            transition: 0.2s;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        .navbar { background: #343a40; }
        .navbar a { color: white !important; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-3">
    <h4 class="text-white">🛒 Grocery Store</h4>
    <div class="ms-auto">
        <a href="cart.php" class="btn btn-warning btn-sm position-relative me-2">
    🛒 Cart

    <?php if ($cart_count > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?php echo $cart_count; ?>
        </span>
    <?php endif; ?>
</a>

        <?php if (isset($_SESSION['role'])): ?>

            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'cashier'): ?>
                <a href="cashier/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'supplier'): ?>
                <a href="supplier/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

        <?php else: ?>
            <a href="login.php" class="btn btn-light btn-sm">Login</a>
        <?php endif; ?>

    </div>
</nav>

<div class="container mt-4">

    <!-- SEARCH -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search product...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Search</button>
            </div>
        </div>
    </form>

    <!-- PRODUCTS -->
    <div class="row">

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <?php
            // 🔥 DISCOUNT LOGIC
            $price = $row['price'];
            $final_price = $price;

            $discount_query = mysqli_query($conn, "
                SELECT * FROM discounts 
                WHERE product_id = {$row['id']}
            ");

            if (mysqli_num_rows($discount_query) > 0) {
                $discount = mysqli_fetch_assoc($discount_query);
                $percent = $discount['discount_percent'];

                $final_price = $price - ($price * $percent / 100);
            }
            ?>

            <div class="col-md-3 mb-4">
                <div class="card product-card shadow-sm">

                    <img src="uploads/<?php echo $row['image']; ?>" 
                         class="card-img-top" 
                         style="height:180px; object-fit:cover;">

                    <div class="card-body text-center">

                        <!-- SALE BADGE -->
                        <?php if ($final_price < $price): ?>
                            <span class="badge bg-danger mb-2">SALE</span>
                        <?php endif; ?>

                        <h5><?php echo $row['name']; ?></h5>

                        <?php if (!empty($row['category'])): ?>
                            <span class="badge bg-info">
                                <?php echo $row['category']; ?>
                            </span>
                        <?php endif; ?>

                        <!-- PRICE -->
                        <p class="mt-2">

                        <?php if ($final_price < $price): ?>

                            <span style="text-decoration: line-through; color: gray;">
                                ₱<?php echo number_format($price, 2); ?>
                            </span><br>

                            <span style="color:red; font-weight:bold;">
                                ₱<?php echo number_format($final_price, 2); ?>
                            </span>

                        <?php else: ?>

                            ₱<?php echo number_format($price, 2); ?>

                        <?php endif; ?>

                        </p>

                        <p>Stock: <?php echo $row['stock']; ?></p>

                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                            <input type="number" name="quantity" value="1" min="1"
                                   class="form-control mb-2">

                            <button name="add_to_cart" class="btn btn-success w-100">
                                Add to Cart
                            </button>
                        </form>

                    </div>

                </div>
            </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>
<?php
include('../includes/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'supplier') {
    header("Location: ../index.php");
    exit();
}

// Fetch products
$products = mysqli_query($conn, "SELECT * FROM products");

// Fetch suppliers (users with role = supplier)
$suppliers = mysqli_query($conn, "SELECT id, name FROM suppliers");

$success = "";

if (isset($_POST['restock'])) {

    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = $_POST['quantity'];

    // Update stock
    $stmt = mysqli_prepare($conn, "
        UPDATE products 
        SET stock = stock + ?
        WHERE id = ?
    ");
    mysqli_stmt_bind_param($stmt, "ii", $quantity, $product_id);
    mysqli_stmt_execute($stmt);

    $success = "Product restocked successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restock Products</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📦 Restock Products</h2>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <!-- SUCCESS -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- CARD -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Add Stock
        </div>

        <div class="card-body">

            <form method="POST">

                <!-- PRODUCT -->
                <div class="mb-3">
                    <label>Select Product</label>
                    <select name="product_id" class="form-control" required>
                        <option value="">-- Choose Product --</option>
                        <?php while ($p = mysqli_fetch_assoc($products)): ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo $p['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- SUPPLIER -->
                <div class="mb-3">
                    <label>Select Supplier</label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Choose Supplier --</option>
                        <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo $s['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- QUANTITY -->
                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>

                <!-- BUTTON -->
                <button type="submit" name="restock" class="btn btn-success w-100">
                    Restock Product
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
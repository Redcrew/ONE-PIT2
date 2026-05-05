<?php
include('../includes/db.php');

// 🔒 Restrict access
if (!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'supplier')) {
    header("Location: ../login.php");
    exit();
}

$name = "";
$price = "";
$stock = "";
$description = "";
$success = "";
$error = "";

// Handle form
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    $image_name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if (!empty($image_name)) {
        move_uploaded_file($tmp, "../uploads/" . $image_name);
    }

    if (empty($name) || empty($price) || empty($stock)) {
        $error = "Please fill all required fields!";
    } else {

        $stmt = mysqli_prepare($conn, 
            "INSERT INTO products (name, price, stock, image, description, category) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sdisss", $name, $price, $stock, $image_name, $description, $category);

        if (mysqli_stmt_execute($stmt)) {

            include('../includes/log.php');
            add_log($conn, $_SESSION['user_id'], "Added product: $name");

            $success = "Product added successfully!";
            $name = $price = $stock = $description = "";
        } else {
            $error = "Error adding product!";
        }
    }
}

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .card {
            border-radius: 10px;
        }
        .table img {
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📦 Add Product</h2>
        <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
    </div>

    <!-- ALERTS -->
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Add New Product
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Product Name" value="<?php echo $name; ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="<?php echo $price; ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <input type="number" name="stock" class="form-control" placeholder="Stock" value="<?php echo $stock; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <input type="text" name="category" class="form-control" placeholder="Category">
                </div>

                <div class="mb-3">
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <textarea name="description" class="form-control" placeholder="Description"><?php echo $description; ?></textarea>
                </div>

                <button type="submit" name="add" class="btn btn-success w-100">
                    ➕ Add Product
                </button>

            </form>
        </div>
    </div>

    <!-- PRODUCT LIST -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Product List
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">

                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>

                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="../uploads/<?php echo $row['image']; ?>" width="60">
                        <?php endif; ?>
                    </td>

                    <td><?php echo $row['name']; ?></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['stock']; ?></td>

                    <td>
                        <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete-product.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this product?')">
                           Delete
                        </a>
                    </td>

                </tr>
                <?php endwhile; ?>

            </table>

        </div>
    </div>

    <!-- BACK -->
    <a href="../index.php" class="btn btn-outline-secondary mt-3">
        ← Back to Store
    </a>

</div>

</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories");

// Fetch suppliers for dropdown
$suppliers = $conn->query("SELECT * FROM suppliers");

// Insert stock + transaction
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    // Insert product
    $stmt = $conn->prepare("INSERT INTO products (name, category_id, supplier_id, stock, price) VALUES (?,?,?,?,?)");
    $stmt->bind_param("siiid", $name, $category_id, $supplier_id, $stock, $price);

    if ($stmt->execute()) {
        $product_id = $stmt->insert_id;

        // Insert transaction
        $total_amount = $stock * $price;
        $trans = $conn->prepare("INSERT INTO transactions (product_id, quantity, total_amount, created_at) VALUES (?,?,?,NOW())");
        $trans->bind_param("iid", $product_id, $stock, $total_amount);
        $trans->execute();

        header("Location: stocks.php");
        exit;
    } else {
        $error = "Failed to add stock!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
   
    <?php include("head.php") ?>
</head>

<body class="bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-2">
                <?php include("sidebar.php") ?>
            </div>
            <div class="col-md-10"></div>
            <div class="container mt-5">
                <div class="card shadow col-md-6 mx-auto">
                    <div class="card-body">
                        <h3 class="mb-3">➕ Add Stock (with Transaction)</h3>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                        <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Supplier</label>
                                <select name="supplier_id" class="form-select" required>
                                    <option value="">-- Select Supplier --</option>
                                    <?php while ($sup = $suppliers->fetch_assoc()): ?>
                                        <option value="<?= $sup['id']; ?>"><?= htmlspecialchars($sup['name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-success">Add Stock & Transaction</button>
                            <a href="stocks.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

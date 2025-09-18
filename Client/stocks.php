<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

// Edit product (form submit from modal)
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, stock=?, price=? WHERE id=?");
    $stmt->bind_param("sidi", $name, $stock, $price, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: stocks.php?updated=1");
    exit;
}

// Delete product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: stocks.php?deleted=1");
    exit;
}

// Fetch products
$sql = "SELECT p.id, p.name, p.stock, p.price, c.name AS category 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id DESC";
$result = $conn->query($sql);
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
            <div class="col-md-10">

                <div class="container mt-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2>📦 Stocks</h2>
                        <a href="addstock.php" class="btn btn-primary">
                            <i class="fa-solid fa-plus"></i> Add Stock
                        </a>
                    </div>

                    <!-- Success Alerts -->
                    <?php if (isset($_GET['updated'])): ?>
                        <div class="alert alert-success">✅ Product updated successfully!</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['deleted'])): ?>
                        <div class="alert alert-danger">🗑️ Product deleted successfully!</div>
                    <?php endif; ?>

                    <!-- Stocks Table -->
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Stock</th>
                                        <th>Price (₹)</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $row['id']; ?></td>
                                                <td><?= htmlspecialchars($row['name']); ?></td>
                                                <td><?= $row['category'] ?: 'Uncategorized'; ?></td>
                                                <td><?= $row['stock']; ?></td>
                                                <td><?= number_format($row['price'], 2); ?></td>
                                                <td>
                                                    <!-- Edit Button -->
                                                    <button class="btn btn-sm btn-warning" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editModal"
                                                            data-id="<?= $row['id']; ?>"
                                                            data-name="<?= htmlspecialchars($row['name']); ?>"
                                                            data-stock="<?= $row['stock']; ?>"
                                                            data-price="<?= $row['price']; ?>">
                                                        <i class="fa-solid fa-pen"></i> Edit
                                                    </button>

                                                    <!-- Delete Button -->
                                                    <a href="stocks.php?delete=<?= $row['id']; ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Are you sure you want to delete this product?');">
                                                        <i class="fa-solid fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No stock available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="stocks.php">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">✏️ Edit Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" id="edit-name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" id="edit-stock" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" step="0.01" name="price" id="edit-price" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_product" class="btn btn-warning">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script to load data in modal -->
    <script>
        var editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            document.getElementById('edit-id').value = button.getAttribute('data-id');
            document.getElementById('edit-name').value = button.getAttribute('data-name');
            document.getElementById('edit-stock').value = button.getAttribute('data-stock');
            document.getElementById('edit-price').value = button.getAttribute('data-price');
        });
    </script>

</body>
</html>

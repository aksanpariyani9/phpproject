<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

// Fetch transactions with product name
$sql = "SELECT t.id, p.name AS product_name, t.quantity, t.total_amount, t.created_at 
        FROM transactions t
        JOIN products p ON t.product_id = p.id
        ORDER BY t.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    
    <?php include("head.php") ?>
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0">
                <?php include("sidebar.php") ?>
            </div>

            <!-- Content -->
            <div class="col-md-10 p-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="mb-3">📜 Transactions</h3>

                        <?php if ($result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Total Amount (₹)</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $row['id']; ?></td>
                                                <td><?= htmlspecialchars($row['product_name']); ?></td>
                                                <td><?= $row['quantity']; ?></td>
                                                <td>₹<?= number_format($row['total_amount'], 2); ?></td>
                                                <td><?= date("d M Y h:i A", strtotime($row['created_at'])); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">No transactions found!</div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

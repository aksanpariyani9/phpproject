<?php
session_start();
include("db.php");

// Agar login nahi hai to redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// User ki company fetch karna
$company = $conn->query("SELECT * FROM registercompany WHERE user_id = $user_id")->fetch_assoc();

if ($company) {
    $company_id = $company['id'];

    // Products count
    $productCount = $conn->query("SELECT COUNT(*) AS total FROM products WHERE company_id = $company_id")->fetch_assoc()['total'];

    // Suppliers count
    $supplierCount = $conn->query("SELECT COUNT(*) AS total FROM suppliers WHERE company_id = $company_id")->fetch_assoc()['total'];

    // Categories count
    $categoryCount = $conn->query("SELECT COUNT(*) AS total FROM categories WHERE company_id = $company_id")->fetch_assoc()['total'];

    // Transactions count
    $transactionCount = $conn->query("SELECT COUNT(*) AS total FROM transactions WHERE company_id = $company_id")->fetch_assoc()['total'];
} else {
    // Agar company register nahi hai
    $company_id = null;
    $productCount = $supplierCount = $categoryCount = $transactionCount = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
   
    <?php include("head.php"); ?>
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        }
        .company-header {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        }
        .company-header img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }
        .company-header h4 {
            margin: 0;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <?php include("sidebar.php"); ?>
        </div>

        <!-- Content -->
        <div class="col-md-10 p-4">
            <?php if ($company) { ?>
                <div class="company-header">
                    <?php if (!empty($company['company_logo'])) { ?>
                        <img src="<?= htmlspecialchars($company['company_logo']) ?>" alt="Logo">
                    <?php } else { ?>
                        <img src="https://via.placeholder.com/60" alt="No Logo">
                    <?php } ?>
                    <div>
                        <h4><?= htmlspecialchars($company['company_name']); ?></h4>
                        <small><?= htmlspecialchars($company['email']); ?> | <?= htmlspecialchars($company['phone']); ?></small>
                    </div>
                </div>
            <?php } else { ?>
                <div class="alert alert-warning">
                    ⚠️ Please <a href="registercompany.php">register your company</a> to access all features.
                </div>
            <?php } ?>

            <!-- Dashboard Cards -->
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card text-center p-3 bg-light">
                        <i class="fa-solid fa-boxes-stacked fa-2x text-primary"></i>
                        <h5 class="mt-2">Products</h5>
                        <h3><?= $productCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center p-3 bg-light">
                        <i class="fa-solid fa-truck fa-2x text-success"></i>
                        <h5 class="mt-2">Suppliers</h5>
                        <h3><?= $supplierCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center p-3 bg-light">
                        <i class="fa-solid fa-list fa-2x text-warning"></i>
                        <h5 class="mt-2">Categories</h5>
                        <h3><?= $categoryCount; ?></h3>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-center p-3 bg-light">
                        <i class="fa-solid fa-right-left fa-2x text-danger"></i>
                        <h5 class="mt-2">Transactions</h5>
                        <h3><?= $transactionCount; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

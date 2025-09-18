<?php
if (!isset($_SESSION)) {
    session_start();
}
include "db.php";

// ✅ Check if company registered
$user_id = $_SESSION['user_id'] ?? 0;
$companyRegistered = false;
$companyName = "No Company Registered";
$companyLogo = "default-logo.png"; // default logo

if ($user_id) {
    $check = $conn->query("SELECT company_name, company_logo FROM registercompany WHERE user_id = '$user_id' LIMIT 1");
    if ($check && $check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $companyRegistered = true;
        $companyName = $row['company_name'];
        $companyLogo = !empty($row['company_logo']) ? $row['company_logo'] : "default-logo.png";
    }
}
?>
<style>
    .sidebar {
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        width: 240px;
        background: #343a40;
        color: #fff;
        padding-top: 20px;
    }

    .sidebar .logo-box {
        text-align: center;
        padding: 15px;
        border-bottom: 1px solid #495057;
    }

    .sidebar .logo-box img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 8px;
        background: #fff;
        padding: 3px;
    }

    .sidebar .logo-box h5 {
        color: #f8f9fa;
        font-size: 16px;
        margin: 0;
        word-wrap: break-word;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #ddd;
        text-decoration: none;
        font-size: 15px;
        border-radius: 5px;
        margin: 4px 8px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #495057;
        color: #fff;
    }

    .sidebar a.disabled {
        background: #6c757d !important;
        color: #bbb !important;
        pointer-events: none;
        cursor: not-allowed;
    }

    .content {
        margin-left: 250px;
        padding: 20px;
    }
</style>

<div class="sidebar">
    <!-- ✅ Company Logo + Name -->
    <div class="logo-box">
        <img src="<?= htmlspecialchars($companyLogo) ?>" alt="Company Logo">
        <h5><?= htmlspecialchars($companyName) ?></h5>
    </div>

    <!-- ✅ Register Company tab only if no company registered -->
    <?php if (!$companyRegistered): ?>
        <a href="register_company.php" class="<?= basename($_SERVER['PHP_SELF']) == 'register_company.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-building"></i> Register Company
        </a>
    <?php endif; ?>

    <!-- Other menus (disabled if no company registered) -->
    <a href="dashboard.php"
        class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?> <?= !$companyRegistered ? 'disabled' : '' ?>">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>
    <a href="stocks.php"
        class="<?= basename($_SERVER['PHP_SELF']) == 'stocks.php' ? 'active' : '' ?> <?= !$companyRegistered ? 'disabled' : '' ?>">
        <i class="fa-solid fa-boxes-stacked"></i> Stocks
    </a>
    <a href="categories.php"
        class="<?= basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : '' ?> <?= !$companyRegistered ? 'disabled' : '' ?>">
        <i class="fa-solid fa-list"></i> Categories
    </a>
    <a href="supplier.php"
        class="<?= basename($_SERVER['PHP_SELF']) == 'supplier.php' ? 'active' : '' ?> <?= !$companyRegistered ? 'disabled' : '' ?>">
        <i class="fa-solid fa-truck"></i> Suppliers
    </a>
    <a href="transactions.php"
        class="<?= basename($_SERVER['PHP_SELF']) == 'transactions.php' ? 'active' : '' ?> <?= !$companyRegistered ? 'disabled' : '' ?>">
        <i class="fa-solid fa-right-left"></i> Transactions
    </a>
    <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
</div>
<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Get total users
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

// Get company count
$company_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registercompany"))['total'];

// Get categories count
$category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"))['total'];

?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-4">
        <h1>Welcome Admin 👋</h1>
        <p class="text-muted">Dashboard Overview</p>

        <div class="row mt-4">

            <!-- Users -->
            <div class="col-md-4">
                <a href="users.php" style="text-decoration:none; color:inherit;">
                    <div class="card shadow text-center p-4">
                        <h3><?= $user_count ?></h3>
                        <p>Total Users</p>
                    </div>
                </a>
            </div>

            <!-- Companies -->
            <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <h3><?= $company_count ?></h3>
                    <p>Registered Companies</p>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <h3><?= $category_count ?></h3>
                    <p>Total Categories</p>
                </div>
            </div>

        </div>

        <a href="logout.php" class="btn btn-danger mt-4">Logout</a>
    </div>

</body>

</html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// Pehle company nikal lo jisme user hai
$companyResult = mysqli_query($conn, "SELECT * FROM registercompany WHERE user_id = $user_id");
$company = mysqli_fetch_assoc($companyResult);
$company_id = $company['id'];

// Ab sirf us company ke suppliers dikhao
$suppliers = mysqli_query($conn, "SELECT * FROM suppliers WHERE company_id = $company_id");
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
                <div class="container mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>📦 Suppliers - <?= $company['company_name'] ?></h3>
                        <a href="addsupplier.php" class="btn btn-primary">➕ Add Supplier</a>
                    </div>

                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Supplier Name</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($suppliers) > 0): ?>
                                        <?php while ($sup = mysqli_fetch_assoc($suppliers)): ?>
                                            <tr>
                                                <td><?= $sup['id'] ?></td>
                                                <td><?= $sup['name'] ?></td>
                                                <td><?= $sup['contact'] ?></td>
                                                <td><?= $sup['email'] ?></td>
                                                <td><?= $sup['address'] ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No suppliers found</td>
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
</body>
</html>

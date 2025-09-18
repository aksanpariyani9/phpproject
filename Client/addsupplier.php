<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// Pehle user ki company_id nikal lo
$companyResult = mysqli_query($conn, "SELECT * FROM registercompany WHERE user_id = $user_id LIMIT 1");
$company = mysqli_fetch_assoc($companyResult);
$company_id = $company['id'];

// Insert supplier
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Supplier insert karte waqt company_id bhi save karna hoga
    $sql = "INSERT INTO suppliers (name, contact, email, address, company_id) 
            VALUES ('$name', '$contact', '$email', '$address', '$company_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: supplier.php");
        exit;
    } else {
        $error = "Failed to add supplier!";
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
                        <h3 class="mb-3">➕ Add Supplier</h3>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Supplier Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contact</label>
                                <input type="text" name="contact" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control"></textarea>
                            </div>

                            <button type="submit" class="btn btn-success">Save Supplier</button>
                            <a href="supplier.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

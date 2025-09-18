<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// ✅ Logged in user की company_id निकालो
$company_id = 0;
$companyQuery = $conn->query("SELECT id FROM registercompany WHERE user_id = '$user_id' LIMIT 1");
if ($companyQuery && $companyQuery->num_rows > 0) {
    $row = $companyQuery->fetch_assoc();
    $company_id = $row['id'];
}

// Insert category
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    if (!empty($name) && $company_id > 0) {
        $stmt = $conn->prepare("INSERT INTO categories (name, company_id) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $company_id);
        if ($stmt->execute()) {
            header("Location: categories.php");
            exit;
        } else {
            $error = "Failed to add category!";
        }
    } else {
        $error = "Category name is required or company not found!";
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
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0">
                <?php include("sidebar.php") ?>
            </div>

            <!-- Content -->
            <div class="col-md-10">
                <div class="container mt-5">
                    <div class="card shadow  mx-auto">
                        <div class="card-body">
                            <h3 class="mb-3">➕ Add Category</h3>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger"><?= $error; ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-success">Add Category</button>
                                <a href="categories.php" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
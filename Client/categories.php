<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// ✅ Logged in user की company_id निकालना
$company_id = 0;
$companyQuery = $conn->query("SELECT id FROM registercompany WHERE user_id = '$user_id' LIMIT 1");
if ($companyQuery && $companyQuery->num_rows > 0) {
    $row = $companyQuery->fetch_assoc();
    $company_id = $row['id'];
}

// ✅ सिर्फ उसी company की categories fetch करना
$stmt = $conn->prepare("SELECT * FROM categories WHERE company_id = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$categories = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
 
    <?php include("head.php") ?>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0">
                <?php include("sidebar.php") ?>
            </div>

            <!-- Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>📂 Categories</h3>
                    <a href="addcategories.php" class="btn btn-success">➕ Add Category</a>
                </div>

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="80">ID</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($categories->num_rows > 0): ?>
                            <?php while ($row = $categories->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center">No Categories Found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>

<?php
include "db.php";

if (!isset($_GET['id'])) {
    die("User ID Missing!");
}

$user_id = $_GET['id'];

// Fetch User Info
$user_sql = "SELECT * FROM users WHERE id='$user_id' LIMIT 1";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Fetch Company Info
$company_sql = "SELECT * FROM registercompany WHERE user_id='$user_id' LIMIT 1";
$company_result = mysqli_query($conn, $company_sql);
$company = mysqli_fetch_assoc($company_result);
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Company Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">

        <a href="users.php" class="btn btn-secondary mb-3">← Back to Users</a>

        <h2>User Details</h2>

        <div class="card p-3 mb-4">
            <h4><?= $user['username'] ?></h4>
            <p><strong>Email:</strong> <?= $user['email'] ?></p>
            <p><strong>Gender:</strong> <?= $user['gender'] ?></p>
            <p><strong>City:</strong> <?= $user['city'] ?></p>

            <?php if ($user['profile_pic']) { ?>
                <img src="../Client/<?= $user['profile_pic'] ?>" width="80" class="rounded mt-2">
            <?php } ?>
        </div>

        <h2>Company Details</h2>

        <?php if ($company) { ?>
            <div class="card p-3">
                <h4><?= $company['company_name'] ?></h4>

                <?php if ($company['company_logo']) { ?>
                    <img src="<?= $company['company_logo'] ?>" width="100" class="mb-3">
                <?php } ?>

                <p><strong>Address:</strong> <?= $company['address'] ?></p>
                <p><strong>Phone:</strong> <?= $company['phone'] ?></p>
                <p><strong>Email:</strong> <?= $company['email'] ?></p>
                <p><strong>GST:</strong> <?= $company['gst_number'] ?></p>
            </div>
        <?php } else { ?>
            <div class="alert alert-warning">❌ This user has not registered a company yet.</div>
        <?php } ?>

    </div>

</body>

</html>

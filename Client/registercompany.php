<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $gst_number = $_POST['gst_number'];
    $user_id = $_SESSION['user_id'];

    // ✅ Logo Upload Code
    $logo = "";
    if (!empty($_FILES['logo']['name'])) {
        if (!is_dir("../uploads/logo")) {
            mkdir("../uploads/logo", 0777, true);
        }
        $logo = "../uploads/logo/" . time() . "_" . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo);
    }

    $sql = "INSERT INTO registercompany (user_id, company_name, address, phone, email, gst_number, company_logo)
            VALUES ('$user_id', '$company_name', '$address', '$phone', '$email', '$gst_number', '$logo')";
    
    if ($conn->query($sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    
    <?php include("head.php"); ?>
</head>

<body>
    <div class="container mt-5">
        <h2>🏢 Register Your Company</h2>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">GST Number</label>
                <input type="text" name="gst_number" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Company Logo</label>
                <input type="file" name="logo" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Register Company</button>
        </form>
    </div>
</body>

</html>

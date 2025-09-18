<?php
session_start();
include "db.php";

// Agar already login hai toh dashboard bhej do
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$msg = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // (Future ke liye: yaha password_verify use karna chahiye agar password hash kiya ho)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "❌ Incorrect Password!";
        }
    } else {
        $msg = "❌ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Pariyani Inventory</title>
    <?php include("head.php") ?>
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #e3f2fd);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .brand-title {
            font-weight: bold;
            font-size: 1.5rem;
            color: #0d6efd;
        }

        .card {
            border-radius: 15px;
        }

        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <!-- Branding -->
                <div class="text-center mb-4">
                    <h1 class="brand-title head-text h1">📦 Pariyani Inventory</h1>
                    <p class="text-muted">Login to manage your inventory</p>
                </div>

                <div class="card shadow-lg">

                    <div class="card-body">
                        <?php if ($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="login" class="btn btn-primary">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">
                        New User? <a href="register.php">Register Here</a><br>
                        © 2025 Pariyani Inventory
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
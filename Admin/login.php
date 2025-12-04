<?php
session_start();

// STATIC ADMIN LOGIN
$ADMIN_EMAIL = "admin@gmail.com";
$ADMIN_PASSWORD = "admin123";

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}

$msg = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = "Administrator";

        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "❌ Invalid Email or Password";
    }
}
?>
<!DOCTYPE html>
<html>

<head>

    <title>Admin Login</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #cfe2ff, #e8f0fe);
            min-height: 100vh;
        }

        .login-box {
            border-radius: 15px;
            padding: 25px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-4">
                <h2 class="text-center mb-3 brand-title head-text h1">🔐 Admin Login</h2>

                <div class="card shadow login-box">
                    <div class="card-body">

                        <?php if ($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required placeholder="Enter admin email">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Enter password">
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="login" class="btn btn-primary">
                                    Login
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <p class="text-center text-muted mt-3">© 2025 Admin Panel</p>
            </div>

        </div>
    </div>

</body>

</html>
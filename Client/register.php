<?php
include "db.php";

$msg = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];

    $profile_pic = "";
    if (!empty($_FILES['profile_pic']['name'])) {
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }
        $profile_pic = "uploads/" . time() . "_" . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }

    $sql = "INSERT INTO users (username, email, password, gender, city, profile_pic) 
            VALUES ('$username', '$email', '$password', '$gender', '$city', '$profile_pic')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Registered Successfully!";
        header("Location: login.php");
    } else {
        $msg = "    Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - Pariyani Inventory</title>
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

    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <!-- Branding -->
                <div class="text-center mb-4">
                    <h1 class="brand-title head-text h1">📦 Pariyani Inventory</h1>
                    <p class="text-muted">Simple & Smart Inventory Management</p>
                </div>

                <div class="card shadow-lg">

                    <div class="card-body">
                        <?php if ($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Create a strong password" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender</label><br>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="gender" value="Male" class="form-check-input" required>
                                    <label class="form-check-label">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="gender" value="Female" class="form-check-input" required>
                                    <label class="form-check-label">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="gender" value="Other" class="form-check-input" required>
                                    <label class="form-check-label">Other</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <select name="city" class="form-select" required>
                                    <option value="">-- Select City --</option>
                                    <option>Surat</option>
                                    <option>Ahmedabad</option>
                                    <option>Mumbai</option>
                                    <option>Pune</option>
                                    <option>Delhi</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Profile Picture</label>
                                <input type="file" name="profile_pic" class="form-control">
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-primary">Register</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">
                        Already A User? <a href="login.php">Login Here</a><br>
                        © 2025 Pariyani Inventory
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
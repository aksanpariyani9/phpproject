<?php
include "db.php";

$sql = "SELECT id, username, email, city, gender, profile_pic FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>All Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">
        <h2 class="mb-4">All Registered Users</h2>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>

                        <td>
                            <strong><?= $row['username'] ?></strong><br>
                            <?= $row['gender'] ?><br>

                            <?php if ($row['profile_pic']) { ?>
                                <img src="../Client/<?= $row['profile_pic'] ?>" width="50" class="rounded-circle">
                            <?php } ?>
                        </td>

                        <td><?= $row['email'] ?></td>
                        <td><?= $row['city'] ?></td>

                        <td>
                            <a href="user-company.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                                View Company
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>

</body>

</html>

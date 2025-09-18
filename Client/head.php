<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db.php";

// Default company info
$companyName = "My Inventory";
$companyLogo = "images/pilogo.png";

// If user is logged in, try to fetch their company info
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT company_name, company_logo FROM registercompany WHERE user_id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name, $logo);
    if ($stmt->fetch()) {
        $companyName = $name ?: $companyName;
        $companyLogo = $logo ?: $companyLogo;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($companyName); ?> - Inventory</title>
    
    <!-- Styles -->
    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <link rel="stylesheet" href="styles/style.css">
    
    <!-- Scripts -->
    <script src="scripts/bootstrap.bundle.min.js"></script>
    
    <!-- Dynamic favicon -->
    <link rel="shortcut icon" href="<?= htmlspecialchars($companyLogo); ?>" type="image/x-icon">
    
    <

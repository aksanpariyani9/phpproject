<?php
$host = "localhost";     // XAMPP/LAMP default
$user = "root";          // default user
$pass = "";              // default password (empty hota hai XAMPP me)
$dbname = "pariyani_inventory";  // apna database naam

// Connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("❌ Database Connection Failed: " . mysqli_connect_error());
}
// echo "✅ Database Connected"; // test ke liye uncomment kar sakta hai

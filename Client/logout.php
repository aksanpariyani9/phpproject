<?php
session_start(); // session शुरू करो

// ✅ सारे session variables हटाओ
$_SESSION = [];

// ✅ session destroy करो
session_destroy();

// ✅ logout के बाद login page पर भेज दो
header("Location: login.php");
exit;

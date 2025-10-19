<?php
session_start();

// If already logged in → go to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Otherwise, show login/register links
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Management System</title>
  <style>
    body { font-family: Arial; text-align: center; margin-top: 100px; }
    a { text-decoration: none; padding: 10px 20px; border: 1px solid #333; border-radius: 5px; margin: 10px; display: inline-block; }
    a:hover { background-color: #333; color: #fff; }
  </style>
</head>
<body>
  <h1>Welcome to User Management System</h1>
  <a href="login.php">Login</a>
  <a href="register.php">Register</a>
</body>
</html>

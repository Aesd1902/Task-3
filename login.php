<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | User Management System</title>
  <style>
    /* ===== Global Reset ===== */
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    /* ===== Center the Login Form ===== */
    form {
      background: #fff;
      width: 350px;
      margin: 120px auto;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
    }

    /* ===== Heading ===== */
    form h2 {
      color: #1E88E5;
      margin-bottom: 25px;
      font-weight: 600;
    }

    /* ===== Inputs ===== */
    form input[type="email"],
    form input[type="password"] {
      width: 90%;
      padding: 12px;
      margin: 8px 0 18px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      outline: none;
      transition: border-color 0.3s;
    }

    form input:focus {
      border-color: #1E88E5;
    }

    /* ===== Button ===== */
    form button {
      width: 95%;
      background-color: #1E88E5;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    form button:hover {
      background-color: #1565C0;
    }

    /* ===== Link Styling ===== */
    .links {
      margin-top: 15px;
    }

    .links a {
      color: #1E88E5;
      text-decoration: none;
      font-size: 14px;
    }

    .links a:hover {
      text-decoration: underline;
    }

    /* ===== Responsive ===== */
    @media (max-width: 480px) {
      form {
        width: 90%;
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<form method="POST">
  <h2>Login</h2>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
  <div class="links">
    <p>Don't have an account? <a href="register.php">Register here</a></p>
  </div>
</form>

</body>
</html>

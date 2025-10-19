<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo "<script>alert('User registered successfully!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error: Email already exists or invalid input');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | User Management System</title>
  <style>
    /* ===== Global Reset ===== */
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    /* ===== Center the Form ===== */
    form {
      background: #fff;
      width: 370px;
      margin: 100px auto;
      padding: 45px 30px;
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
    form input[type="text"],
    form input[type="email"],
    form input[type="password"] {
      width: 90%;
      padding: 12px;
      margin: 10px 0 18px 0;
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

    /* ===== Link Section ===== */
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

    /* ===== Responsive Design ===== */
    @media (max-width: 480px) {
      form {
        width: 90%;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<form method="POST">
  <h2>Create Account</h2>
  <input type="text" name="name" placeholder="Full Name" required><br>
  <input type="email" name="email" placeholder="Email Address" required><br>
  <input type="password" name="password" placeholder="Create Password" required><br>
  <button type="submit">Register</button>

  <div class="links">
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</form>

</body>
</html>

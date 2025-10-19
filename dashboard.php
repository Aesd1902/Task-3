<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php'; // ✅ Header should be at top after session check

$result = $conn->query("SELECT * FROM users");
?>

<h2 style="margin-bottom: 15px;">User Dashboard</h2>

<a href="edit_profile.php" style="margin-right: 15px;">Edit Profile</a>
<a href="logout.php">Logout</a>

<table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px; border-collapse: collapse; width: 100%;">
  <tr style="background-color: #1E88E5; color: white;">
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['role']) ?></td>
    <td>
      <a href="delete_user.php?id=<?= $row['id'] ?>" 
         onclick="return confirm('Are you sure you want to delete this user?')"
         style="color: red;">Delete</a>
    </td>
  </tr>
  <?php } ?>
</table>

<?php include 'includes/footer.php'; // ✅ Footer should be at the end ?>

<?php
include 'config.php';
session_start();

$id = $_SESSION['user_id'];
$query = $conn->prepare("SELECT * FROM users WHERE id=?");
$query->bind_param("i", $id);
$query->execute();
$user = $query->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $file = $_FILES['profile_pic']['name'];

    if ($file) {
        $target = "uploads/" . basename($file);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);
        $stmt = $conn->prepare("UPDATE users SET name=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $file, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
    }

    $stmt->execute();
    echo "<script>alert('Profile updated successfully!'); window.location='dashboard.php';</script>";
}
?>
<form method="POST" enctype="multipart/form-data">
  <h2>Edit Profile</h2>
  <input type="text" name="name" value="<?= $user['name'] ?>" required><br>
  <input type="file" name="profile_pic" accept=".jpg,.png,.jpeg"><br>
  <button type="submit">Update</button>
</form>
<img src="uploads/<?= $user['profile_pic'] ?>" width="100">

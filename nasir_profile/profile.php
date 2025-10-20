<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$id'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <style>
        body { font-family: Arial; background: #f8f9fa; text-align: center; }
        img { border-radius: 50%; width: 120px; height: 120px; object-fit: cover; }
        .profile { background: white; padding: 20px; width: 400px; margin: 100px auto; border-radius: 10px; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
<div class="profile">
    <img src="uploads/<?php echo $user['image']; ?>" alt="Profile Image"><br><br>
    <h2><?php echo $user['name']; ?></h2>
    <p><?php echo $user['email']; ?></p>
    <a href="update_profile.php">Update Profile</a> | 
    <a href="logout.php">Logout</a>
</div>
</body>
</html>

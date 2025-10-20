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

        if (isset($_POST['update'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];

            // Optional password update
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET password='$password' WHERE id='$id'");
            }

            // Optional image upload
            if (!empty($_FILES['image']['name'])) {
                $image = $_FILES['image']['name'];
                $target = "uploads/" . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
                $conn->query("UPDATE users SET image='$image' WHERE id='$id'");
            }

            $conn->query("UPDATE users SET name='$name', email='$email' WHERE id='$id'");
            echo "<script>alert('Profile updated!'); window.location='profile.php';</script>";
        }
        ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Update Profile</title>
        <style>
            body { font-family: Arial; background: #f1f1f1; }
            form { background: #fff; padding: 20px; width: 300px; margin: 100px auto; border-radius: 10px; }
            input { width: 100%; padding: 8px; margin: 8px 0; }
            button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; }
        </style>
    </head>
    <body>
    <form method="POST" enctype="multipart/form-data">
        <h2>Update Profile</h2>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        <input type="password" name="password" placeholder="New Password (optional)">
        <input type="file" name="image">
        <button type="submit" name="update">Update</button>
        <p><a href="profile.php">Back to Profile</a></p>
    </form>
    </body>
    </html>

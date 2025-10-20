        <?php
        include 'db.php';

        if (isset($_POST['register'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            // Image Upload
            $image = $_FILES['image']['name'];
            $target = "uploads/" . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $target);

            $sql = "INSERT INTO users (name, email, password, image) VALUES ('$name', '$email', '$password', '$image')";
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
            } else {
                echo "Error: " . $conn->error;
            }
        }
        ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Register</title>
        <style>
            body { font-family: Arial; background: #f1f1f1; }
            form { background: #fff; padding: 20px; width: 300px; margin: 50px auto; border-radius: 10px; }
            input { width: 100%; padding: 8px; margin: 8px 0; }
            button { width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; }
        </style>
    </head>
        <body>
        <form method="POST" enctype="multipart/form-data">
            <h2>Register</h2>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="file" name="image" required>
            <button type="submit" name="register">Register</button>
            <p>Already registered? <a href="login.php">Login</a></p>
        </form>
        </body>
        </html>

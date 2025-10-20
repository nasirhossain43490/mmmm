            <?php
            include 'db.php';
            session_start();

            if (isset($_POST['login'])) {
                $email = $_POST['email'];
                $password = $_POST['password'];

                $result = $conn->query("SELECT * FROM users WHERE email='$email'");
                $user = $result->fetch_assoc();

              if ($user && password_verify($password, $user['password'])) {

                    $_SESSION['user_id'] = $user['id'];
                    header("Location: profile.php");
                    exit();
                } else {
                    echo "<script>alert('Invalid Email or Password');</script>";
                }
            }
     ?>



        <!DOCTYPE html>
        <html>
        <head>
            <title>Login</title>
            <style>
                body { font-family: Arial; background: #a9f504ff; }
                form { background: #f10808ff; padding: 20px; width: 300px; margin: 100px auto; border-radius: 10px; }
                input { width: 100%; padding: 8px; margin: 8px 0; }
                button { width: 100%; padding: 10px; background: #0404f4ff; color: white; border: none; }
            </style>
        </head>
        <body>


        <form method="POST">
            <h2>Login</h2>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <p>New user? <a href="register.php">Register</a></p>
        </form>
        </body>
        </html>

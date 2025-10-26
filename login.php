<?php
session_start();

// Admin credentials
$admin_username = 'admin';
$admin_password = 'password';  // You should ideally hash this password in a real scenario

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if credentials match
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['logged_in'] = true;
        header("Location: admin.php"); // Redirect to the admin page
        exit;
    } else {
        $error_message = "Invalid credentials. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            /* Background Image */
            background-image: url('images/login.jpg'); /* Replace with your image path */
            background-size: cover; /* Ensures the image covers the entire screen */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents the image from repeating */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }

        .login-form {
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent white background */
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            padding: 40px 30px;
            width: 350px;
            text-align: center;
        }

        .login-form h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .login-form input {
            width: 100%;
            padding: 12px 10px;
            margin: 10px 0;
            border-radius: 25px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 16px;
        }

        .login-form button {
            background-color: #4CAF50;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: 0.3s;
        }

        .login-form button:hover {
            background-color: #45a049;
            transform: scale(1.02);
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }

        .login-form a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            font-size: 16px;
            margin: 10px 5px;
            padding: 10px 20px;
            border-radius: 25px;
            background-color: #fff; /* White background for buttons */
            color: #2575fc; /* Text color */
            border: 1px solid #2575fc; /* Border to match text */
            transition: 0.3s;
        }

        .login-form a:hover {
            background-color: #2575fc; /* Background changes to blue */
            color: #fff; /* Text color changes to white */
            transform: scale(1.1); /* Slight enlargement */
        }
    </style>
</head>
<body>
    <div class="login-form">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <?php if (isset($error_message)) { echo "<p class='error'>$error_message</p>"; } ?>

        <a href="javascript:history.back()" class="back-home">Back</a>
        <a href="index.html" class="home-button">Home</a>
    </div>
</body>
</html>

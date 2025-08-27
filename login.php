<?php include('config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-image: url('images/background.jpg'); /* Add your background image here */
            background-size: cover;
            background-position: center;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            width: 300px;
            text-align: center;
            animation: fadeIn 0.5s; /* Animation on load */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            margin-bottom: 20px;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            outline: none;
            transition: border 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border: 2px solid #ffcc00; /* Highlight border on focus */
        }

        input[type="submit"] {
            background-color: #ffcc00;
            border: none;
            color: #000;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s; /* Animation on hover */
        }

        input[type="submit"]:hover {
            background-color: #e6b800;
            transform: scale(1.05); /* Slight scaling effect on hover */
        }

        p {
            margin-top: 15px;
        }

        a {
            color: #ffcc00; /* Link color */
            text-decoration: none;
            transition: color 0.3s;
        }

        a:hover {
            color: #e6b800; /* Link hover color */
        }

        .success, .error {
            margin: 15px 0;
            padding: 10px;
            border-radius: 5px;
        }

        .success {
            background-color: #28a745; /* Green color for success */
        }

        .error {
            background-color: #dc3545; /* Red color for error */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="submit" value="Login">
        </form>
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>

        <?php
        if(isset($_SESSION['login'])) {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }

        // Handle the login request
        if(isset($_POST['submit'])) {
            // Get the form data
            $username = $_POST['username'];
            $password = md5($_POST['password']); // Use the same hashing method

            // Prepare SQL query to check if the user exists
            $sql = "SELECT * FROM tbl_users WHERE username='$username' AND password='$password'";

            // Execute the query
            $res = mysqli_query($conn, $sql);

            // Count rows to check if the user exists
            if(mysqli_num_rows($res) == 1) {
                // User found
                $row = mysqli_fetch_assoc($res);
                $_SESSION['user'] = $row['full_name']; // Store user info in session
                $_SESSION['login'] = "<div class='success'>Login Successful. Welcome, " . $_SESSION['user'] . "!</div>";
                header("location: ".SITEURL); // Redirect to home page
            } else {
                // User not found
                $_SESSION['login'] = "<div class='error'>Login Failed. Invalid username or password.</div>";
                header("location: login.php"); // Redirect to login page
            }
        }
        ?>
    </div>
</body>
</html>

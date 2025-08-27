<?php include('config/constants.php'); ?>
<?php
if(isset($_POST['submit'])) {
    // Get the form data
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hash the password
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    // Insert the user into the database
    $sql = "INSERT INTO tbl_users (username, password, full_name, email, contact) VALUES ('$username', '$password', '$full_name', '$email', '$contact')";
    
    // Execute the query
    $res = mysqli_query($conn, $sql);

    // Check if the query was successful
    if($res) {
        $_SESSION['signup'] = "<div class='success'>Registration Successful. You can now log in.</div>";
        header("location: login.php"); // Redirect to login page
    } else {
        $_SESSION['signup'] = "<div class='error'>Registration Failed. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-image: url('images/signup-bg.jpg'); /* Add your background image here */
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
            background: rgba(0, 0, 0, 0.8); /* Darker semi-transparent background */
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
            animation: slideIn 0.5s; /* Animation on load */
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            margin-bottom: 20px;
            font-size: 26px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            outline: none;
            transition: border 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="email"]:focus {
            border: 2px solid #ffcc00; /* Highlight border on focus */
        }

        input[type="submit"] {
            background-color: #ffcc00;
            border: none;
            color: #000;
            padding: 12px;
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
            text-align: left; /* Align text to the left */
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
        <h1>Sign Up</h1>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Contact Number" required>
            <input type="submit" name="submit" value="Sign Up">
        </form>
        
        <?php
        if(isset($_SESSION['signup'])) {
            echo $_SESSION['signup'];
            unset($_SESSION['signup']);
        }
        ?>
    </div>
</body>
</html>

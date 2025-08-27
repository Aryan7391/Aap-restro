<?php include('config/constants.php'); ?>

<!-- Start Session -->
<?php
// Check if a session is already active
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Only start a session if one is not already active
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Additional styling for user box */
        .user-box {
            display: inline-block;
            padding: 3px 6px; /* Smaller padding for a compact look */
            background-color: transparent; /* No background color */
            color: black; /* Text color */
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3); /* Softer shadow for visibility */
            margin-left: 10px; /* Space between menu item and user box */
            font-size: 12px; /* Smaller font size */
            backdrop-filter: blur(5px); /* Blur effect */
            white-space: nowrap; /* Prevent text from wrapping */
            cursor: pointer; /* Change cursor to pointer for clickable effect */
        }

        .menu-item {
            position: relative; /* Keeps the user box in line with other items */
        }

        /* Logo Hover Animation */
        .logo img {
            transition: transform 0.3s ease, filter 0.3s ease; /* Transition for smooth scaling and filter */
        }

        .logo img:hover {
            transform: scale(1.1); /* Scale up the logo slightly on hover */
            filter: brightness(1.2); /* Optional: slightly brighten the logo */
        }

        /* Additional styles for the navbar */
        /* Additional styles for the navbar */
        .navbar {
              background-color: #ced6e0; /* Change this color to your desired background color */
              color: #fff; /* Text color */
              padding: 1px 0; /* Padding for the navbar */
              box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
          }

    </style>
    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '<?php echo SITEURL; ?>logout.php'; // Redirect to logout.php on confirmation
            }
        }
    </script>
</head>

<body>
<!-- Navbar Section Starts Here -->
<section class="navbar">
    <div class="container">
        <div class="logo">
            <a href="#" title="Logo">
                <img src="images/logo1.png" alt="Restaurant Logo" class="img-responsive">
            </a>
        </div>

        <div class="menu text-right">
            <ul>
                <li class="menu-item">
                    <a href="<?php echo SITEURL; ?>">Home</a>
                </li>
                <li class="menu-item">
                    <a href="<?php echo SITEURL; ?>categories.php">Categories</a>
                </li>
                <li class="menu-item">
                    <a href="<?php echo SITEURL; ?>foods.php">Foods</a>
                </li>
                <li class="menu-item">
                    <a href="contact.html">Contact</a>
                </li>

                <?php if (isset($_SESSION['user'])): ?>
                    <li class="menu-item">
                        <div class="user-box" onclick="logout()">
                            Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="menu-item">
                        <a href="<?php echo SITEURL; ?>login.php" class="btn btn-primary">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="clearfix"></div>
    </div>
</section>
<!-- Navbar Section Ends Here -->

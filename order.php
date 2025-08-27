<?php 
// Include the menu
include('partials-front/menu.php'); 

// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Retrieve form data
    $food = $_POST['food'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    // Calculate total
    $total = $price * $qty;

    // Order details
    $order_date = date("Y-m-d h:i:sa");
    $status = "Ordered"; // Default status

    // Customer details
    $customer_name = $_POST['full-name'];
    $customer_contact = $_POST['contact'];
    $customer_email = $_POST['email'];
    $customer_address = $_POST['address'];

    // Insert the order into the database
    $sql2 = "INSERT INTO tbl_order SET  
              food = '$food',
              price = $price, 
              qty = $qty, 
              total = $total, 
              order_date = '$order_date',
              status = '$status', 
              customer_contact = '$customer_contact',
              customer_name = '$customer_name', 
              customer_email = '$customer_email',
              customer_address = '$customer_address'";

    $res2 = mysqli_query($conn, $sql2);

    // Check if the query was successful
    if ($res2 == true) {
        $_SESSION['order'] = "<div class='success text-center'>Food Ordered Successfully!!!</div>";
        header('location:'.SITEURL.'index.php');
        exit(); // Stop further script execution
    } else {
        $_SESSION['order'] = "<div class='error text-center'>Something Went Wrong!!!</div>";
        header('location:'.SITEURL.'index.php');
        exit(); // Stop further script execution
    }
}

// Check if the food_id is set
if (isset($_GET['food_id'])) {
    // Get the food_id
    $food_id = $_GET['food_id'];

    // SQL query to fetch the selected food
    $sql = "SELECT * FROM tbl_food WHERE id=$food_id";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    // Check if the food exists
    if ($count == 1) {
        // Fetch the food details
        $row = mysqli_fetch_assoc($res);
        $title = $row['title'];
        $price = $row['price'];
        $image_name = $row['image_name'];
    } else {
        // Redirect if food not found
        header('location:'.SITEURL);
    }
} else {
    // Redirect if food_id is not set
    header('location:'.SITEURL);
}
?>

<!-- FOOD SEARCH Section Starts Here -->
<section class="food-search">
    <div class="container">
        <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

        <form action="" method="POST" class="order">
            <fieldset>
                <legend>Selected Food</legend>

                <div class="food-menu-img">
                    <?php 
                    if ($image_name == "") {
                        echo "<div class='error'>Image Not Available.</div>";
                    } else {
                        ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Selected Food" class="img-responsive img-curve">
                        <?php
                    }
                    ?>
                </div>

                <div class="food-menu-desc">
                    <h3><?php echo $title; ?></h3>
                    <input type="hidden" name="food" value="<?php echo $title; ?>">
                    <p class="food-price">Rs <?php echo $price; ?></p>
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <div class="order-label">Quantity</div>
                    <input type="number" name="qty" class="input-responsive" value="1" required>
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Delivery Details</legend>
                <div class="order-label">Full Name</div>
                <input type="text" name="full-name" placeholder="Name" class="input-responsive" required>
                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="E.g. 1234xxxxxx" class="input-responsive" required>
                <div class="order-label">Email</div>
                <input type="email" name="email" placeholder="E.g. example@gmail.com" class="input-responsive" required>
                <div class="order-label">Address</div>
                <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>
                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>
        </form>
    </div>
</section>
<!-- FOOD SEARCH Section Ends Here -->

<?php include('partials-front/footer.php'); ?>

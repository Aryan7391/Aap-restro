<?php include('partials-front/menu.php'); ?>

<style>
/* Star Rating */
.rate-our-service {
    padding: 20px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    margin-top: 20px;
}

.rating-stars {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
    direction: rtl; /* Reverse the direction of star labels */
}

.rating-stars input[type="radio"] {
    display: none;
}

.rating-stars label {
    font-size: 40px;
    color: #ccc;
    cursor: pointer;
    transition: color 0.3s;
}

.rating-stars input[type="radio"]:checked ~ label,
.rating-stars label:hover,
.rating-stars label:hover ~ label {
    color: #ffcc00;
}

.rating-stars input[type="radio"]:checked ~ label:hover,
.rating-stars input[type="radio"]:checked ~ label:hover ~ label {
    color: #ffcc00;
}

textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    resize: none;
    height: 100px;
}

input[type="submit"] {
    background-color: #ffcc00;
    border: none;
    color: #000;
    padding: 12px;
    border-radius: 5px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #e6b800;
}

.success, .error {
    text-align: center;
    padding: 10px;
    margin-top: 10px;
    border-radius: 5px;
}

.success {
    background-color: #dff0d8;
    color: #3c763d;
}

.error {
    background-color: #f2dede;
    color: #a94442;
}
/* Star Rating End */
</style>

<!-- Food Search Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- Food Search Section Ends Here -->

<?php
if (isset($_SESSION['order'])) {
    echo $_SESSION['order'];
    unset($_SESSION['order']);
}
?>

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>
        <?php  
        $sql = "SELECT * FROM tbl_category WHERE active= 'Yes' AND featured= 'Yes' LIMIT 3";
        $res = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($res);
        if ($count > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];
                ?>
                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php
                        if ($image_name == "") {
                            echo "<div class='error'>Image Not Available. </div>";
                        } else {
                        ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">  
                        <?php 
                        }
                        ?>
                        <h3 class="float-text text-white"><?php echo $title; ?> </h3>
                    </div>
                </a>
                <?php
            }
        } else {
            echo "<div class='error'> Category Not Available. </div>";
        }
        ?>
        
        <div class="clearfix"></div>
    </div>
</section>
<!-- Categories Section Ends Here -->

<!-- Food Menu Section Starts Here -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>
        <?php
        $sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
        $res2 = mysqli_query($conn, $sql2);
        $count2 = mysqli_num_rows($res2);

        if ($count2 > 0) {
            while ($row = mysqli_fetch_assoc($res2)) {
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php
                        if ($image_name == "") {
                            echo "<div class='error'>Image Not Available. </div>";
                        } else {
                        ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                        <?php
                        }
                        ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo $title; ?></h4>
                        <p class="food-price">Rs <?php echo $price; ?></p>
                        <p class="food-detail">
                            <?php echo $description; ?>
                        </p>
                        <br>
                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            } 
        } else {
            echo "<div class='error'>Food Not Available. </div>";
        }
        ?>

        <div class="clearfix"></div>
    </div>

    <p class="text-center">
        <a href="foods.html">See All Foods</a>
    </p>
</section>
<!-- Food Menu Section Ends Here -->





<!-- Rating Section Starts Here -->
<section class="rate-our-service">
    <div class="container">
        <h2 class="text-center">Rate Our Service</h2>

        <form action="" method="POST">
            <div class="rating-stars">
                <input type="radio" name="rating" id="star5" value="5"/>
                <label for="star5">&#9733;</label>

                <input type="radio" name="rating" id="star4" value="4"/>
                <label for="star4">&#9733;</label>

                <input type="radio" name="rating" id="star3" value="3"/>
                <label for="star3">&#9733;</label>

                <input type="radio" name="rating" id="star2" value="2" />
                <label for="star2">&#9733;</label>

                <input type="radio" name="rating" id="star1" value="1"/>
                <label for="star1">&#9733;</label>
            </div>

            <div class="form-group">
                <label for="feedback">Feedback:</label>
                <textarea name="feedback" id="feedback" rows="4" placeholder="Leave your feedback..." required></textarea>
            </div>

            <input type="submit" name="submit_rating" value="Submit Rating" class="btn btn-primary">
        </form>

        <?php
        if (isset($_POST['submit_rating'])) {
            if (isset($_SESSION['user'])) { // Check if the user is logged in
                $rating = $_POST['rating'];
                $feedback = $_POST['feedback'];
                $username = $_SESSION['user']; // Assuming the session contains the username

                if (!empty($rating) && !empty($feedback)) {
                    // Insert rating into the database
                    $sql = "INSERT INTO tbl_ratings (username, rating, feedback) VALUES ('$username', '$rating', '$feedback')";
                    $res = mysqli_query($conn, $sql);

                    if ($res) {
                        echo "<div class='success'>Thank you for your rating!</div>";
                    } else {
                        echo "<div class='error'>Failed to submit your rating. Please try again.</div>";
                    }
                } else {
                    echo "<div class='error'>Please select a rating and provide feedback.</div>";
                }
            } else {
                echo "<div class='error'>Please log in to rate us.</div>";
            }
        }
        ?>
    </div>
</section>
<!-- Rating Section Ends Here -->
<?php include('partials-front/footer.php'); ?>
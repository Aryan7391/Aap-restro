<?php include('config/constants.php'); ?>

<?php
if(isset($_POST['submit'])) {
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    // Insert the rating into the database
    $sql = "INSERT INTO tbl_ratings (rating, feedback) VALUES ('$rating', '$feedback')";
    $res = mysqli_query($conn, $sql);

    if($res) {
        $_SESSION['rating'] = "<div class='success'>Thank you for your feedback!</div>";
    } else {
        $_SESSION['rating'] = "<div class='error'>Failed to submit your feedback. Please try again.</div>";
    }
    header("location: index.php"); // Redirect back to the main page
}
?>

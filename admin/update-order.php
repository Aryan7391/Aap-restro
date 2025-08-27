<?php ob_start(); ?> <!-- Output buffering to handle header issues -->
<?php include('partials/menu.php'); ?>

<style>
    /* Style specific to main content */
    .main-content {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        padding: 40px;
        min-height: 100vh;
    }

    /* Style for the wrapper inside the main content */
    .main-content .wrapper {
        max-width: 900px;
        margin: 0 auto;
        background-color: #fff;
        padding: 30px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .main-content h1 {
        color: #333;
        text-align: center;
        font-family: 'Arial', sans-serif;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    /* Table styling */
    .main-content table.tbl-30 {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #ccc;
    }

    .main-content table.tbl-30 tr td {
        padding: 10px;
        font-size: 18px;
        border-bottom: 1px solid #e0e0e0;
    }

    /* Input, select, and textarea styling */
    .main-content input[type="text"], 
    .main-content input[type="number"], 
    .main-content textarea, 
    .main-content select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        box-sizing: border-box;
        border: 2px solid #ccc;
        border-radius: 4px;
        transition: 0.3s;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Focus effects for form elements */
    .main-content input[type="text"]:focus, 
    .main-content input[type="number"]:focus, 
    .main-content textarea:focus, 
    .main-content select:focus {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
    }

    /* Button styling */
    .main-content .btn-secondary {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        font-weight: bold;
        border-radius: 4px;
        display: inline-block;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0px 4px 12px rgba(0, 123, 255, 0.4);
    }

    .main-content .btn-secondary:hover {
        background-color: #0056b3;
        box-shadow: 0px 6px 16px rgba(0, 123, 255, 0.6);
    }

    /* Row hover effects */
    .main-content table.tbl-30 tr {
        transition: background-color 0.2s ease;
    }

    .main-content table.tbl-30 tr:hover {
        background-color: #f1f1f1;
        box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.1);
    }

    /* Table headers and form input label styling */
    .main-content table.tbl-30 tr td:first-child {
        font-weight: bold;
        color: #333;
    }

    /* Center button at the bottom */
    .main-content table.tbl-30 tr:last-child td {
        text-align: center;
        padding-top: 20px;
    }

</style>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>
        <br><br>

        <?php
            if(isset($_GET['id'])) {
                $id = $_GET['id'];
                $sql = "SELECT * FROM tbl_order WHERE id=$id";
                $res = mysqli_query($conn,$sql);
                $count = mysqli_num_rows($res);

                if($count==1) {
                    $row = mysqli_fetch_assoc($res);
                    $food = $row['food'];
                    $price = $row['price'];
                    $qty = $row['qty'];
                    $status = $row['status'];
                    $customer_name = $row['customer_name'];
                    $customer_contact = $row['customer_contact'];
                    $customer_email = $row['customer_email'];
                    $customer_address = $row['customer_address'];
                } else {
                    header('location:'.SITEURL.'admin/manage-order.php');
                }
            } else {
                header('location:'.SITEURL.'admin/manage-order.php');
            }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Food Name</td>
                    <td><?php echo $food; ?></td>
                </tr>

                <tr>
                    <td>Price</td>
                    <td><?php echo $price; ?></td>
                </tr>

                <tr>
                    <td>QTY</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status">
                            <option <?php if($status == "Ordered") { echo "selected"; } ?> value="Ordered"> Ordered</option>
                            <option <?php if($status == "On Delivery") { echo "selected"; } ?> value="On Delivery">On Delivery</option>
                            <option <?php if($status == "Delivered") { echo "selected"; } ?> value="Delivered">Delivered</option>
                            <option <?php if($status == "Cancelled") { echo "selected"; } ?> value="Cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Customer Name: </td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Contact: </td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Email: </td>
                    <td>
                        <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Customer Address: </td>
                    <td>
                        <textarea name="customer_address" cols="30" rows="5"><?php echo $customer_address; ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="price" value="<?php echo $price; ?>">

                        <input type="submit" name="submit" value="Update Order" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if(isset($_POST['submit']))
        {
            // Get the form values
            $id = $_POST['id'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];

            // Calculate the total price
            $total = $price * $qty;

            $status = $_POST['status'];
            $customer_name = $_POST['customer_name'];
            $customer_contact = $_POST['customer_contact'];
            $customer_email = $_POST['customer_email'];
            $customer_address = $_POST['customer_address'];

            // Update order in the database
            $sql2 = "UPDATE tbl_order SET
                    qty = $qty,
                    total = $total,
                    status = '$status',
                    customer_name = '$customer_name',
                    customer_contact = '$customer_contact',
                    customer_email = '$customer_email',
                    customer_address = '$customer_address'
                    WHERE id=$id";

            $res2 = mysqli_query($conn, $sql2);

            if($res2 == true) {
                $_SESSION['update'] = "<div class='success'> Order Updated Successfully. </div>";
                header('location:'.SITEURL.'admin/manage-order.php');
            } else {
                $_SESSION['update'] = "<div class='error'> Failed to Update Order. </div>";
                header('location:'.SITEURL.'admin/manage-order.php');
            }
        }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?> <!-- End output buffering -->

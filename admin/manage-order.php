<?php include('partials/menu.php'); ?>

<style>
     /* Styling for the main table */
.tbl-full {
    width: 100%;
    margin: 20px 0;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    background-color: #f9f9f9; /* Light background color */
    border-radius: 10px; /* Rounded corners */
    overflow: hidden;
}

table tr th, 
table tr td {
    padding: 15px; /* Add more padding */
    text-align: left;
    border-bottom: 1px solid #ddd; /* Light border */
    color: #333; /* Text color */
}

/* Header row styling */
table tr th {
    background-color: #4CAF50; /* Green header background */
    color: white; /* White text */
    text-transform: uppercase; /* Uppercase text */
    font-weight: bold; /* Bold text */
}

/* Zebra stripe effect for table rows */
table tr:nth-child(even) {
    background-color: #f2f2f2; /* Light grey background for even rows */
}

/* Hover effect for table rows */
table tr:hover {
    background-color: #f1f1f1; /* Slightly darker background on hover */
}

/* Button styles */
.btn-primary, 
.btn-secondary, 
.btn-danger {
    padding: 10px 20px;
    color: white;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    border-radius: 5px;
    transition: background-color 0.3s ease; /* Smooth transition */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Button shadow */
}

/* Individual button colors */
.btn-primary {
    background-color: #3498db; /* Blue */
}

.btn-primary:hover {
    background-color: #2980b9; /* Darker blue on hover */
}

.btn-secondary {
    background-color: #27ae60; /* Green */
}

.btn-secondary:hover {
    background-color: #229954; /* Darker green on hover */
}

.btn-danger {
    background-color: #e74c3c; /* Red */
}

.btn-danger:hover {
    background-color: #c0392b; /* Darker red on hover */
}

/* Centering and spacing adjustments */
.main-content .wrapper {
    max-width: 1230px; /* Set a max-width */
    margin:  auto; /* Center content */
    padding: 50px;
    background-color: #ffffff; /* White background */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Box shadow */
    border-radius: 10px; /* Rounded corners */
}


        </style>







<div class="manage-order-container">
    <div class="main-content">
        <div class="wrapper">
            <h1>Manage Order</h1>
            <br/><br/>

            <?php
            if(isset($_SESSION['update']))
               {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
               }

            ?>

            <div class="table-wrapper">
                <table class="tbl-full">
                    <tr>
                        <th>Sl. No.</th>
                        <th>Food</th>
                        <th>Price</th>
                        <th>Qty.</th>
                        <th>Total</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                <?php
                    $sql = "SELECT * FROM tbl_order ORDER BY id DESC ";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    $sn = 1;

                    if($count > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            $id = $row['id'];
                            $food = $row['food'];
                            $price = $row['price'];
                            $qty = $row['qty'];
                            $total = $row['total'];
                            $order_date = $row['order_date'];
                            $status = $row['status'];
                            $customer_name = $row['customer_name'];
                            $customer_contact = $row['customer_contact'];
                            $customer_email = $row['customer_email'];
                            $customer_address = $row['customer_address'];
                            ?>  
                            <tr>
                                <td><?php echo $sn++; ?></td>
                                <td><?php echo $food; ?></td>
                                <td><?php echo $price; ?></td>
                                <td><?php echo $qty; ?></td>
                                <td><?php echo $total; ?></td>
                                <td><?php echo $order_date; ?></td>

                                <td>
                                    <?php  
                                    if($status=="Ordered")
                                       {
                                        echo "<label>$status</label>";
                                       } 
                                       elseif($status=="On Delivery")
                                         {
                                            echo "<label style='color: orange;'>$status</label>";
                                         }
                                         elseif($status=="Delivered")
                                         {
                                            echo "<label style='color: green;'>$status</label>";
                                         }
                                         elseif($status=="Cancelled")
                                         {
                                            echo "<label style='color: red;'>$status</label>";
                                         }
                                    ?>
                                </td>
                                <td><?php echo $customer_name; ?></td>
                                <td><?php echo $customer_contact; ?></td>
                                <td><?php echo $customer_email; ?></td>
                                <td><?php echo $customer_address; ?></td>
                                <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id; ?>" class="btn-secondary">Update Order</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr> <td colspan='12' class='error'> Order Not Available. </td></tr>";
                    }
                ?>
            </table>
            </div>
        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>

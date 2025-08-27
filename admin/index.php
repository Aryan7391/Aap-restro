<?php include('partials/menu.php') ?>

<style>
    .main-content {
        padding: 40px;
        background-color: #f9f9f9;
    }

    .wrapper {
        max-width: 1100px;
        margin: 0 auto;
        text-align: center;
    }

    h1 {
        font-size: 32px;
        color: #333;
        margin-bottom: 40px;
    }

    /* Flexbox layout for a single-line row */
    .dashboard-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .col-4 {
        flex: 1;
        background-color: #fff;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 20px;
    }

    .col-4:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Different background colors for the boxes */
    .col-4:nth-child(1) {
        background-color: #ff6347; /* Tomato */
        color: white;
    }

    .col-4:nth-child(2) {
        background-color: #4caf50; /* Green */
        color: white;
    }

    .col-4:nth-child(3) {
        background-color: #1e90ff; /* DodgerBlue */
        color: white;
    }

    .col-4:nth-child(4) {
        background-color: #ffeb3b; /* Yellow */
        color: black;
    }

    .col-4 h1 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    /* Adjust for smaller screens */
    @media (max-width: 992px) {
        .col-4 {
            flex: 0 0 48%;
        }
    }

    @media (max-width: 768px) {
        .col-4 {
            flex: 0 0 100%;
        }
    }
</style>

<!-- Main Content section starts -->
<div class="main-content">
   <div class="wrapper">
   <h1>Dashboard</h1>
   
   <?php
        if(isset($_SESSION['login']))
        {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }
    ?>

    <!-- Flexbox row for the stats -->
    <div class="dashboard-row">
      <div class="col-4 text-center">
        <?php
          $sql = "SELECT * FROM tbl_category";
          $res = mysqli_query($conn,$sql);
          $count = mysqli_num_rows($res);
        ?>
         <h1><?php echo $count; ?></h1>
         <br>
         Categories
      </div>

      <div class="col-4 text-center">
        <?php
          $sql2 = "SELECT * FROM tbl_food";
          $res2 = mysqli_query($conn,$sql2);
          $count2 = mysqli_num_rows($res2);
        ?>
        <h1><?php echo $count2; ?></h1>
        <br>
        Foods
      </div>

      <div class="col-4 text-center">
        <?php
          $sql3 = "SELECT * FROM tbl_order";
          $res3 = mysqli_query($conn,$sql3);
          $count3 = mysqli_num_rows($res3);
        ?>
        <h1><?php echo $count3; ?></h1>
        <br>
        Total Orders
      </div>

      <div class="col-4 text-center">

            <?php
            // aggregate function in sql
            $sql4 = "SELECT SUM(total) AS Total FROM tbl_order WHERE status='Delivered'";

            $res4 = mysqli_query($conn,$sql4);
            
            $row4 = mysqli_fetch_assoc($res4);

            $total_revenue = $row4['Total'];
            ?>      
       
        
 

            
        <h1><?php echo $total_revenue; ?></h1>
        <br>
        Revenue Generated
      </div>
    </div>
    <!-- Flexbox row ends -->

   </div>
</div>
<!-- Main Content section ends -->

<?php include('partials/footer.php') ?>

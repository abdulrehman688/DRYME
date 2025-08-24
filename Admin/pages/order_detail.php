<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';


$id=$_GET['updateid'];

$new_order="Select * from `ordered_products` where `id` = $id";

$result_new_order = mysqli_query($conn,$new_order);
?>

<style>
    .cookieCard {
  width: 100%;
  height: 100%;
  background: linear-gradient(to right,rgb(137, 104, 255),rgb(175, 152, 255));
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: center;
  gap: 20px;
  padding: 20px;
  position: relative;
  overflow: hidden;
}

.cookieCard::before {
  width: 550px;
  height: 550px;
  content: "";
  background: linear-gradient(to right,rgb(142, 110, 255),rgb(208, 195, 255));
  position: absolute;
  z-index: 1;
  border-radius: 50%;
  right: -20%;
  top: -180%;
}

.cookieHeading {
  font-size: 1.5em;
  font-weight: 600;
  color: rgb(241, 241, 241);
  z-index: 2;
}

.cookieDescription {
  font-size: 0.9em;
  color: rgb(241, 241, 241);
  z-index: 2;
}

.cookieDescription a {
  color: rgb(241, 241, 241);
}

.acceptButton {
  padding: 11px 20px;
  background-color: #7b57ff;
  transition-duration: .2s;
  border: none;
  color: rgb(241, 241, 241);
  cursor: pointer;
  font-weight: 600;
  z-index: 2;
}

.acceptButton:hover {
  background-color: #714aff;
  transition-duration: .2s;
}
</style>



<?php while ($roww = mysqli_fetch_assoc($result_new_order)) { ?>

    <?php echo $roww["status"] ?>


    <div class="card text-center">
        <div class="card-header" style="margin-bottom: -30px;">
        <strong>Status:</strong> <?php echo $roww["status"] ?><br>
        <br>
        <a href="product_status.php?id=<?php echo $roww["id"] ?>" class="btn btn-primary">Update Status</a>
      
        <br>
        <br>
        <p class="card-text"><strong>Product:</strong> <?php echo $roww["title"] ?></p>
        </div>
        <div class="card-body">
            <h5 class="card-title"><strong>Total Products:</strong> <?php echo $roww["quantity"] ?></h5>
            <p class="card-text"><strong>Total Price:</strong> <?php echo $roww["price"] ?></p>

            <br>
            <h5 class="card-title"><strong>User ID:</strong> <?php echo $roww["user_id"] ?></h5>
            <h5 class="card-title"><strong>Order ID:</strong> <?php echo $roww["Order_Id"] ?></h5>
            <h5 class="card-title"><strong>Product ID:</strong> <?php echo $roww["product_id"] ?></h5>
        </div>
    </div>


<?php
}
?>






<?php
include 'footer.php';
?>
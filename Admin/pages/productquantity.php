<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';

$id=$_GET['updateid'];
$sql="Select * from `laundaryproducts` where id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

        $id=$row["id"];
        $Quantity=$row['Quantity'];

        if(isset($_POST['update'])){
            $Quantity=$_POST['Quantity'];
          
              $sql= "UPDATE `laundaryproducts` SET `Quantity` = '$Quantity' WHERE `id`= $id";
        
            $result=mysqli_query($conn,$sql);
        
        
            ?>
            <?php


if ($result) {
  $_SESSION['status'] = "UPDATED SUCCESSFULLY";
  $_SESSION['status_code'] = "success";
  $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/productsshow.php";
  echo "<script>window.location.href = '$redirectUrl';</script>";
  exit;
} else {
  $_SESSION['status'] = "Data not registered";
  $_SESSION['status_code'] = "error";
  die(mysqli_error($conn));
  echo "error";
}




}   
?> 
<br><br><br><br><br><br><br><br><br><br>

<div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-6 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5> Update Product</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">Quantity</label>
                <input type="number" class="form-control" placeholder="Enter Quantity " name="Quantity" required value =<?php echo $Quantity;?>>
              </div>
              <div class="text-center">
                <input class="btn bg-gradient-dark w-100 my-4 mb-2" type="submit" value="Update" name="update"> 
         
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
<br><br><br>

<?php
include 'footer.php';

?>

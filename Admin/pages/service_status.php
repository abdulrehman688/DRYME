<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';

$id=$_GET['id'];

    if(isset($_POST['update'])){
        $status=$_POST['status'];

        $sql= "UPDATE `service_order` SET `status`='$status' WHERE `id` = $id";
    
        $result=mysqli_query($conn,$sql);

        if($result){
            echo '<script>window.location.href = "bookedservices.php";</script>';
        }

    }
?>



<br><br><br><br><br><br><br><br>

<div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-6 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5> Update Service</h5>
            </div>
            <div class="card-body">
              <form method="post">
                <div class="mb-3">
                    <label class="text-primary">Status</label>
                    <!-- <input type="text" class="form-control" placeholder="Enter Status" name="status" required> -->
                    <select name="status" class="form-select">
                      <option value="pending">pending</option>
                      <option value="inprocess">inprocess</option>
                      <option value="completed">completed</option>
                    </select>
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
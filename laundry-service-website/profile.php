<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "header.php";

include "config.php";

$id = $_SESSION['user']['id'];


$sql="Select * from `users` where id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

$id = $row["id"];
        $First_Name=$row['First_name'];
        $Last_Name=$row['Last_Name'];
        $User_Name=$row['User_Name'];
        $Phone_Number=$row['Phone'];
        $Email=$row['Email'];
        $City=$row['City'];
        $State=$row['State'];
        $Address=$row['Address'];
        $Postal_Code=$row['Postal_Code'];
        $registration_date=$row['registration_date'];
        $role=$row['Role'];
        $status=$row['Status'];
        $date=$row['date_of_birth'];
        $gender=$row['Gender'];



if(isset($_POST['update'])){
    $First_Name=$_POST['firstname'];
    $Last_Name=$_POST['lastname'];
    $User_Name=$_POST['username'];
      $Email=$_POST['email'];
      $City=$_POST['city'];
      $State=$_POST['state'];
      $Address=$_POST['address'];
      $Postal_Code=$_POST['postalcode'];
      $sql= "UPDATE `users` SET `First_name`='$First_Name',`Last_Name`='$Last_Name',`User_Name`='$User_Name',`Email`='$Email',`City`='$City',`State`='$State',`Address`='$Address',`Postal_Code`='$Postal_Code' WHERE `id`=$id";

    $result=mysqli_query($conn,$sql);
    if ($result) {
      $_SESSION['status'] = "UPDATED SUCCESSFULLY";
      $_SESSION['status_code'] = "success";
      $redirectUrl = "http://localhost/LaundryManagement/laundry-service-website-template/profile.php";
      echo "<script>window.location.href = '$redirectUrl';</script>";
      exit;
  } else {
      $_SESSION['status'] = "Data not Updated";
      $_SESSION['status_code'] = "error";
      die(mysqli_error($conn));
      echo "error";
  }

}   



// $id = $_SESSION['user']['id'];

// $select_products = "SELECT * FROM `ordered_products` WHERE `user_id` = $id";

// $select_run_products = mysqli_query($conn, $select_products);



// $select_new_order = "SELECT * FROM `new_order` WHERE `user_id` = $id";

// $select_run_new_order = mysqli_query($conn, $select_new_order);


// $select_products_2 = "SELECT * FROM `ordered_products` WHERE `user_id` = $id";

// $select_run_products_2 = mysqli_query($conn, $select_products_2);



// $select_new_order_2 = "SELECT * FROM `new_order` WHERE `user_id` = $id";

// $select_run_new_order_2 = mysqli_query($conn, $select_new_order_2);



// $select_service = "SELECT * FROM `service_order` WHERE `user_id` = $id";

// $select_run_service = mysqli_query($conn, $select_service);

?>


    <!-- Page Header Start -->
    <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5">
        <div class="container py-5">
            <div class="row align-items-center py-4">
                <div class="col-md-6 text-center text-md-left">
                    <h1 class="mb-4 mb-md-0 text-white">Profile</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn text-white" href="index.php">Home</a>
                        <i class="fas fa-angle-right text-white"></i>
                        <a class="btn text-white disabled" href="">Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->
 






 <!-- Bootstrap CSS -->
 <!-- <link rel="stylesheet" href="../css2/bootstrap.min.css"> -->
      <!-- Typography CSS -->
      <!-- <link rel="stylesheet" href="css/css/typography.css"> -->
      <!-- Style CSS -->
      <!-- <link rel="stylesheet" href="css/css/style.css"> -->
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="css/css/responsive.css">





  
               <div class="row" style="display: flex; justify-content: center; align-items: center;">
              <div class="col-md-6 col-xl-4 grid-margin stretch-card" style="height: 420px;">
                <div class="card bg-primary" style="border-radius: 20px;">
                <div class="iq-card-body profile-page">
                           <div class="profile-header" style="height: 100%;">
                              <div class="cover-container text-center">
                                <br>
                                 <img src="img/<?php echo $_SESSION['user']['Profile_Picture'];?>" alt="profile-bg" class="img-fluid" width="125" style="border-radius: 12px;">
                                 <div class="profile-detail mt-3">
                                    <h3 class="text-light"><?php echo $_SESSION['user']['User_Name'];?></h3>
                                    <p class="text-light"><?php echo $_SESSION['user']['Email'];?></p>
                                    <p class="text-light"><?php echo $_SESSION['user']['Phone'];?></p>
                                    <a href="order_history.php" class="btn btn-secondary" style="border-radius: 5px;">Product Purchase History</a>
                                    <a href="booked_service_history.php" class="btn btn-secondary" style="border-radius: 5px;">Booked Service History</a><br><br>
<br>
                                 </div>
                              </div>
                           </div>
                        </div>
                </div>
              </div>
              <div class="col-md-6 col-xl-4 grid-margin stretch-card " style="height: 420px;">
                <div class="card bg-primary" style="border-radius: 20px;">
                  <div class="card-body">
                        <div class="iq-card-header d-flex justify-content-between align-items-center mb-0">
                           <div class="iq-header-title">
                            <br>
                              <h4 class="card-title mb-0 text-secondary">Personal Details</h4><br>
                           </div>
                        </div>
                        <div class="iq-card-body">
                           <ul class="list-inline p-0 mb-0">
                           <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Name</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['User_Name'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex  align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Birthday</h6>
                                    <p class="mb-0 text-light"><?php echo $_SESSION['user']['date_of_birth'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">City</h6>
                                    <p class="mb-0 text-light"><?php echo $_SESSION['user']['City'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">State</h6>
                                    <p class="mb-0 text-light"><?php echo $_SESSION['user']['State'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Phone</h6>
                                    <p class="mb-0 text-light"><?php echo $_SESSION['user']['Phone'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Email</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['Email'];?></p>
                                 </div>
                              </li>
                           
                              
                           </ul>
                        </div>
                  </div>
                </div>
              </div>

          


          <div class="card bg-light" style="margin-top: 60px;">
            <div class="card-header pb-0">
              <div class="d-flex align-items-center">
                <p class="mb-0">Edit Profile</p>
                <!-- <button class="btn btn-primary btn-sm ms-auto">Settings</button> -->
              </div>
            </div>
            <div class="card-body">
              <form method="post">
              <p class="text-uppercase text-sm">User Information</p>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Username</label>
                    <input class="form-control" type="text" value="<?php echo $User_Name;?>" name="username">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Email address</label>
                    <input class="form-control" type="email" value="<?php echo $Email;?>" name="email">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">First name</label>
                    <input class="form-control" type="text" value="<?php echo $First_Name;?>" name="firstname">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Last name</label>
                    <input class="form-control" type="text" value="<?php echo $Last_Name;?>" name="lastname">
                  </div>
                </div>

                <!-- <div class="col-md-6" style="justify-content: center;">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Profile Picture</label>
                    <input class="form-control" type="text" value="<?php echo $Last_Name;?>" name="lastname">
                  </div>
                </div> -->
                
              </div>
              <hr class="horizontal dark">
              <p class="text-uppercase text-sm">Contact Information</p>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Address</label>
                    <input class="form-control" type="text" value="<?php echo $Address;?>" name="address">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">City</label>
                    <input class="form-control" type="text" value="<?php echo $City;?>" name="city">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">State</label>
                    <input class="form-control" type="text" value="<?php echo $State;?>" name="state">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="example-text-input" class="form-control-label">Postal code</label>
                    <input class="form-control" type="text" value="<?php echo $Postal_Code;?>" name="postalcode">
                  </div>
                </div>
              </div>
              <hr class="horizontal dark">
              <div style="display: flex; justify-content: center;">
                <button class="btn  btn-lg btn-secondary text-light" name="update">UPDATE PROFILE</button>
              </div>
              </form>
            </div>
          </div>
     







            </div>

             

               <div style="display: none;">

<?php

$target_dir = "adminimage/";
$target_files = $target_dir . basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));

// Check if image file is a actual image file or not

if(isset($_POST["submit"])){
$check = getimagesize($_FILES["image"]["tmp_name"]);
if($check !== false){
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
} else {
    echo "File is not an image";
    $uploadOk =0;
}
}
if($uploadOk == 0){
echo "Sorry, your file was not uploaded";
} else {
if(move_uploaded_file($_FILES["image"]["tmp_name"],$target_files))
{
    echo "The file" . htmlspecialchars( basename($_FILES["image"]["name"])). "has been uploaded";
}
else{
    echo "Sorry, your file was not uploaded";
}
}


?>

            </div>





    
    <?php
    include "footer.php";
    ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
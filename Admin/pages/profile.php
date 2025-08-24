<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}
 
include 'config.php';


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
      $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/profile.php";
      echo "<script>window.location.href = '$redirectUrl';</script>";
      exit;
  } else {
      $_SESSION['status'] = "Data not Updated";
      $_SESSION['status_code'] = "error";
      die(mysqli_error($conn));
      echo "error";
  }
  



}   
?> 


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Laundry Management System
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="g-sidenav-show   bg-gray-100">
  <div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/profile-layout-header.jpg'); background-position-y: 50%;">
    <span class="mask bg-primary opacity-6"></span>
  </div>


  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="dashboard.php">
        <img src="../assets/img/logo-ct-dark.png" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">Laundry Management</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
      <li class="nav-item">
          <a class="nav-link active" href="../pages/dashboard.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/profile.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-regular fa-id-card text-dark text-sm opacity-10"></i>  
            </div>
            <span class="nav-link-text ms-1">My Profile</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Management pages</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/orders.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-cart-plus text-dark text-sm opacity-10"></i>  
            </div>
            <span class="nav-link-text ms-1">Orders</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/bookedservices.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-cart-plus text-dark text-sm opacity-10"></i>  
            </div>
            <span class="nav-link-text ms-1">Booked Services</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/showUser.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Users</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/laundaryshow.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-brands fa-buffer text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Laundary Services</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="../pages/productsshow.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-box text-dark text-sm opacity-10"></i> 
            </div>
            <span class="nav-link-text ms-1">Laundary Products</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/contactus.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-regular fa-address-book text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Contact Us</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="../pages/newsletter.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-newspaper text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">News Letter</span>
          </a>
        </li>
      </ul>
    </div>
  </aside>
  <main class="main-content position-relative border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl " id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-1 px-3">
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <!-- <div class="input-group">
              <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
              <input type="text" class="form-control" placeholder="Type here...">
            </div> -->
          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                </div>
              </a>
            </li>
            <li class="nav-item mt-3 d-flex align-items-center">
              <a href="profile.php" class="nav-link text-white p-0" style="font-size: 25px;">
                <i class="ni ni-single-02 fixed-plugin-button-nav cursor-pointer"></i>
              </a>
            </li>
            <li class="nav-item px-4 mt-3 d-flex align-items-center">
              <a href="logout.php" class="nav-link text-white p-0" style="font-size: 25px; margin-top: -5px;">
                <i class="text-danger fa-solid fa-right-from-bracket fixed-plugin-button-nav cursor-pointer"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">

    <!-- Navbar -->

    <!-- End Navbar -->
    <div class="card shadow-lg mx-4 card-profile-bottom">
      <div class="card-body p-3">
        <div class="row gx-4">
          <div class="col-auto">
            <div class="avatar avatar-xl position-relative">
              <img src="../../laundry-service-website-template/img/<?php echo $_SESSION['user']['Profile_Picture'];?>" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
            </div>
          </div>
          <div class="col-auto my-auto">
            <div class="h-100">
              <h5 class="mb-1">
              <?php echo $_SESSION['user']['User_Name'];?>
              </h5>
              <p class="mb-0 font-weight-bold text-sm">
              <?php echo $_SESSION['user']['Email'];?>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-md-8">
          <div class="card">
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
                <button class="btn btn-primary" name="update">UPDATE PROFILE</button>
              </div>
              </form>
            </div>
          </div>
        </div>
     

        <div class="col-md-4 grid-margin stretch-card " style="height: 420px;">
                <div class="card bg-primary" style="border-radius: 20px;">
                  <div class="card-body">
                        <div class="iq-card-header d-flex justify-content-between align-items-center mb-0">
                           <div class="iq-header-title">
                            <br>
                              <h4 class="card-title mb-0 text-light">Personal Details</h4><br>
                           </div>
                        </div>
                        <div class="iq-card-body">
                           <ul class="list-inline p-0 mb-0">
                           <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">First Name</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['First_name'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Last Name</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['Last_Name'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">User Name</h6>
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
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Registration Date</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['registration_date'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Postal Code</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['Postal_Code'];?></p>
                                 </div>
                              </li>
                              <li>
                                 <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="text-light">Gender</h6>
                                    <p class="mb-0 text-light" ><?php echo $_SESSION['user']['Gender'];?></p>
                                 </div>
                              </li>

                           </ul>
                        </div>
                  </div>
                </div>
              </div>
      </div>
    

      
<?php include "footer.php"; ?>
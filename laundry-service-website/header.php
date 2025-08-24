<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DRYME</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/Laundry_Icon.png" rel="icon">

    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="js/toatsr.js"></script>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;800&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <!-- toastr  -->
    <link rel="stylesheet" href="css/toastr.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">



       <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- custom css file link  -->
<link rel="stylesheet" href="css/cart.css">
</head>
<style>
    .cart {
  position: relative;
  display: block;
  width: 28px;
  height: 28px;
  height: auto;
  overflow: hidden;
    }
  .material-icons {
    position: relative;
    top: 4px;
    z-index: 1;
    font-size: 24px;
    color: black;
  }
  .count {
    position: absolute;
    top: 0;
    right: 0;
    z-index: 2;
    font-size: 11px;
    border-radius: 50%;
    background: #d60b28;
    width: 16px;
    height: 16px;
    line-height:16px;
    display: block;
    text-align: center;
    color: white;
    font-family: 'Roboto', sans-serif;
    font-weight: bold;
  }

</style>
<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-primary py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white pr-3" href="FAQs.php">FAQs</a>
                        <span class="text-white">|</span>
                        <a class="text-white px-3" href="help.php">Help</a>
                        <span class="text-white">|</span>
                        <a class="text-white pl-3" href="support.php">Support</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white px-3" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-white pl-3" href="">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0" style="margin-bottom: -50px;">
        <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="" class="navbar-brand">
                    <h1 class="m-0 text-secondary"><span class="text-primary">DRY</span>ME</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="service.php" class="nav-item nav-link">Services</a>
                        <a href="products.php" class="nav-item nav-link">Products</a>
                        <a href="pricing.php" class="nav-item nav-link">Pricing</a>
                        <a href="about.php" class="nav-item nav-link">About</a>

                        <!-- <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu border-0 rounded-0 m-0">
                                <a href="blog.html" class="dropdown-item">Blog Grid</a>
                                <a href="single.html" class="dropdown-item">Blog Detail</a>
                            </div>
                        </div> -->
                        <a href="contact.php" class="nav-item nav-link">Contact</a>
                        <!-- <a href="cart.php" class="nav-item nav-link">
                            <div class="cart">
                                <span class="count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                                <i class="material-icons">shopping_cart</i>
                            </div>
                        </a> -->

                        
<!-- 
                        <a href="profile.php" class="nav-item nav-link">
                            <div class="user-profile">
                                <i style="font-size: 22px; margin-top: 5px;" class="fas fa-user"></i>
                            </div>
                        </a>
                        <a href="logout.php" class="nav-item nav-link">
                            <div class="user-profile">
                                <i style="font-size: 22px; margin-top: 5px; color: #d60b28;" class="fa-solid fa-right-from-bracket"></i>
                            </div>
                        </a> -->

                        <a href="<?php
                            if (empty($_SESSION['user'])) {
                                echo 'login.php';
                            } elseif (empty($_SESSION['cart'])) {
                                echo 'javascript:void(0);'; // Replace with actual JavaScript function for the popup
                            } else {
                                echo 'cart.php';
                            }
                        ?>" class="nav-item nav-link">
                            <div class="cart">
                                <span class="count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>
                                <i class="material-icons">shopping_cart</i>
                            </div>
                        </a>


                        <?php if (!empty($_SESSION['user'])): ?>
                            <!-- User is logged in -->
                            <a href="profile.php" class="nav-item nav-link">
                                <i style="font-size: 22px; margin-top: 5px;" class="fas fa-user"></i>
                            </a>
                            <a href="logout.php" class="nav-item nav-link">
                                <i style="font-size: 22px; margin-top: 5px; color: #d60b28;" class="fa-solid fa-right-from-bracket"></i>
                            </a>
                        <?php else: ?>
                            <!-- User is not logged in -->
                            <a href="login.php" class="nav-item nav-link">
                                <i style="font-size: 22px; margin-top: 5px;" class="fas fa-user"></i>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->



<?php
include "config.php";
session_start();
//Checking User Logged or Not
// if(empty($_SESSION['user'])){
//  header('location:login.php');
// }


if (isset($_POST['order_now'])) {
    $userid = $_POST['user_id'];
    $price = $_POST['price'];
    $pick_up_localtion = $_POST['pick_up_localtion'];
    $Drop_off_localtion = $_POST['Drop_off_localtion'];
    $service_type = $_POST['service_type'];


  
    // Insert the product details into the database (assuming you have a database connection)
    $insert_query = "INSERT INTO `monthly_plan` (`user_id`, `price`, `pick_up_localtion`, `pick_off_localtion`, `service_type`) VALUES ('$userid','$price','$pick_up_localtion','$Drop_off_localtion','$service_type')";
                
                
    $result = mysqli_query($conn, $insert_query);

    if($insert_query){
        $message = 'Order Successfull! We will contact you soon.';
    }


}


include "header.php";
?>


    <!-- Page Header Start -->
    <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5">
        <div class="container py-5">
            <div class="row align-items-center py-4">
                <div class="col-md-6 text-center text-md-left">
                    <h1 class="mb-4 mb-md-0 text-white">Pricing Plan</h1>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="btn text-white" href="index.php">Home</a>
                        <i class="fas fa-angle-right text-white"></i>
                        <a class="btn text-white disabled" href="">Pricing</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Start -->

    <!-- Pricing Plan Start -->
    <div class="container-fluid pt-5 pb-3">
        <div class="container">
            <h6 class="text-secondary text-uppercase text-center font-weight-medium mb-3">Our Pricing Plan</h6>
            <h1 class="display-4 text-center mb-5">PAY ON DELIVERY!</h1>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="bg-light text-center mb-2 pt-4">
                        <div class="d-inline-flex flex-column align-items-center justify-content-center bg-secondary rounded-circle shadow mt-2 mb-4" style="width: 200px; height: 200px; border: 15px solid #ffffff;">
                            <h3 class="text-white">Basic</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top" style="font-size: 18px; line-height: 45px;">RS</small><span style="font-size: 40px;">500</span><small class="align-bottom" style="font-size: 14px; line-height: 40px;">/ Mo</small>
                            </h1>
                        </div>
                        <div class="d-flex flex-column align-items-center py-3">
                            <p>4 T-Shirts</p>
                            <p>1 Pair of Jeans</p>
                            <p>3 Button-Down Shirts</p>
                            <p>1 Pair of Shorts</p>
                            <p>6 Pair of Socks</p>
                            <p>1 Towel</p>
                            <p>1 Set of Sheets</p>
                        </div>
                        <!-- <a href="" class="btn btn-secondary py-2 px-4">Book Now</a> -->

                        <?php
                        if (!empty($_SESSION['user'])) {
                            // User is logged in
                            echo '<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModal">Book Now</button>';
                        } else {
                            // User is not logged in
                            echo '<a href="login.php" class="btn btn-secondary">Book Now</a>';
                        }
                        ?>

                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="bg-light text-center mb-2 pt-4">
                        <div class="d-inline-flex flex-column align-items-center justify-content-center bg-primary rounded-circle shadow mt-2 mb-4" style="width: 200px; height: 200px; border: 15px solid #ffffff;">
                            <h3 class="text-white">Standard</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top" style="font-size: 18px; line-height: 45px;">RS</small><span style="font-size: 40px;">800</span><small class="align-bottom" style="font-size: 14px; line-height: 40px;">/ Mo</small>
                            </h1>
                        </div>
                        <div class="d-flex flex-column align-items-center py-3">
                            <p>4 T-Shirts</p>
                            <p>2 Pair of Jeans</p>
                            <p>4 Button-Down Shirts</p>
                            <p>2 Pair of Shorts</p>
                            <p>6 Pair of Socks</p>
                            <p>2 Towel</p>
                            <p>2 Set of Sheets</p>
                        </div>
                        <!-- <a href="" class="btn btn-primary py-2 px-4">Book Now</a> -->

                        <?php
                        if (!empty($_SESSION['user'])) {
                            // User is logged in
                            echo '<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal1">Book Now</button>';
                        } else {
                            // User is not logged in
                            echo '<a href="login.php" class="btn btn-primary">Book Now</a>';
                        }
                        ?>

                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="bg-light text-center mb-2 pt-4">
                        <div class="d-inline-flex flex-column align-items-center justify-content-center bg-secondary rounded-circle shadow mt-2 mb-4" style="width: 200px; height: 200px; border: 15px solid #ffffff;">
                            <h3 class="text-white">Premium</h3>
                            <h1 class="display-4 text-white mb-0">
                                <small class="align-top" style="font-size: 18px; line-height: 45px;">RS</small><span style="font-size: 40px;">1200</span><small class="align-bottom" style="font-size: 14px; line-height: 40px;">/ Mo</small>
                            </h1>
                        </div>
                        <div class="d-flex flex-column align-items-center py-3">
                            <p>6 T-Shirts</p>
                            <p>3 Pair of Jeans</p>
                            <p>4 Button-Down Shirts</p>
                            <p>2 Pair of Shorts</p>
                            <p>8 Pair of Socks</p>
                            <p>2 Towel</p>
                            <p>2 Set of Sheets</p>
                        </div>
                        <!-- <a href="" class="btn btn-secondary py-2 px-4">Book Now</a> -->

                        <?php
                        if (!empty($_SESSION['user'])) {
                            // User is logged in
                            echo '<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModal2">Book Now</button>';
                        } else {
                            // User is not logged in
                            echo '<a href="login.php" class="btn btn-secondary">Book Now</a>';
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pricing Plan End -->

<?php
include "footer.php";
?>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Address</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
            <div class="row">
                <div class="col-12" style="display: none;">
                    <label for="">User Id</label>
                    <input type="text" class="form-control" name="user_id" value="<?php echo $_SESSION['user']['id'];?>">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Price</label>
                    <input readonly type="text" name="price" class="form-control" value="500">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Service Type</label>
                    <input readonly type="text" name="service_type" class="form-control" value="Basic">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Pick up Location*</label>
                    <input type="text" name="pick_up_localtion" class="form-control">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Drop off Location*</label>
                    <input type="text" name="Drop_off_localtion" class="form-control">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="order_now" class="btn btn-primary">Order Now</button>
        </div>
    </form>
    </div>
  </div>
</div>


<!-- Modal 1 -->
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
            <div class="row">
                <div class="col-12" style="display: none;">
                    <label for="">User Id</label>
                    <input type="text" class="form-control" name="user_id" value="<?php echo $_SESSION['user']['id'];?>">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Price</label>
                    <input readonly type="text" name="price" class="form-control" value="800">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Service Type</label>
                    <input readonly type="text" name="service_type" class="form-control" value="Standard">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Pick up Location*</label>
                    <input type="text" name="pick_up_localtion" class="form-control">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Drop off Location*</label>
                    <input type="text" name="Drop_off_localtion" class="form-control">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="order_now" class="btn btn-primary">Order Now</button>
        </div>
    </form>
    </div>
  </div>
</div>


<!-- Modal 2 -->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
            <div class="row">
                <div class="col-12" style="display: none;">
                    <label for="">User Id</label>
                    <input type="text" class="form-control" name="user_id" value="<?php echo $_SESSION['user']['id'];?>">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Price</label>
                    <input readonly type="text" name="price" class="form-control" value="1200">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Service Type</label>
                    <input readonly type="text" name="service_type" class="form-control" value="Premium">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Pick up Location*</label>
                    <input type="text" name="pick_up_localtion" class="form-control">
                </div>
                <br><br><br><br>
                <div class="col-12">
                    <label for="">Drop off Location*</label>
                    <input type="text" name="Drop_off_localtion" class="form-control">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="order_now" class="btn btn-primary">Order Now</button>
        </div>
    </form>
    </div>
  </div>
</div>
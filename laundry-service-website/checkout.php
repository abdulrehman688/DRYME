<?php

session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';

if (isset($_POST['order_btn'])) {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $method = $_POST['method'];
    // $flat = $_POST['flat'];
    // $street = $_POST['street'];
    // $city = $_POST['city'];
    // $state = $_POST['state'];
    // $country = $_POST['country'];
    // $pin_code = $_POST['pin_code'];
    $total_price = $_POST['total_price'];
    $total_product = $_POST['total_products'];


    // Insert order details into the database
    $detail_query = mysqli_query($conn, "INSERT INTO `new_order`(`user_id`, `name`, `number`, `email`, `method`, `total_products`, `total_price`) VALUES ('$user_id','$name', '$number', '$email', '$method', '$total_product', '$total_price')");
    
    // Get the cart items from the session
    $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

    
    // Check if the query was successful
    if ($detail_query) {
        // Get the last inserted ID
        $last_inserted_id = mysqli_insert_id($conn);

        // Store the last inserted ID in a session variable
        $_SESSION['last_order_id'] = $last_inserted_id;
        
    }


    if($detail_query){
        header("Location: confirm_order.php");
        exit;
    }
}








$grand_total = 0;

foreach ($_SESSION['cart'] as $product_item) {
    $product_subtotal = $product_item['price'] * $product_item['quantity'];
    $grand_total += $product_subtotal;
}

$total_products = count($_SESSION['cart']);



include "header.php";
?>



 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5" style="margin-top: -50px;">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Checkout</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->



<div class="container">

    <section class="checkout-form">

        <h1 class="heading">Complete Your Order</h1>       

<form action="" method="post">
            <div class=" row">
            <div class="inputBox col-6" style="display: none;">
                    <label>user_id</label>
                    <input type="text" placeholder="user_id" name="user_id" value="<?php echo $_SESSION['user']['id'] ?>" required>
                </div>
                <div class="inputBox col-6">
                    <label>Your Name</label>
                    <input type="text" placeholder="Enter your name" name="name" required>
                </div>
                <div class="inputBox col-6">
                    <label>Your Number</label>
                    <input type="tel" placeholder="Enter your number" name="number" required>
                </div>
                <div class="inputBox col-6">
                    <label>Your Email</label>
                    <input type="email" placeholder="Enter your email" name="email" required>
                </div>
                <div class="inputBox col-6">
                    <label>Payment Method</label>
                    <select disabled name="method">
                        <option value="cash on delivery" selected>Cash on Delivery</option>
                        <option value="credit card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>
                <!-- <div class="inputBox col-6">
                    <label>Address Line 1</label>
                    <input type="text" placeholder="e.g. flat no." name="flat" required>
                </div>
                <div class="inputBox col-6">
                    <label>Address Line 2</label>
                    <input type="text" placeholder="e.g. street name" name="street" required>
                </div>
                <div class="inputBox col-6">
                    <label>City</label>
                    <input type="text" placeholder="e.g. Karachi" name="city" required>
                </div>
                <div class="inputBox col-6">
                    <label>State</label>
                    <input type="text" placeholder="e.g. Sindh" name="state" required>
                </div>
                <div class="inputBox col-6">
                    <label>Country</label>
                    <input type="text" placeholder="e.g. Pakistan" name="country" required>
                </div>
                <div class="inputBox col-6">
                    <label>Pin Code</label>
                    <input type="text" placeholder="e.g. 123456" name="pin_code" required>
                </div> -->
                <div class="inputBox col-6">
                    <label>Total Price:</label>
                    <input type="text" readonly placeholder="Total Price" name="total_price" value="<?php echo number_format($grand_total, 2); ?>" required>
                </div>
                <div class="inputBox col-6">
                    <label>Total Items:</label>
                    <input type="text" readonly placeholder="Total Items in cart" name="total_products" value="<?php echo $total_products; ?>" required>
                </div>
            </div>
            <div style="display: flex; justify-content: center;">
                <input type="submit" class="btn btn-lg btn-primary" style="border-radius: 5px; width: 200px;" value="Continue" name="order_btn" class="btn">
            </div>
        </form>
    </section>
</div>



<?php
include "footer.php";
?>


<!-- custom js file link -->
<script src="js/script.js"></script>

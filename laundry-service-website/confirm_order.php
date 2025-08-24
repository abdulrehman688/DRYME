<?php

session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';


    // Get the cart items from the session
    $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

   // Calculate total price
    $price_total = 0;
    $product_name = [];

    foreach ($cartItems as $product_item) {
        $product_name[] = $product_item['title'] . ' (' . $product_item['quantity'] . ')';
        $product_price = $product_item['price'] * $product_item['quantity'];
        $price_total += $product_price;
    }


    $total_product = implode(', ', $product_name);



        if (isset($_POST['save_to_db_btn'])) {
            // Get the cart items from the session
            $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        
            // Insert each product from the cart into the database
            foreach ($cartItems as $product_item) {
                $order_id = $_SESSION['last_order_id'];
                $product_id = $product_item['id'];
                $title = $product_item['title'];
                $price = $product_item['price'];
                $quantity = $product_item['quantity'];
                $user_id = $_SESSION['user']['id'];

        
                // Insert the product details into the database (assuming you have a database connection)
                $insert_query = "INSERT INTO `ordered_products`(`Order_Id`, `product_id`, `title`, `price`, `quantity`, `user_id`) VALUES ('$order_id', '$product_id', '$title', '$price', '$quantity', '$user_id')";
                $result = mysqli_query($conn, $insert_query);
                
                // Handle errors or success messages for each product insertion if needed
                // ...
            }
        
             // If the order details insertion is successful, clear the cart session
             if ($insert_query) {
                unset($_SESSION['cart']);
                header("location: order_confirmed.php");
            }
        }


        include "header.php";
?>



 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5" style="margin-top: -50px;">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Confirm Order</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Confirm Order</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->



<div class="container">

    <section class="checkout-form">

        <h1 class="heading">Complete Your Order</h1>

        
        <div class="display-order">
            <div class="row" style="display: flex; justify-content: center;">
                <?php
                $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
                $grand_total = 0;
                
                
                if (!empty($cartItems)) {
                    foreach ($cartItems as $product_item) {
                        $total_price = $product_item['price'] * $product_item['quantity'];
                        $grand_total += $total_price;
                        ?>
                        <div class="card col-4">
                            <img src="../Admin/pages/Users/<?= $product_item['image']; ?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title" style="text-align: left;"><strong>Title: </strong> <?= $product_item['title']; ?></h5>
                            <h5 class="card-title" style="text-align: left;"><strong>Quantity: </strong> (<?= $product_item['quantity']; ?>)</h5>
                            <h5 class="card-title" style="text-align: left;"><strong>Price: </strong> (<?= $product_item['price']; ?>)</h5>
                            <h5 class="card-title" style="text-align: left;"><strong>Total Price: </strong> (<?= $total_price; ?>)</h5>
                            
                        </div>
                        <a href="productdetail2.php?id=<?php echo $product_item["id"] ?>" class="btn btn-primary">Product Detail</a>
                        <br>
                    </div>
                    <?php
                    }
                } else {
                    echo "<div class='display-order'><span>Your cart is empty!</span></div>";
                }
                ?>
            </div>

            <span class="grand-total">Grand Total: PKR <?= number_format($grand_total, 2); ?>/-</span>
            <form action="" method="post">
                
                <input type="hidden" name="order_id" id="" value="<?php echo isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 'Not available'; ?>">
                <input type="hidden" name="id" id="" value="<?php echo $product_item["id"] ?>">
                <input type="hidden" name="title" id="" value="<?php echo $product_item["title"] ?>">
                <input type="hidden" name="price" id="" value="<?php echo $product_item["price"] ?>">
                <input type="hidden" name="quantity" id="" value="<?php echo $product_item["quantity"] ?>">
                <input type="hidden" name="user_id" id="" value="<?php echo $_SESSION['user']['id'] ?>">
                
                <input type="submit" class="btn btn-lg btn-primary" style="border-radius: 5px; width: 200px;" name="save_to_db_btn" value="Confirm Order" id="order_now">
            </form>
            </div>

    </section>
</div>




<?php
include "footer.php";
?>


<!-- custom js file link -->
<script src="js/script.js"></script>

<!-- JavaScript and HTML -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        <?php if ($detail_query) { ?>
            // Trigger the button click
            document.getElementById('order_now').click();
        <?php } ?>
    });
</script>
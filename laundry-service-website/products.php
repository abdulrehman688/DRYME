<?php
include "config.php";

session_start();
//Checking User Logged or Not
// if(empty($_SESSION['user'])){
//  header('location:login.php');
// }

$intervalInSeconds = 30; // Time gap in seconds
$currentTime = time();
$lastQueryTime = $_SESSION['lastQueryTime'] ?? 0;
$lastQueryRandomSeed = $_SESSION['lastQueryRandomSeed'] ?? null;

// Check if the time gap has passed since the last query
if ($currentTime - $lastQueryTime >= $intervalInSeconds) {
    $_SESSION['lastQueryTime'] = $currentTime;

    // Generate a new random seed for ordering the results
    $randomSeed = mt_rand();
    $_SESSION['lastQueryRandomSeed'] = $randomSeed;

    $select = "SELECT * FROM laundaryproducts ORDER BY RAND($randomSeed)";
    $select_run = mysqli_query($conn, $select);

    // Rest of your code to fetch and display/query results
} else {
    // Use the previous random seed for ordering the results
    if ($lastQueryRandomSeed !== null) {
        $select = "SELECT * FROM laundaryproducts ORDER BY RAND($lastQueryRandomSeed)";
        $select_run = mysqli_query($conn, $select);

        // Rest of your code to fetch and display/query results
    } else {
        // Handle the case where there's no valid random seed
    }
}


$select_categories = "SELECT DISTINCT category FROM laundaryproducts ORDER BY RAND(1) limit 14";
$categories_result = mysqli_query($conn, $select_categories);


if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['descripition'];
    $image = $_POST['image'];
    $price = $_POST['price'];
    $brand = $_POST['brand'];
    $weight = $_POST['weight'];

    // Check if the cart is already present in local storage
    $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

    // Check if the product is already in the cart
    $product_exists = false;
    foreach ($cart_items as $item) {
        if ($item['id'] === $id) {
            $product_exists = true;
            break;
        }
    }

    if ($product_exists) {
        $message = 'Product already added to cart';
    } else {
        $product = [
            'id' => $id, // Add the product ID to the cart item
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'price' => $price,
            'brand' => $brand,
            'weight' => $weight,
            'quantity' => 1,
            // You can also store the user id in the cart item if needed
            // 'user' => $_SESSION['user']['id'],
        ];

        // Add the product to the cart
        $cart_items[] = $product;
        $_SESSION['cart'] = $cart_items;

        $message = 'Product added to cart successfully';
    }
}

include "header.php";
?>


<script src="../laundry-service-website-template/js/pagination.js"></script>

<!-- Display the messages using JavaScript Toastr library -->

 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5" style="margin-top: -50px;">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Products</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Products</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->

<!-- Products-->

<style>
    .container .buttton-deco{
      text-decoration: none;
      font-size: 15px;
      /* font-weight: 600; */
      color: #BD3939;
  }
</style>

<div class="container py-3">
    <div style="text-align: center; padding-left: 12px; padding-right: 12px;">
    <h3>Find Your Favorites</h3>
    <br>
        <?php while ($category_row = mysqli_fetch_assoc($categories_result)) { ?>
          <button class="btn btn-light" style="margin-right: 10px; margin-bottom: 10px; box-shadow: 1px 1px 3px #888888; border-radius: 14px;">
            <a href="filtered_products.php?category=<?php echo urlencode($category_row['category']); ?>" class="buttton-deco" >
              <?php echo $category_row['category']; ?>
            </a>
          </button> 
        <?php } ?>
    </div>
</div>


<section style="background-color: #eee; margin-top: -50px;">
  <div class="container py-5 card-content">

  <?php $i = 1;
        while ($row = mysqli_fetch_assoc($select_run)) { ?>

    <div class="row justify-content-center mb-3 caard">
      <div class="col-md-12 col-xl-10">
        <div class="card shadow-0 border rounded-3">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12 col-lg-3 col-xl-3 mb-4 mb-lg-0">
                <div class="bg-image hover-zoom ripple rounded ripple-surface">
                  <img src="../Admin/pages/Users/<?php echo $row["img"] ?>"
                    class="w-100" style="height: 150px;" />
                  <a href="#!">
                    <div class="hover-overlay">
                      <div class="mask" style="background-color: rgba(253, 253, 253, 0.15);"></div>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-md-6 col-lg-6 col-xl-6">
                <h5><?php echo $row["Title"] ?></h5>
                <div class="d-flex flex-row">
                  <div class="text-danger mb-1 me-2">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                  </div>
                  <span>310</span>
                </div>
                <div class="mt-1 mb-0 text-muted small">
                  <strong>Quantity</strong>
                  <span class="text-primary"> • </span>
                  <span><?php echo $row["Quantity"] ?></span>
                  <span class="text-primary"> • </span>
                  <strong>Brand</strong>
                  <span class="text-primary"> • </span>
                  <span><?php echo $row["brand"] ?><br /></span>
                </div>
                <div class="mb-2 text-muted small">
                  <strong>Weight</strong>
                  <span class="text-primary"> • </span>
                  <span><?php echo $row["weight"] ?></span>
                  <span class="text-primary"> • </span>
                  <strong>Category</strong>
                  <span class="text-primary"> • </span>
                  <span><?php echo $row["category"] ?></span>
                </div>
                <p class="text-truncate mb-4 mb-md-0">
                <?php echo $row["Descripition"] ?>
                </p>
              </div>
              <div class="col-md-6 col-lg-3 col-xl-3 border-sm-start-none border-start">
                <div class="d-flex flex-row align-items-center mb-1">
                  <h4 class="mb-1 me-1">PKR <?php echo $row["Price"] ?></h4>
                </div>
                <h6 class="text-success">Free shipping</h6>
            <!-- <form method="post">
                <div class="d-flex flex-column mt-4">
                    <a class="btn btn-primary btn-sm" href="productdetail2.php?id=<?php echo $row["id"] ?>" type="button">Details</a>
                    <input type="hidden" name="image" value="<?php echo $row["img"] ?>">
                    <input type="hidden" name="title" value="<?php echo $row["Title"] ?>">
                    <input type="hidden" name="descripition" value="<?php echo $row["Descripition"] ?>">
                    <input type="hidden" name="price" value="<?php echo $row["Price"] ?>">
                    <input type="hidden" name="brand" value="<?php echo $row["brand"] ?>">
                    <input type="hidden" name="weight" value="<?php echo $row["weight"] ?>">
                    <input type="hidden" name="user" value="<?php echo $_SESSION['user']['id'];?>">

                    <input type="submit" class="btn btn-outline-primary btn-sm mt-2" value="Add to Cart" name="add_to_cart">

                </div>
            </form> -->
 
            <form method="post">
                <div class="d-flex flex-column mt-4">
                    <a class="btn btn-primary btn-sm" href="productdetail2.php?id=<?php echo $row["id"] ?>" type="button">Details</a>

                    <!-- Other product details as hidden inputs -->
                    <input type="hidden" name="image" value="<?php echo $row["img"] ?>">
                    <input type="hidden" name="title" value="<?php echo $row["Title"] ?>">
                    <input type="hidden" name="descripition" value="<?php echo $row["Descripition"] ?>">
                    <input type="hidden" name="price" value="<?php echo $row["Price"] ?>">
                    <input type="hidden" name="brand" value="<?php echo $row["brand"] ?>">
                    <input type="hidden" name="weight" value="<?php echo $row["weight"] ?>">
                    <input type="hidden" name="id" value="<?php echo $row["id"] ?>">

                    <?php
                    if (!empty($_SESSION['user'])) {
                        // User is logged in
                        echo '<input type="submit" class="btn btn-outline-primary btn-sm mt-2" value="Add to Cart" name="add_to_cart">';
                    } else {
                        // User is not logged in
                        echo '<a href="login.php" class="btn btn-outline-primary btn-sm mt-2">Add to Cart</a>';
                    }
                    ?>
                </div>
            </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  
    <?php $i++;
        } ?>
        <br><br>
  <div class="pagination pagination-lg" style="display: flex; justify-content: center;">
    <li class="page-item previous-page disable"><a class="page-link" href="#">Prev</a></li>
    <li class="page-item current-page active"><a class="page-link" href="#">1</a></li>
    <li class="page-item dots"><a class="page-link" href="#">...</a></li>
    <li class="page-item current-page"><a class="page-link" href="#">5</a></li>
    <li class="page-item current-page"><a class="page-link" href="#">6</a></li>
    <li class="page-item dots"><a class="page-link" href="#">...</a></li>
    <li class="page-item current-page"><a class="page-link" href="#">10</a></li>
    <li class="page-item next-page"><a class="page-link" href="#">Next</a></li>
  </div>
  </div>
</section>

<!-- Products-->

   <!-- Testimonial Start -->
   <div class="container-fluid py-5">
        <div class="container">
            <h6 class="text-secondary text-uppercase text-center font-weight-medium mb-3">Testimonial</h6>
            <h1 class="display-4 text-center mb-5">Our Clients Say</h1>
            <div class="owl-carousel testimonial-carousel">
                <div class="testimonial-item">
                    <img class="position-relative rounded-circle bg-white shadow mx-auto" src="img/testimonial-1.jpg" style="width: 100px; height: 100px; padding: 12px; margin-bottom: -50px; z-index: 1;" alt="">
                    <div class="bg-light text-center p-4 pt-0">
                        <h5 class="font-weight-medium mt-5">John D</h5>
                        <p class="m-0">Fast & fresh laundry, impeccable service! - Highly satisfied customer</p>
                    </div>
                </div>
                <div class="testimonial-item">
                    <img class="position-relative rounded-circle bg-white shadow mx-auto" src="img/testimonial-2.jpg" style="width: 100px; height: 100px; padding: 12px; margin-bottom: -50px; z-index: 1;" alt="">
                    <div class="bg-light text-center p-4 pt-0">
                        <h5 class="font-weight-medium mt-5">Anna P</h5>
                        <p class="m-0">Effortless laundry, thrilled with results! - Superb experience</p>
                    </div>
                </div>
                <div class="testimonial-item">
                    <img class="position-relative rounded-circle bg-white shadow mx-auto" src="img/testimonial-3.jpg" style="width: 100px; height: 100px; padding: 12px; margin-bottom: -50px; z-index: 1;" alt="">
                    <div class="bg-light text-center p-4 pt-0">
                        <h5 class="font-weight-medium mt-5">Mark S</h5>
                        <p class="m-0">Reliable & quick laundry solutions, impressed! - A happy client</p>
                    </div>
                </div>
                <div class="testimonial-item">
                    <img class="position-relative rounded-circle bg-white shadow mx-auto" src="img/testimonial-4.jpg" style="width: 100px; height: 100px; padding: 12px; margin-bottom: -50px; z-index: 1;" alt="">
                    <div class="bg-light text-center p-4 pt-0">
                        <h5 class="font-weight-medium mt-5">Sarah W</h5>
                        <p class="m-0">Exceptional service, laundry made stress-free! - Highly recommended</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <?php
include "footer.php";
?>


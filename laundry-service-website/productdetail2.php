<?php
include "config.php";

session_start();
//Checking User Logged or Not
// if(empty($_SESSION['user'])){
//  header('location:login.php');
// }

if (isset($_GET["id"])) { 
    $idget = $_GET["id"];
    $select = "SELECT * FROM `laundaryproducts` WHERE `id` = $idget";

    $select_run = mysqli_query($conn, $select);

    if ($select_run) { 
        while ($row = mysqli_fetch_assoc($select_run)){
            $id = $row["id"];
            $img = $row["img"];
            $img2 = $row["img2"];
            $img3 = $row["img3"];

            $Title = $row["Title"];
            $Descripition = $row["Descripition"];
            $Price = $row["Price"];
            $Quantity = $row["Quantity"];
            $brand = $row["brand"];
            $weight = $row["weight"];
            $is_available = $row["is_available"];

      
        }
    } else {
        echo "Error";
    }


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

<style>

/*****************globals*************/
body {
  font-family: 'open sans';
  overflow-x: hidden; }

img {
  max-width: 100%; }

.preview {
  display: -webkit-box;
  display: -webkit-flex;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;
  -webkit-flex-direction: column;
      -ms-flex-direction: column;
          flex-direction: column; }
  @media screen and (max-width: 996px) {
    .preview {
      margin-bottom: 20px; } }

.preview-pic {
  -webkit-box-flex: 1;
  -webkit-flex-grow: 1;
      -ms-flex-positive: 1;
          flex-grow: 1; }

.preview-thumbnail.nav-tabs {
  border: none;
  margin-top: 15px; }
  .preview-thumbnail.nav-tabs li {
    width: 18%;
    margin-right: 2.5%; }
    .preview-thumbnail.nav-tabs li img {
      max-width: 100%;
      display: block; }
    .preview-thumbnail.nav-tabs li a {
      padding: 0;
      margin: 0; }
    .preview-thumbnail.nav-tabs li:last-of-type {
      margin-right: 0; }

.tab-content {
  overflow: hidden; }
  .tab-content img {
    width: 100%;
    -webkit-animation-name: opacity;
            animation-name: opacity;
    -webkit-animation-duration: .3s;
            animation-duration: .3s; }

.card {
  margin-top: 50px;
  background: #eee;
  padding: 3em;
  line-height: 1.5em; }

@media screen and (min-width: 997px) {
  .wrapper {
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex; } }

.details {
  display: -webkit-box;
  display: -webkit-flex;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;
  -webkit-flex-direction: column;
      -ms-flex-direction: column;
          flex-direction: column; }

.colors {
  -webkit-box-flex: 1;
  -webkit-flex-grow: 1;
      -ms-flex-positive: 1;
          flex-grow: 1; }

.product-title, .price, .sizes, .colors {
  text-transform: UPPERCASE;
  font-weight: bold; }

.checked, .price span {
  color: #ff9f1a; }

.product-title, .rating, .product-description, .price, .vote, .sizes {
  margin-bottom: 15px; }

.product-title {
  margin-top: 0; }

.size {
  margin-right: 10px; }
  .size:first-of-type {
    margin-left: 40px; }

.color {
  display: inline-block;
  vertical-align: middle;
  margin-right: 10px;
  height: 2em;
  width: 2em;
  border-radius: 2px; }
  .color:first-of-type {
    margin-left: 20px; }

.add-to-cart, .like {
  background: #ff9f1a;
  padding: 1.2em 1.5em;
  border: none;
  text-transform: UPPERCASE;
  font-weight: bold;
  color: #fff;
  -webkit-transition: background .3s ease;
          transition: background .3s ease; }
  .add-to-cart:hover, .like:hover {
    background: #b36800;
    color: #fff; }

.not-available {
  text-align: center;
  line-height: 2em; }
  .not-available:before {
    font-family: fontawesome;
    content: "\f00d";
    color: #fff; }

.orange {
  background: #ff9f1a; }

.green {
  background: #85ad00; }

.blue {
  background: #0076ad; }

.tooltip-inner {
  padding: 1.3em; }

@-webkit-keyframes opacity {
  0% {
    opacity: 0;
    -webkit-transform: scale(3);
            transform: scale(3); }
  100% {
    opacity: 1;
    -webkit-transform: scale(1);
            transform: scale(1); } }

@keyframes opacity {
  0% {
    opacity: 0;
    -webkit-transform: scale(3);
            transform: scale(3); }
  100% {
    opacity: 1;
    -webkit-transform: scale(1);
            transform: scale(1); } }

/*# sourceMappingURL=style.css.map */
</style>

 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Product Detail</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Product Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->

<!-- Products-->


<div class="container">
		<div class="card">
			<div class="container-fliud">
				<div class="wrapper row">
					<div class="preview col-md-6">
						
						<div class="preview-pic tab-content">
						  <div class="tab-pane active" id="pic-1"><img src="../Admin/pages/Users/<?php echo $img ?>" /></div>
						  <div class="tab-pane" id="pic-2"><img src="../Admin/pages/Users/<?php echo $img2 ?>" /></div>
						  <div class="tab-pane" id="pic-3"><img src="../Admin/pages/Users/<?php echo $img3 ?>" /></div>
						  <!-- <div class="tab-pane" id="pic-4"><img src="../Admin/pages/Users/<?php echo $img ?>" /></div> -->
						  <!-- <div class="tab-pane" id="pic-5"><img src="../Admin/pages/Users/<?php echo $img ?>" /></div> -->
                          <ul class="preview-thumbnail nav nav-tabs" style="justify-content: center; height: 80px;">
                            <li class="active"><a data-target="#pic-1" data-toggle="tab"><img src="../Admin/pages/Users/<?php echo $img ?>" /></a></li>
                            <li><a data-target="#pic-2" data-toggle="tab"><img src="../Admin/pages/Users/<?php echo $img2 ?>" /></a></li>
                            <li><a data-target="#pic-3" data-toggle="tab"><img src="../Admin/pages/Users/<?php echo $img3 ?>" /></a></li>
                            <!-- <li><a data-target="#pic-4" data-toggle="tab"><img src="../Admin/pages/Users/<?php echo $img ?>" /></a></li> -->
                            <!-- <li><a data-target="#pic-5" data-toggle="tab"><img src="../Admin/pages/Users/<?php echo $img ?>" /></a></li> -->
                          </ul>
						</div>
						
					</div>
					<div class="details col-md-6">
						<h3 class="product-title"><?php echo $Title ?></h3>
					
						<p class="product-description"><?php echo $Descripition ?></p>
						<h4 class="price">current price: <span><strong>PKR</strong> <?php echo $Price ?></span></h4>
						<!-- <p class="vote"><strong>91%</strong> of buyers enjoyed this product! <strong>(87 votes)</strong></p> -->
                        <h5 class="sizes">Weight:
							<span class="size" data-toggle="tooltip" title="small"><?php echo $weight ?></span>
						</h5>
						<h5 class="sizes">Quantity:
							<span class="size" data-toggle="tooltip" title="small"><?php echo $Quantity ?> in stock</span>
						</h5>
						<div class="action" style="margin-top: 13px;">
							<!-- <button class="add-to-cart btn btn-default" type="button">add to cart</button> -->

              <form method="post">
                <div class="d-flex flex-column mt-4">
                    <!-- Other product details as hidden inputs -->
                    <input type="hidden" name="image" value="<?php echo $img ?>">
                    <input type="hidden" name="title" value="<?php echo $Title ?>">
                    <input type="hidden" name="descripition" value="<?php echo $Descripition ?>">
                    <input type="hidden" name="price" value="<?php echo $Price ?>">
                    <input type="hidden" name="brand" value="<?php echo $brand ?>">
                    <input type="hidden" name="weight" value="<?php echo $weight ?>">
                    <input type="hidden" name="id" value="<?php echo $id ?>">

                    <?php
                    if (!empty($_SESSION['user'])) {
                        // User is logged in
                        echo '<input type="submit" class="add-to-cart btn btn-default" value="Add to Cart" name="add_to_cart">';
                    } else {
                        // User is not logged in
                        echo '<a href="login.php" class="add-to-cart btn btn-default">Add to Cart</a>';
                    }
                    ?>
                </div>
            </form>
							<!-- <button class="like btn btn-default" type="button"><span class="fa fa-heart"></span></button> -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>



<section class="bg-light border-top py-4">
  <div class="container">
    <div class="row gx-4">
      <div class="col-lg-12 mb-4">
        <div class="border rounded-2 px-3 py-2 bg-white">
          <!-- Pills navs -->
          <ul class="nav nav-pills nav-justified mb-3" id="ex1" role="tablist">
            <li class="nav-item d-flex" role="presentation">
              <a class="nav-link d-flex align-items-center justify-content-center w-100 active" id="ex1-tab-1" data-mdb-toggle="pill" href="#ex1-pills-1" role="tab" aria-controls="ex1-pills-1" aria-selected="true">Specification</a>
            </li>
            <li class="nav-item d-flex" role="presentation">
              <a class="nav-link d-flex align-items-center justify-content-center w-100" id="ex1-tab-2" data-mdb-toggle="pill" href="#ex1-pills-2" role="tab" aria-controls="ex1-pills-2" aria-selected="false">Warranty info</a>
            </li>
            <li class="nav-item d-flex" role="presentation">
              <a class="nav-link d-flex align-items-center justify-content-center w-100" id="ex1-tab-3" data-mdb-toggle="pill" href="#ex1-pills-3" role="tab" aria-controls="ex1-pills-3" aria-selected="false">Shipping info</a>
            </li>
          </ul>
          <!-- Pills navs -->

          <!-- Pills content -->
          <div class="tab-content" id="ex1-content">
            <div class="tab-pane fade show active" id="ex1-pills-1" role="tabpanel" aria-labelledby="ex1-tab-1">
            <h5>
              <?php echo $Descripition ?>
            </h5>
              <table class="table border mt-3 mb-2">
                <tr>
                  <th class="py-2">price:</th>
                  <td class="py-2"><strong>PKR</strong> <?php echo $Price ?></td>
                </tr>
                <tr>
                  <th class="py-2">Weight:</th>
                  <td class="py-2"><?php echo $weight ?></td>
                </tr>
                <tr>
                  <th class="py-2">available Quantity:</th>
                  <td class="py-2"><?php echo $Quantity ?></td>
                </tr>
              </table>
            </div>
            <div class="tab-pane fade mb-2" id="ex1-pills-2" role="tabpanel" aria-labelledby="ex1-tab-2">
            Warranty Information: <br />
              We take great pride in the quality and craftsmanship of our products. To ensure your peace of mind, we offer a comprehensive warranty that covers manufacturing defects and workmanship issues for a specified period. Please review the following warranty information:
                <br>
                <br>
                <ul>
                    <li>Coverage: Our warranty extends to all components and parts of the product. It guarantees that your purchase will be free from defects in materials and workmanship under normal use.</li>
                    <li>Duration: The warranty period for this product is [insert duration]. This period begins from the date of purchase, as indicated on your receipt or invoice.</li>
                    <li>Repair or Replacement: If any manufacturing defects or workmanship issues arise within the warranty period, we will repair or replace the product, at our discretion, free of charge. This includes necessary parts and labor.</li>
                    <li>Exclusions: The warranty does not cover damages resulting from misuse, abuse, accidents, unauthorized repairs, or modifications. It also does not cover normal wear and tear, cosmetic damage, or damage caused by external factors beyond our control.</li>
                    <li>How to Claim: In the event of a warranty claim, please contact our customer support team with your proof of purchase and a detailed description of the issue. We will guide you through the process and provide further instructions.</li>
                    <li>Limitations: Our warranty is non-transferable and applies only to the original purchaser. It does not cover any consequential or incidental damages, nor does it extend to any accessories or additional items associated with the product.</li>
                </ul>
                We stand behind the quality of our products and are committed to ensuring your satisfaction. Rest assured that our warranty offers you the protection and support you need for a worry-free ownership experience.
            </div>
            <div class="tab-pane fade mb-2" id="ex1-pills-3" role="tabpanel" aria-labelledby="ex1-tab-3">
            Shipping Information: <br />
            We strive to provide a seamless and efficient shipping experience for our valued customers. Here are some important details regarding our shipping process: <br><br>

                <ul>
                    <li>Shipping Methods:
                        We offer a range of shipping methods to accommodate your preferences and delivery needs. These options may include standard shipping, expedited shipping, and overnight delivery. You can select the desired shipping method during the checkout process.</li>
                    <li>Processing Time:
                    Once your order is placed, we ensure prompt processing to prepare your items for shipment. Our dedicated team works diligently to minimize processing time and get your order ready as quickly as possible. Please note that processing time may vary depending on the availability of the product and any customization requirements.</li>
                    <li>Shipping Time:
                    The shipping time refers to the estimated duration it takes for your package to reach its destination after it has been shipped. Shipping time can vary depending on the shipping method chosen, the shipping destination, and any unforeseen circumstances such as weather conditions or customs delays. During the checkout process, you will have the option to select the preferred shipping method and view the estimated delivery timeframe.</li>
                    <li>Tracking Your Order:
                    To keep you informed about the status of your shipment, we provide tracking details once your package is dispatched. You can use these tracking details to monitor the progress of your order online. Simply enter the provided tracking number on our website or the shipping carrier's website to access real-time updates on the whereabouts of your package.</li>
                    <li>Shipping Costs:
                    Shipping costs are calculated based on various factors, including the weight and dimensions of the package, the shipping method selected, and the destination location. The exact shipping cost for your order will be displayed during the checkout process before you make the final payment.</li>
                    <li>International Shipping:
                    We proudly offer international shipping to customers around the world. However, please note that international shipping may be subject to additional customs duties, taxes, or import fees imposed by the destination country's customs authority. These charges, if applicable, are the responsibility of the recipient and are not included in the purchase price or shipping fee.</li>
                    <br><br>
                    We are committed to ensuring your order reaches you in a timely and secure manner. If you have any further questions or concerns regarding shipping, please don't hesitate to reach out to our customer support team.
                </ul>
               
            </div>
          </div>
          <!-- Pills content -->
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Products-->
<?php
                } else {
                echo "";
            } ?>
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


<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
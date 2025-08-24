<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";
include 'header.php';

$select_categories = "SELECT DISTINCT category FROM laundaryproducts";
$categories_result = mysqli_query($conn, $select_categories);
?>

<script src="../assets/js/pagination.js"></script>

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
    <h3 style="color: white;">Find Products by Categories</h3>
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
<br>
<h2 class="text-center text-dark"><strong>Laundry Products</strong></h2><br>
<div style="display: flex; justify-content: center;">
    <a href="products.php" class="btn btn-danger">Add Products</a>
</div>




<div class="row card-content" style="display: flex; justify-content: center;">
<?php
$selected_category = isset($_GET['category']) ? urldecode($_GET['category']) : null;

if ($selected_category) {
    $sql = "SELECT * FROM laundaryproducts WHERE category = '$selected_category'";
} else {
    $sql = "SELECT * FROM laundaryproducts";
}
$result = mysqli_query($conn, $sql);

if($result){
    while($row=mysqli_fetch_assoc($result)){?>
     <div class="card col-lg-3 col-md-4 m-4 caard">
            <div class="card-body">
                
            <img src="Users/<?php echo $row['img']; ?>" style="height: 150px;" alt="Image Description" class="card-img-top">
            <br>   <br>
            <h5 class="card-title" style="text-align: center;"><?php echo $row['Title']; ?></h5>
            <!-- <p class="card-text">Decscription: <?php echo $row['Descripition']; ?></p> -->
            <p class="card-text">Price: <?php echo $row['Price']; ?></p>
            <p class="card-text">Quantity: <?php echo $row['Quantity']; ?></p>
            <p class="card-text">Brand: <?php echo $row['brand']; ?></p>
            <p class="card-text">Category: <?php echo $row['category']; ?></p>

            <p class="card-text">Weight: <?php echo $row['weight']; ?></p>
            <p class="card-text">is_available: <?php echo $row['is_available']; ?></p>

            <td>
            <a class="btn btn-success" href="productupdate.php?updateid=<?php echo $row['id']; ?>"class="text-light">update</a>
            <a class="btn btn-danger" href="deleteproduct.php?deleteid=<?php echo $row['id']; ?>" class="text-light"></i>Delete</a>
            <a class="btn btn-warming" href="productquantity.php?updateid=<?php echo $row['id']; ?>" class="text-light"></i>Update Quantity</a>
            <a class="btn btn-warming" href="productdetail.php?updateid=<?php echo $row['id']; ?>" class="text-light"></i>View Product</a>
       </td>
            </div>
         
            
        </div> 
  
   <?php } } ?>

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

    <?php
include 'footer.php';
?>




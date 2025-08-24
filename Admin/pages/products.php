<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';
if (isset($_POST['submit'])) {
  $Title=$_POST["Title"];
  $Descripition=$_POST["Descripition"];
  $Price=$_POST["Price"];
  $Quantity=$_POST["Quantity"];
  $brand=$_POST["brand"];
  $category=$_POST["category"];

  $weight=$_POST["weight"];
  $is_available=$_POST["is_available"];

  $img = $_FILES["img"]["name"];
  $tempname = $_FILES["img"]["tmp_name"];
  $folder = "Users/" . $img;

  $img2 = $_FILES["img2"]["name"];
  $tempname = $_FILES["img2"]["tmp_name"];
  $folder = "Users/" . $img2;

  $img3 = $_FILES["img3"]["name"];
  $tempname = $_FILES["img3"]["tmp_name"];
  $folder = "Users/" . $img3;

  $sql = "INSERT INTO `laundaryproducts`( `Title`, `Descripition`, `Price`, `Quantity`, `img`, `img2`, `img3`, `brand`, `category`, `weight`,`is_available`) VALUES ('$Title','$Descripition','$Price`','$Quantity','$img', '$img2', '$img3','$brand','$category','$weight','$is_available')";
  $result = mysqli_query($conn, $sql);

  ?>

  
<div style="display: none;">

<?php

$target_dir ="Users/";
$target_files = $target_dir . basename($_FILES["img"]["name"]);
$uploadOk = 1;
$imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));

// Check if image file is a actual image file or not

if(isset($_POST["submit"])){
$check = getimagesize($_FILES["img"]["tmp_name"]);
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
if(move_uploaded_file($_FILES["img"]["tmp_name"],$target_files))
{
    echo "The file" . htmlspecialchars( basename($_FILES["img"]["name"])). "has been uploaded";
}
else{
    echo "Sorry, your file was not uploaded";
}
}


?>


</div>


<div style="display: none;">

<?php

$target_dir ="Users/";
$target_files = $target_dir . basename($_FILES["img2"]["name"]);
$uploadOk = 1;
$imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));

// Check if image file is a actual image file or not

if(isset($_POST["submit"])){
$check = getimagesize($_FILES["img2"]["tmp_name"]);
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
if(move_uploaded_file($_FILES["img2"]["tmp_name"],$target_files))
{
    echo "The file" . htmlspecialchars( basename($_FILES["img2"]["name"])). "has been uploaded";
}
else{
    echo "Sorry, your file was not uploaded";
}
}


?>


</div>


<div style="display: none;">

<?php

$target_dir ="Users/";
$target_files = $target_dir . basename($_FILES["img3"]["name"]);
$uploadOk = 1;
$imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));

// Check if image file is a actual image file or not

if(isset($_POST["submit"])){
$check = getimagesize($_FILES["img3"]["tmp_name"]);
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
if(move_uploaded_file($_FILES["img3"]["tmp_name"],$target_files))
{
    echo "The file" . htmlspecialchars( basename($_FILES["img3"]["name"])). "has been uploaded";
}
else{
    echo "Sorry, your file was not uploaded";
}
}


?>


</div>

<?php
  if($result){
    
    $_SESSION['status'] = " UPDATED SUCCESSFULLY";
    $_SESSION['status_code'] = "success";
    $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/productsshow.php";
    echo "<script>window.location.href = '$redirectUrl';</script>";
    exit;


} else{
  
    $_SESSION['status'] = " Data not register";
    $_SESSION['status_code'] = "error";
    die(mysqli_error($conn));
echo "error";
}
}   ?>
<br><br><br><br><br><br><br><br>

<div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-6 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5>Add Product</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">Title</label>
                <input type="name" class="form-control" placeholder="Enter Title " name="Title"required>
              </div>
                <div class="mb-3">
                <label class="text-primary">Descripition</label>
                <!-- <input type="name" class="form-control" placeholder="Enter Descripition " name="Descripition" required>   -->
                <textarea class="form-control" placeholder="Enter Descripition " name="Descripition" required cols="30" rows="10"></textarea>              
              </div>
                <div class="mb-3">
                <label class="text-primary">Price</label>
                <input type="number" class="form-control" placeholder="Enter Price" name="Price" required>                
              </div>
                
                <div class="mb-3">
                <label class="text-primary">Quantity</label>
                <input type="number" class="form-control" placeholder="Enter  Quantity" name="Quantity" required>                
              </div>

              <div class="mb-3">
                <label class="text-primary">Brand</label>
                <input type="text" class="form-control" placeholder="Enter Brand" name="brand" required>                
              </div>

              <div class="mb-3">
                <label class="text-primary">Category</label>
                <input type="text" class="form-control" placeholder="Enter Brand" name="category" required>                
              </div>

              <div class="mb-3">
                <label class="text-primary">weight</label>
                <input type="text" class="form-control" placeholder="Enter Weight" name="weight" required>                
              </div>

              <div class="mb-3">
                <label class="text-primary">is_available</label>
                <input type="text" class="form-control" placeholder="is_available" name="is_available" required>                
              </div>
            
               
              <div class="mb-3">
                <label class="text-primary">image 1</label>
                <input class="form-control" type="file" name="img" required>              
              </div>
              <div class="mb-3">
                <label class="text-primary">image 2</label>
                <input class="form-control" type="file" name="img2" required>              
              </div>
              <div class="mb-3">
                <label class="text-primary">image 3</label>
                <input class="form-control" type="file" name="img3" required>              
              </div>
                <div class="text-center">
                  <input class="btn bg-gradient-dark w-100 my-4 mb-2" type="submit" value="Submit" name="submit">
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


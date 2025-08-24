<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';
if (isset($_POST['submit'])) {
  $serviceTitle=$_POST["serviceTitle"];
  $serviceDescription=$_POST["serviceDescription"];
  $servicePrice=$_POST["servicePrice"];
  $duration=$_POST["duration"];
  $is_active=$_POST["is_active"];

  $img = $_FILES["image"]["name"];
  $tempname = $_FILES["image"]["tmp_name"];
  $folder = "Users/" . $img;
  $sql = "INSERT INTO `laundary services`(`serviceTitle`,`serviceDescription`,`serviceImageURL`,`servicePrice`,`duration`,`is_active`) VALUES ('$serviceTitle','$serviceDescription','$img','$servicePrice','$duration','$is_active')";
  $result = mysqli_query($conn, $sql);

  ?>

  
<div style="display: none;">

<?php

$target_dir ="Users/";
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
  if($result){
    
    $_SESSION['status'] = " UPDATED SUCCESSFULLY";
    $_SESSION['status_code'] = "success";
    $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/laundaryshow.php";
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
              <h5>Add Service</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">Service Title</label>
                <input type="name" class="form-control" placeholder="service Title" name="serviceTitle"required>
              </div>
                <div class="mb-3">
                <label class="text-primary">Service Description</label>
                <input type="name" class="form-control" placeholder="Service Description" name="serviceDescription" required>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Service Price</label>
                <input type="name" class="form-control" placeholder="Service Price" name="servicePrice" required>                
              </div>
                
                <div class="mb-3">
                <label class="text-primary">Duration</label>
                <input type="text" class="form-control" placeholder="Duration" name="duration" required>                
              </div>
              <div class="mb-3">
                <label class="text-primary">is_active</label>
                <input type="text" class="form-control" placeholder="is_active" name="is_active" required>                
              </div>
              
            
               
                <div class="mb-3">
                <label class="text-primary">image</label>
                <input class="form-control" type="file" name="image" required>              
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


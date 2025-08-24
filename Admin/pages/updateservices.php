<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';

$id=$_GET['updateid'];
$sql="Select * from `laundary services` where id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

        $id = $row["id"];
        $serviceTitle=$row['serviceTitle'];
        $serviceDescription=$row['serviceDescription'];
        $servicePrice=$row['servicePrice'];
        $duration=$row['duration'];
        $is_active=$row['is_active'];



if(isset($_POST['update'])){
    $serviceTitle=$_POST['serviceTitle'];
    $serviceDescription=$_POST['serviceDescription'];
    $servicePrice=$_POST['servicePrice'];
      $duration=$_POST['duration'];
    $is_active=$_POST['is_active'];

      $serviceImageURL = $_FILES["serviceImageURL"]["name"];
      $tempname = $_FILES["serviceImageURL"]["tmp_name"];
      $folder = "Users/" . $serviceImageURL;
      $sql= "UPDATE `laundary services` SET `serviceTitle`='$serviceTitle',`serviceDescription`='$serviceDescription',`servicePrice`='$servicePrice',`duration`='$duration',`is_active`='$is_active',`serviceImageURL`='$serviceImageURL' WHERE `id`=$id";

    $result=mysqli_query($conn,$sql);


    ?>

  
    <div style="display: none;">
    
    <?php
    
    $target_dir = "Users/";
    $target_files = $target_dir . basename($_FILES["serviceImageURL"]["name"]);
    $uploadOk = 1;
    $imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));
    
    // Check if image file is a actual image file or not
    
    if(isset($_POST["update"])){
    $check = getimagesize($_FILES["serviceImageURL"]["tmp_name"]);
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
    if(move_uploaded_file($_FILES["serviceImageURL"]["tmp_name"],$target_files))
    {
        echo "The file" . htmlspecialchars( basename($_FILES["serviceImageURL"]["name"])). "has been uploaded";
    }
    else{
        echo "Sorry, your file was not uploaded";
    }
    }
    
    
    ?>
    
    
    </div>
    <?php


    if ($result) {
      $_SESSION['status'] = "UPDATED SUCCESSFULLY";
      $_SESSION['status_code'] = "success";
      $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/laundaryshow.php";
      echo "<script>window.location.href = '$redirectUrl';</script>";
      exit;
  } else {
      $_SESSION['status'] = "Data not registered";
      $_SESSION['status_code'] = "error";
      die(mysqli_error($conn));
      echo "error";
  }
  



}   
?> 
<br><br><br><br><br><br><br><br>

<div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-6 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5> Update Service</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">serviceTitle</label>
                <input type="name" class="form-control" placeholder="Enter serviceTitle " name="serviceTitle"required value =<?php echo $serviceTitle;?>>
              </div>
                <div class="mb-3">
                <label class="text-primary">ServiceDescription</label>
                <input type="name" class="form-control" placeholder="Enter serviceDescription " name="serviceDescription" required value =<?php echo $serviceDescription;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">servicePrice</label>
                <input type="name" class="form-control" placeholder="Enter servicePrice" name="servicePrice" required value =<?php echo $servicePrice?>>               
              </div>
              <div class="mb-3">
                <label class="text-primary">duration</label>
                <input type="text" class="form-control" placeholder="Enter serviceLocation" name="duration" required value =<?php echo $duration;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">is_active</label>
                <input type="text" class="form-control" placeholder="Enter serviceLocation" name="is_active" required value =<?php echo $is_active;?>>                
              </div>
            
               
                <div class="mb-3">
                <label class="text-primary">image</label>
                <input class="form-control" type="file" name="serviceImageURL" required >              
              </div>

                <div class="text-center">
                <input class="btn bg-gradient-dark w-100 my-4 mb-2" type="submit" value="Update" name="update"> 
         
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


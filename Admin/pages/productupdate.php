<?php
session_start();
// Checking if the user is logged in or not
if (empty($_SESSION['user'])) {
    header('location:login.php');
}

include 'config.php';
include 'header.php';

$id = $_GET['updateid'];
$sql = "SELECT * FROM `laundaryproducts` WHERE id = $id";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$id = $row["id"];
$Title = $row['Title'];
$Descripition = $row['Descripition'];
$Price = $row['Price'];
$brand = $row['brand'];
$category = $row['category'];
$weight = $row['weight'];
$is_available = $row['is_available'];

if (isset($_POST['update'])) {
    $Title = $_POST['Title'];
    $Descripition = $_POST['Descripition'];
    $Price = $_POST['Price'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $weight = $_POST['weight'];
    $is_available = $_POST['is_available'];

    // Construct the SQL query
    $sql = "UPDATE `laundaryproducts` SET `Title`='$Title', `Descripition`='$Descripition', `Price`='$Price', `brand`='$brand', `category`='$category', `weight`='$weight', `is_available`='$is_available'";

    // Check if new images are selected
    if (!empty($_FILES["img"]["name"])) {
        $img = $_FILES["img"]["name"];
        $target_file = "Users/" . $img;
        move_uploaded_file($_FILES["img"]["tmp_name"], $target_file);
        $sql .= ", `img`='$img'";
    }
    if (!empty($_FILES["img2"]["name"])) {
        $img2 = $_FILES["img2"]["name"];
        $target_file2 = "Users/" . $img2;
        move_uploaded_file($_FILES["img2"]["tmp_name"], $target_file2);
        $sql .= ", `img2`='$img2'";
    }
    if (!empty($_FILES["img3"]["name"])) {
        $img3 = $_FILES["img3"]["name"];
        $target_file3 = "Users/" . $img3;
        move_uploaded_file($_FILES["img3"]["tmp_name"], $target_file3);
        $sql .= ", `img3`='$img3'";
    }

    $sql .= " WHERE `id` = $id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['status'] = "UPDATED SUCCESSFULLY";
        $_SESSION['status_code'] = "success";
        $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/productsshow.php";
        echo "<script>window.location.href = '$redirectUrl';</script>";
        exit;
    } else {
        $_SESSION['status'] = "Data not updated";
        $_SESSION['status_code'] = "error";
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<br><br><br><br><br><br><br><br>

<div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-6 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5> Update Product</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">Title</label>
                <input type="name" class="form-control" placeholder="Enter serviceTitle " name="Title"required value =<?php echo $Title;?>>
              </div>
                <div class="mb-3">
                <label class="text-primary">Description</label>
                <!-- <input type="name" class="form-control" placeholder="Enter Description " name="Descripition" required value="<?php echo $Descripition;?>">   -->
                
                <textarea cols="30" class="form-control" rows="10" name="Descripition" required><?php echo $Descripition;?></textarea>
              </div>
                <div class="mb-3">
                <label class="text-primary">servicePrice</label>
                <input type="name" class="form-control" placeholder="Enter Price" name="Price" required value =<?php echo $Price?>>               
              </div>   

              <div class="mb-3">
                <label class="text-primary">Brand</label>
                <input type="name" class="form-control" placeholder="Enter Brand" name="brand" required value =<?php echo $brand?>>               
              </div> 
              
              <div class="mb-3">
                <label class="text-primary">Category</label>
                <input type="name" class="form-control" placeholder="Enter Brand" name="category" required value =<?php echo $category?>>               
              </div> 

              <div class="mb-3">
                <label class="text-primary">Weight</label>
                <input type="name" class="form-control" placeholder="Enter Weight" name="weight" required value =<?php echo $weight?>>               
              </div>   

              <div class="mb-3">
                <label class="text-primary">is_available</label>
                <input type="name" class="form-control" placeholder="is_available" name="is_available" required value =<?php echo $is_available?>>               
              </div>   

              <div class="mb-3">
                <label class="text-primary">image 1</label>
                <input class="form-control" type="file" name="img" >              
              </div>
              <div class="mb-3">
                <label class="text-primary">image 2</label>
                <input class="form-control" type="file" name="img2" >              
              </div>
              <div class="mb-3">
                <label class="text-primary">image 3</label>
                <input class="form-control" type="file" name="img3" >              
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


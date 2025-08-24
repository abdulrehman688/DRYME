<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';
if (isset($_POST['submit'])) {
  $First_Name = $_POST['First_Name'];
  $Last_Name = $_POST['Last_Name'];
  $User_Name = $_POST['User_Name'];
  $Phone_Number = $_POST['Phone_Number'];
  $Email = $_POST['Email'];
  $password = $_POST['password'];
  $City = $_POST['City'];
  $State = $_POST['State'];
  $Address = $_POST['Address'];
  $Postal_Code = $_POST['Postal_Code'];
  $registration_date = $_POST['registration_date'];
  $role = $_POST['role'];
  $status = $_POST['status'];
  $date = $_POST['date'];
  $gender = $_POST['gender'];
  $img = $_FILES["image"]["name"];
  $tempname = $_FILES["image"]["tmp_name"];
  $folder = "../../laundry-service-website-template/img/" . $img;
  $sql = "INSERT INTO `users`(`First_Name`, `Last_Name`, `User_Name`, `Phone`, `Email`, `Password`, `City`, `State`, `Address`, `Postal_Code`, `registration_date`, `Role`, `Status`, `date_of_birth`, `Gender`, `Profile_Picture`) VALUES ('$First_Name','$Last_Name','$User_Name','$Phone_Number','$Email','$password','$City','$State','$Address','$Postal_Code','$registration_date','$role','$status','$date','$gender','$img')";

  $result = mysqli_query($conn, $sql);

  ?>

  
<div style="display: none;">

<?php

$target_dir = "../../laundry-service-website-template/img/";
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
    $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/showUser.php";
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
              <h5>Add User</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">First Name <small>(Alphabets only)</small></label>
                <input type="name" class="form-control" placeholder="Enter  First Name" name="First_Name"  required pattern="[A-Za-z]+">
              </div>
                <div class="mb-3">
                <label class="text-primary">Last Name <small>(Alphabets only)</small></label>
                <input type="name" class="form-control" placeholder="Enter  Last Name" name="Last_Name" required pattern="[A-Za-z]+">                
              </div>
                <div class="mb-3">
                <label class="text-primary">User Name <small>(3-20 characters)</small></label>
                <input type="name" class="form-control" placeholder="Enter  User Name" name="User_Name" required pattern=".{3,20}">                
              </div>
                <div class="mb-3">
                <label class="text-primary">Phone Number <small>(10-11 numbers)</small></label>
                <input type="number" class="form-control" placeholder="Enter Your Phone number" name="Phone_Number"required pattern=".[0-9].{8}">                
              </div>
                <div class="mb-3">
                <label class="text-primary">Email</label>
                <input type="email" class="form-control" placeholder="Enter Your Email" name="Email"required>                
              </div>
              <div class="mb-3">
                <label class="text-primary">Password <small>(1 uppercase, 1 digit, 8+ characters)</small></label>
                <input type="password" class="form-control" placeholder="Enter password" name="password" required pattern="^(?=.*[A-Z])(?=.*\d).{8,}$">
              </div>
                <div class="mb-3">
                <label class="text-primary">City</label>
                <input type="text" class="form-control" placeholder="Enter city" name="City"required pattern="[A-Za-z]+">                
              </div>
                <div class="mb-3">
                <label class="text-primary">State</label>
                <input type="text" class="form-control" placeholder="Enter  State" name="State"required pattern="[A-Za-z]+">                
              </div>
                <div class="mb-3">
                <label class="text-primary">Address</label>
                <input type="text" class="form-control" placeholder="Enter  Address" name="Address"required>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Postal Code</label>
                <input type="text" class="form-control" placeholder="Enter  postal code" name="Postal_Code" required>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Registration Date</label>
                <input type="datetime-local" class="form-control" placeholder="Enter  registration date" name="registration_date" required>                 
              </div>
                <div class="mb-3">
                <p class="text-primary">Role</p>
                <select class="form-control" placeholder="Enter Your gender" required name="role" id="role"required>
                <option hidden>Choose</option>
                <option value="admin">Admin</option>
                <option value="user">user</option>
                <option >Manager</option>

              </select>
                </div>
                <div class="mb-3">
                <label class="text-primary">Status</label>
                <input type="text" class="form-control" placeholder="Enter  status" name="status"required>                
              </div>
                <div class="mb-3">
                <p class="text-primary">BirthDay</p>
                <input class="form-control input-daterange-datepicker" type="text" placeholder="Birthday" name="date" id="date"required>                
              </div>
                <div class="mb-3">
                <p class="text-primary">Gender</p>
                <select class="form-control" placeholder="Enter Your gender" required name="gender" id="gender"required>
                <option hidden >Choose</option>
                <option value="male">male</option>
                <option value="female">female</option>
                <option value="other">other</option>

              </select>
                </div>
                <div class="mb-3">
                <label class="text-primary">Profile image</label>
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


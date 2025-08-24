<?php
include "config.php";


if (isset($_POST['submit'])){
  $First_name     = $conn->real_escape_string($_POST['First_name']);
  $Last_Name     = $conn->real_escape_string($_POST['Last_Name']);
  $User_Name     = $conn->real_escape_string($_POST['User_Name']);
  $Phone     = $conn->real_escape_string($_POST['Phone']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = $conn->real_escape_string(md5($_POST['password']));
  $City     = $conn->real_escape_string($_POST['City']);
  $State     = $conn->real_escape_string($_POST['State']);
  $Address     = $conn->real_escape_string($_POST['Address']);
  $Postal_Code     = $conn->real_escape_string($_POST['Postal_Code']);
  $Role     = $conn->real_escape_string($_POST['Role']);
  $date_of_birth     = $conn->real_escape_string($_POST['date_of_birth']);
  $Gender     = $conn->real_escape_string($_POST['Gender']);
  $Profile_Picture = $_FILES["Profile_Picture"]["name"];
  $tempname = $_FILES["Profile_Picture"]["tmp_name"];
  $folder = "img/" . $Profile_Picture;

   // $exists=false;

   // Check whether this username exists
   $existSql = "SELECT * FROM `users` WHERE `email` = '$email'";
   $result = mysqli_query($conn, $existSql);
   $numExistRows = mysqli_num_rows($result);
   if($numExistRows > 0){
      //  $exists = true;
       $showError = "User Already Exists";
   }
   else{
       // $exists = false; 
       $query  = "INSERT INTO `users`(`First_name`, `Last_Name`, `User_Name`, `Phone`, `Email`, `Password`, `City`, `State`, `Address`, `Postal_Code`, `Role`, `date_of_birth`, `Gender`, `Profile_Picture`) VALUES ('$First_name','$Last_Name','$User_Name','$Phone','$email','$password','$City','$State','$Address','$Postal_Code', '$Role','$date_of_birth','$Gender','$Profile_Picture')";

       


$target_dir = "img/";
$target_files = $target_dir . basename($_FILES["Profile_Picture"]["name"]);
$uploadOk = 1;
$imageFiletype = strtolower(pathinfo($target_files,PATHINFO_EXTENSION));

// Check if image file is a actual image file or not

if(isset($_POST["submit"])){
$check = getimagesize($_FILES["Profile_Picture"]["tmp_name"]);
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
if(move_uploaded_file($_FILES["Profile_Picture"]["tmp_name"],$target_files))
{
    echo "The file" . htmlspecialchars( basename($_FILES["Profile_Picture"]["name"])). "has been uploaded";
}
else{
    echo "Sorry, your file was not uploaded";
}
}



       $result = $conn->query($query);
       if ($result==true) {
         header("Location:login.php");
         die();
       }else{
         $errorMsg  = "You are not Registred..Please Try again";
       }  
   }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="img/Laundry_Icon.png" rel="icon">

    <link rel="stylesheet" href="css/css/typography.css"> 
   <!-- Style CSS -->
   <link rel="stylesheet" href="css/css/style3.css">
   <link rel="stylesheet" href="css/css/bootstrap.min.css">
</head>
<body>
    <section class="sign-in-page" style="background-image: url(laundry-image.jpg); height: 960px; width: 100%;">
        <br><br>
        <br><br>
             <div class="container">
                <div class="row justify-content-center align-items-center height-self-center">
                   <div class="col-md-12 col-sm-12 col-12 align-self-center">
                      <div class="sign-user_card ">
                         <div class="d-flex justify-content-center">
                            <div class="sign-user_logo">
                               <img src="demouser.jpg" class=" img-fluid" alt="Logo">
                            </div>
                         </div>
                         <div class="sign-in-page-data">
                            <div class="sign-in-from w-100 m-auto pt-5">
                               <h1 class="mb-3 text-center text-light">Sign Up</h1>
                               <form class="mt-4 row" method="POST" enctype="multipart/form-data">
                                 
                                 <div class="form-group" hidden>
                                      <label for="exampleInputEmail2" class="text-dark">User Role</label>
                                     <input type="hidden" class="form-control mb-0 text-light" value="user" name="Role">
                                  </div>

                                  <div class="form-group col-6">
                                    <label for="exampleInputEmail2" class="text-dark">Your First Name <small>(Alphabets only)</small></label>
                                    <input type="text" class="form-control mb-0 text-light" placeholder="Your First Name" name="First_name" required pattern="[A-Za-z]+">
                                    <span id="firstNameError" class="text-danger"></span>
                                 </div>
                                 <div class="form-group col-6">
                                    <label for="exampleInputEmail2" class="text-dark">Your Last Name <small>(Alphabets only)</small></label>
                                    <input type="text" class="form-control mb-0 text-light" placeholder="Your Last Name" name="Last_Name" required pattern="[A-Za-z]+">
                                    <span id="lastNameError" class="text-danger"></span>
                                 </div>
                                 <div class="form-group col-6">
                                    <label for="exampleInputEmail2" class="text-dark">UserName <small>(3-20 characters)</small></label>
                                    <input type="text" class="form-control mb-0 text-light" placeholder="UserName" name="User_Name" required pattern=".{3,20}">
                                    <span id="userNameError" class="text-danger"></span>
                                 </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputEmail3" class="text-dark">Phone Number <small>(10-11 numbers)</small></label>
                                     <input type="text" class="form-control mb-0 text-light" id="exampleInputEmail3" placeholder="Enter Phone Number" name="Phone" required pattern=".[0-9].{8}">
                                  </div>
                                  <div class="form-group col-6">
                                     <label for="exampleInputEmail3" class="text-dark">Email address</label> 
                                     <input type="email" class="form-control mb-0 text-light" id="exampleInputEmail3" placeholder="Enter email" name="email" required>
                                  </div>
                                  <div class="form-group col-6">
                                     <label for="exampleInputEmail3" class="text-dark">Password <small>(1 uppercase, 1 digit, 8+ characters)</small></label>
                                     <input type="password" class="form-control mb-0 text-light" id="exampleInputEmail3" placeholder="Enter password" name="password" required pattern="^(?=.*[A-Z])(?=.*\d).{8,}$">
                                  </div>
                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">Address</label>
                                     <input type="text" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="Address" name="Address" required>
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">City</label>
                                     <input type="text" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="City" name="City" required pattern="[A-Za-z]+">
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">State</label>
                                     <input type="text" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="State" name="State" required pattern="[A-Za-z]+"> 
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">Postal_Code</label>
                                     <input type="text" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="Postal_Code" name="Postal_Code" required>
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">date_of_birth</label>
                                     <input type="text" class="form-control mb-0 text-dark" id="exampleInputPassword2" value="10/01/2004" name="date_of_birth" required>
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">Gender</label>
                                     <!-- <input type="text" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="Gender" name="Gender" required> -->

                                     <select name="Gender" id="" class="form-control mb-0 text-dark" required>
                                       <option value="Male">Male</option>
                                       <option value="Female">Female</option>
                                       <option value="other">other</option>

                                     </select>
                                  </div>

                                  <div class="form-group col-6">
                                     <label for="exampleInputPassword2" class="text-dark">Profile_Picture</label>
                                     <input type="file" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="Profile_Picture" name="Profile_Picture" required>
                                  </div>
                               
                                  <div class="sign-info col-12">
                                     <button type="submit" name="submit" class="btn btn-danger mb-2">Sign Up</button>
                                     <?php
                                       if(isset($showError)){
                                       echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                          <strong>Error!</strong> '. $showError.'
                                          
                                       </div> ';
                                       }
                                    ?>
                                     <span class="d-block line-height-2 text-dark" style="text-align: center;"><br> Already Have Account ? <a class="text-danger" href="login.php">Log In</a></span>
                                  </div>
                               </form>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
             </div>
             <br><br>
        <br><br>
        <br><br>
          </section>
    
</body>
</html>


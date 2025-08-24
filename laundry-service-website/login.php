<?php
session_start();
include "config.php";

//Getting Input value
if(isset($_POST['login'])){
   $email = $conn->real_escape_string($_POST['email']);
   $password = $conn->real_escape_string(md5($_POST['password']));




  if(empty($email) && empty($password)){
  $error= 'Fileds are Mandatory <br>';
  }else{

 //Checking Login Detail

 $result=mysqli_query($conn, "SELECT * FROM `users` WHERE `Email`='$email' AND `Password`='$password'");

 $row=mysqli_fetch_assoc($result);

 $count=mysqli_num_rows($result);

 if($count==1){
       $_SESSION['user']=array(
   'id'=>$row['id'],
   'First_name'=>$row['First_name'],
   'Last_Name'=>$row['Last_Name'],
   'User_Name'=>$row['User_Name'],
   'Email'=>$row['Email'],
   'Role'=>$row['Role'],
   'Password'=>$row['Password'],
   'date_of_birth'=>$row['date_of_birth'],
   'Phone'=>$row['Phone'],
   'Profile_Picture'=>$row['Profile_Picture'],
   'Gender'=>$row['Gender'],
   'State'=>$row['State'],
   'Address'=>$row['Address'],
   'Postal_Code'=>$row['Postal_Code'],
   'City'=>$row['City'],
   'Status'=>$row['Status'],
   'registration_date'=>$row['registration_date'],


   );
   $rolee=$_SESSION['user']['Role'];
   //Redirecting User Based on Role
    switch($rolee){
  case "user":
  header('location:index.php');
  break;
 }
   //Redirecting User Based on Role
 
 }else{
 $errorMSG='<p class="mt-4 text-sm text-center text-danger">Your PassWord or Name is not Found<br></p>';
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
    
<section class="sign-in-page" style="background-image: url(laundry-image.jpg); position: sticky;">
         <div class="container">
            <div class="row justify-content-center align-items-center height-self-center">
               <div class="col-md-6 col-sm-12 col-12 align-self-center">
                  <div class="sign-user_card ">
                     <div class="d-flex justify-content-center">
                        <div class="sign-user_logo">
                           <img src="demouser.jpg" class=" img-fluid" alt="Logo">
                        </div>
                     </div>
                     <div class="sign-in-page-data">
                        <div class="sign-in-from w-100 pt-5 m-auto">
                           <h1 class="mb-3 text-center text-light">Sign in</h1>
                           <form class="mt-4" method="POST">
                              <div class="form-group">
                                 <label for="exampleInputEmail2" class="text-light">Email</label>
                                 <input type="text" class="form-control mb-0 text-light" id="exampleInputEmail2" placeholder="Enter Email" name="email">
                              </div>
                              <div class="form-group">
                                 <label for="exampleInputPassword2" class="text-light">Password</label>
                                 <input type="password" class="form-control mb-0 text-light" id="exampleInputPassword2" placeholder="Password" name="password">
                              </div>
                              <div class="sign-info">
                                 <button type="submit" name="login" class="btn btn-danger mb-2">Sign in</button>
                                 <div class="d-flex justify-content-center links">
                                 </div><br>
                                 <?php if (isset($error)) { ?>
                                 <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <?php echo $error; ?>
                                 </div>
                                 <?php } ?>

                                 <?php if(isset($errorMSG)){ echo $errorMSG; }?>

                                 <span class="dark-color d-block line-height- text-dark">Don't have an account? <a class="text-danger" href="register.php">Sign up</a></span>
                              </div>
                           
                           </form>
                        </div>
                     </div>
                     <div class="mt-2">
                        <div class="d-flex justify-content-center links">
                           <!-- Don't have an account? <a href="sign-up.html" class="ml-2">Sign Up</a> -->
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Sign in END -->
            <!-- color-customizer -->
         </div>
      </section>
    
</body>
</html>


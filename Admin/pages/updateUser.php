<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';

$id=$_GET['updateid'];
$sql="Select * from `users` where id=$id";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

$id = $row["id"];
        $First_Name=$row['First_name'];
        $Last_Name=$row['Last_Name'];
        $User_Name=$row['User_Name'];
        $Phone_Number=$row['Phone'];
        $Email=$row['Email'];
        $City=$row['City'];
        $State=$row['State'];
        $Address=$row['Address'];
        $Postal_Code=$row['Postal_Code'];
        $registration_date=$row['registration_date'];
        $role=$row['Role'];
        $status=$row['Status'];
        $date=$row['date_of_birth'];
        $gender=$row['Gender'];
if(isset($_POST['update'])){
    $First_Name=$_POST['First_name'];
    $Last_Name=$_POST['Last_Name'];
    $User_Name=$_POST['User_Name'];
      $Phone_Number=$_POST['Phone'];
      $Email=$_POST['Email'];
      $City=$_POST['City'];
      $State=$_POST['State'];
      $Address=$_POST['Address'];
      $Postal_Code=$_POST['Postal_Code'];
      // $registration_date=$_POST['registration_date'];
      $role=$_POST['Role'];
      $status=$_POST['Status'];
      $date=$_POST['date_of_birth'];
      $gender=$_POST['Gender'];
      $sql= "UPDATE `users` SET `First_name`='$First_Name',`Last_Name`='$Last_Name',`User_Name`='$User_Name',`Phone`='$Phone_Number',`Email`='$Email',`City`='$City',`State`='$State',`Address`='$Address',`Postal_Code`='$Postal_Code',`Role`='$role',`Status`='$status',`date_of_birth`='$date',`Gender`='$gender' WHERE `id`=$id";

    $result=mysqli_query($conn,$sql);
    if ($result) {
      $_SESSION['status'] = "UPDATED SUCCESSFULLY";
      $_SESSION['status_code'] = "success";
      $redirectUrl = "http://localhost/LaundryManagement/Admin/pages/showUser.php";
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
              <h5>Update User</h5>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label class="text-primary">First Name</label>
                <input type="name" class="form-control" placeholder="Enter  First Name" name="First_name"  required value=<?php echo $First_Name;?>>
              </div>
                <div class="mb-3">
                <label class="text-primary">Last Name</label>
                <input type="name" class="form-control" placeholder="Enter  Last Name" name="Last_Name" required value =<?php echo $Last_Name;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">User Name</label>
                <input type="name" class="form-control" placeholder="Enter  User Name" name="User_Name" required value =<?php echo $User_Name;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Phone Number</label>
                <input type="number" class="form-control" placeholder="Enter Your Phone number" name="Phone"required value =<?php echo $Phone_Number;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Email</label>
                <input type="email" class="form-control" placeholder="Enter Your Email" name="Email"required value =<?php echo $Email;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">City</label>
                <input type="text" class="form-control" placeholder="Enter city" name="City"required value =<?php echo $City;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">State</label>
                <input type="text" class="form-control" placeholder="Enter  State" name="State"required value =<?php echo $State;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Address</label>
                <input type="text" class="form-control" placeholder="Enter  Address" name="Address"required value =<?php echo $Address;?>>                
              </div>
                <div class="mb-3">
                <label class="text-primary">Postal Code</label>
                <input type="text" class="form-control" placeholder="Enter  postal code" name="Postal_Code" required value =<?php echo $Postal_Code;?>>                
              </div>
                <!-- <div class="mb-3">
                <label class="text-primary">Registration Date</label>
                <input type="datetime-local" class="form-control" placeholder="Enter  registration date" name="registration_date"required value =<?php echo $registration_date;?>>                
              </div> -->
                <div class="mb-3">
                <p class="text-primary">Role</p>
                <select class="form-control" placeholder="Enter Your gender" required name="Role" id="role"required value =<?php echo $role;?>>
                <option hidden value="<?php echo $role;?>"><?php echo $role;?></option>
                <option value="admin">Admin</option>
                <option value="user">user</option>
                <option >rehman acha project  chaheyh mujy</option>

              </select>
                </div>
                <div class="mb-3">
                <label class="text-primary">Status</label>
                <input type="text" class="form-control" placeholder="Enter  status" name="Status"required value =<?php echo $status;?>>                
              </div>
                <div class="mb-3">
                <p class="text-primary">BirthDay</p>
                <input class="form-control input-daterange-datepicker" type="text" name="date_of_birth" id="date"required value =<?php echo $date;?>>                
              </div>
                <div class="mb-3">
                <p class="text-primary">Gender</p>
                <select class="form-control" placeholder="Enter Your gender" required name="Gender" id="gender"required value =<?php echo $gender;?>>
                <option hidden value="<?php echo $gender;?>"><?php echo $gender;?></option>
                <option value="male">male</option>
                <option value="female">female</option>
                <option value="other">other</option>

              </select>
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
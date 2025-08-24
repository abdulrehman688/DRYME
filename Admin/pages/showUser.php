<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";
include 'header.php';

?>
<!-- <h1 class="text-center">show data</h1>
<div class="container">
        <table class="table table-light">
  <thead>
    <tr>
      <th>SNO</th>
      <th >Firstname</th>
      <th >Middlename</th>
      <th >username</th>
      <th >Phone_Number</th>
      <th >Email</th>
      <th >City</th>
      <th >State</th>
      <th >Address</th>
      <th>Postal_Code</th>
      <th >registration_date</th>
      <th >role</th>
      <th >status</th>
      <th >date_of_birth</th>
      <th >gender</th>
      <th >profile_picture</th>
      <th >Action</th>
    </tr>
  </thead>  
  <tbody>
<?php
$sql="SELECT * FROM `users`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $user_id=$row['id'];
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
      $State=$row['State'];
      $date=$row['date_of_birth'];
      $gender=$row['Gender'];
      $img=$row['Profile_Picture'];
        echo ' <tr>
        <th scope="row">'.$user_id.'</th>
        <td>'.$First_Name.'</td>
        <td>'.$Last_Name.'</td>
        <td>'.$User_Name.'</td>
        <td>'.$Phone_Number.'</td>
        <td>'.$Email.'</td>
        <td>'.$City.'</td>
       <td>'.$State.'</td>
        <td>'.$Address.'</td>
        <td>'.$Postal_Code.'</td>
        <td>'.$registration_date.'</td>
        <td>'.$role.'</td>
        <td>'.$State.'</td>
        <td>'.$date.'</td>
        <td>'.$gender.'</td>
        <td>'.$img.'</td>
      
        <td>
       <button class="btn btn-success"><a href="updateUser.php?updateid='.$user_id.'" class="text-light">Update</a></button>
       <button class="btn btn-danger"><a href="deleteUser.php?deleteid='.$user_id.'" class="text-light">Delete</a></button>
       </td>
      </tr>';
    } } ?>
</tbody>
</table>
    </div> -->

    <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0" style="display: flex; justify-content: space-between;">
              <h6>USERS</h6>
              <a href="Addusers.php" class="btn btn-primary">Add User</a>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Phone Number</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">City</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">State</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Address</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Postal Code</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Resistration Date</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date of Birth</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Gender</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>


                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
$sql="SELECT * FROM `users`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $user_id=$row['id'];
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
      $img=$row['Profile_Picture'];
        echo ' 
                    <tr>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div>
                            <img src="../../laundry-service-website-template/img/'.$img.'" class="avatar avatar-sm me-3" alt="user1">
                          </div>
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 text-sm">'.$First_Name.' '.$Last_Name.'</h6>
                            <p class="text-xs text-secondary mb-0">'.$User_Name.'</p>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">'.$Phone_Number.'</p>
                      </td>
                      <td>
                      <p class="text-xs font-weight-bold mb-0">'.$Email.'</p>
                    </td>
                    <td>
                    <p class="text-xs font-weight-bold mb-0">'.$City.'</p>
                  </td>
                  <td>
                  <p class="text-xs font-weight-bold mb-0">'.$State.'</p>
                </td>
                <td>
                <p class="text-xs font-weight-bold mb-0">'.$Address.'</p>
              </td>
              <td>
              <p class="text-xs font-weight-bold mb-0">'.$Postal_Code.'</p>
            </td>
            <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">'.$registration_date.'</span>
                      </td>
                      <td class="align-middle text-center">
                      <span class="text-secondary text-xs font-weight-bold">'.$role.'</span>
                    </td>';

              
                    if ($status === "active") {
                      echo "
                      <td class='align-middle text-center text-sm'>
                        <span class='badge badge-sm bg-gradient-success'>$status</span>
                      </td>
                      ";
                    } else if ($status === "ban") {
                      echo "
                      <td class='align-middle text-center text-sm'>
                        <span class='badge badge-sm bg-gradient-secondary'>$status</span>
                      </td>
                      ";
                    } else {
                      echo "
                      <td class='align-middle text-center text-sm'>
                        <span class='badge badge-sm bg-gradient-secondary'>'.$status.'</span>
                      </td>
                      ";
                    }
echo '

                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">'.$date.'</span>
                      </td>
                      <td class="align-middle text-center">
                        <span class="text-secondary text-xs font-weight-bold">'.$gender.'</span>
                      </td>
                      <td class="align-middle">
                        <a href="updateUser.php?updateid='.$user_id.'" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                          Edit
                        </a>
                        ||
                        <a href="deleteUser.php?deleteid='.$user_id.'" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                          Delete
                        </a>
                      </td>
                    </tr>

                   
                    ';
    } } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    <?php
include 'footer.php';
?>




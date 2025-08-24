<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";
include 'header.php';

?>
    <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0" style="display: flex; justify-content: space-between;">
              <h6>Contact Us Details</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Subject</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Message</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
$sql="SELECT * FROM `contactus` ORDER BY id DESC";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $user_id=$row['id'];
      $name=$row['name'];
      $email=$row['email'];
      $subject=$row['subject'];
      $message=$row['message'];
        echo ' 
                    <tr>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">'.$name.'</p>
                      </td>
                      <td>
                      <p class="text-xs font-weight-bold mb-0 text-center">'.$email.'</p>
                    </td>
                    <td>
                    <p class="text-xs font-weight-bold mb-0 text-center">'.$subject.'</p>
                  </td>
                <td>
                <p class="text-xs font-weight-bold mb-0 text-center">'.$message.'</p>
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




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
            <div class="card-header pb-0" style="display: flex; justify-content: center;">
              <h6>News Letter Details</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                        <th></th>
                        <th></th>
                      <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Name</th>
                      <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Email</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
$sql="SELECT * FROM `newsletter` ORDER BY id DESC";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $user_id=$row['id'];
      $name=$row['name'];
      $email=$row['email'];
        echo ' 
                    <tr>
                    <td>
                    </td>
                    <td>
                    </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">'.$name.'</p>
                      </td>
                      <td>
                      <p class="text-sm font-weight-bold mb-0 text-center">'.$email.'</p>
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




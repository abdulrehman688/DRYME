<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include 'config.php';
include 'header.php';


$select_service_order = "SELECT * FROM `service_order`";

$select_run_service_order = mysqli_query($conn, $select_service_order);
?>



 

<div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>New Orders</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Service</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User ID</th>

                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Price</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Items</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Pick Up Location</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Drop Off Location</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                    </tr>
                  </thead>
                  <tbody>


                <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($select_run_service_order)) { 
                    
                    ?>

                    <tr>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 text-sm"><?php echo $row["title"] ?></h6>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0"><?php echo $row["user_id"] ?></p>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0"><?php echo $row["price"] ?></p>
                      </td>
                      <td class="align-middle text-center text-sm">
                        <!-- <span class="badge badge-sm bg-gradient-success"><?php echo $row["status"] ?></span> -->

                        <?php 

                        if ($row["status"] === "inprocess") {

                      echo "<span class='badge badge-sm bg-gradient-warning'>";
                      echo "$row[status]";
                      echo " </span> ";

                    } else if ($row["status"] === "pending") {
                      echo "<span class='badge badge-sm bg-gradient-secondary'>";
                      echo "$row[status]";
                      echo " </span> ";
                    }  else if ($row["status"] === "completed") {
                      echo "<span class='badge badge-sm bg-gradient-success'>";
                      echo "$row[status]";
                      echo " </span> ";
                    }

                    ?>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0"><?php echo $row["Total_Items"] ?></p>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0"><?php echo $row["pick_up_location"] ?></p>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0"><?php echo $row["drop_off_location"] ?></p>
                      </td>
                      <td class="align-middle text-center">
                        <a href="service_status.php?id=<?php echo $row['id']; ?>" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                          Update Status
                        </a>
                      </td>
                    </tr>

                    <?php $i++;
                     }
                     
                     ?>


                
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>






<?php
include 'footer.php';
?>
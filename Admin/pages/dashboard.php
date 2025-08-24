<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";


$select_1 = "SELECT * FROM users ORDER BY id DESC LIMIT 4";

$select_run_1 = mysqli_query($conn, $select_1);



$select_2 = "SELECT * FROM laundaryproducts ORDER BY id DESC LIMIT 6";

$select_run_2 = mysqli_query($conn, $select_2);


include "header.php";
?>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Orders</p>
                    <h5 class="font-weight-bolder">
                      <?php
                              $query = "SELECT id FROM ordered_products ORDER BY id";  
                              $query_run = mysqli_query($conn, $query);
                              $row = mysqli_num_rows($query_run);
                              echo $row;
                          ?>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                  <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Booked Services</p>
                    <h5 class="font-weight-bolder">
                    <?php
                              $query = "SELECT id FROM service_order ORDER BY id";  
                              $query_run = mysqli_query($conn, $query);
                              $row = mysqli_num_rows($query_run);
                              echo $row;
                    ?>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                  <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Products</p>
                    <h5 class="font-weight-bolder">
                    <?php
                              $query = "SELECT id FROM laundaryproducts ORDER BY id";  
                              $query_run = mysqli_query($conn, $query);
                              $row = mysqli_num_rows($query_run);
                              echo $row;
                    ?>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                  <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Services</p>
                    <h5 class="font-weight-bolder">
                    <?php
                              $query = "SELECT id FROM `laundary services` ORDER BY id";  
                              $query_run = mysqli_query($conn, $query);
                              $row = mysqli_num_rows($query_run);
                              echo $row;
                    ?>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                  <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div><br>
      <div class="row mt-4">
        <div class="col-lg-7 mb-lg-0 mb-4">
          <div class="card ">
            <div class="card-header pb-0 p-3">
              <div class="d-flex justify-content-between">
                <h6 class="mb-2">New Users</h6>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table align-items-center ">
                <tbody>
                <?php $i = 1;
                        while ($row = mysqli_fetch_assoc($select_run_1)) { ?>
                  <tr>
                    <td class="w-30">
                      <div class="d-flex px-2 py-1 align-items-center">
                        <div>
                          <img style="width: 40px; height: 40px; border-radius: 25px;" src="../../laundry-service-website-template/img/<?php echo $row['Profile_Picture']; ?>" alt="User profile Photo">
                        </div>
                        <div class="ms-4">
                          <p class="text-xs font-weight-bold mb-0">Name:</p>
                          <h6 class="text-sm mb-0"><?php echo $row["User_Name"] ?></h6>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div class="text-center">
                        <p class="text-xs font-weight-bold mb-0">Phone:</p>
                        <h6 class="text-sm mb-0"><?php echo $row["Phone"] ?></h6>
                      </div>
                    </td>
                    <td>
                      <div class="text-center">
                        <p class="text-xs font-weight-bold mb-0">Email:</p>
                        <h6 class="text-sm mb-0"><?php echo $row["Email"] ?></h6>
                      </div>
                    </td>
                    <td class="align-middle text-sm">
                      <div class="col text-center">
                        <p class="text-xs font-weight-bold mb-0">Gender:</p>
                        <h6 class="text-sm mb-0"><?php echo $row["Gender"] ?></h6>
                      </div>
                    </td>
                  </tr>
                  <?php $i++;
                        } ?> 
                  
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card card-carousel overflow-hidden h-100 p-0">
            <div id="carouselExampleCaptions" class="carousel slide h-100" data-bs-ride="carousel">
              <div class="carousel-inner border-radius-lg h-100">

              <?php $i = 1;
                        while ($row = mysqli_fetch_assoc($select_run_2)) { ?>
              
              <div class="carousel-item h-100 active" style="background-image: url('Users/<?php echo $row['img']; ?>');
              background-size: cover; background-position: center; position: relative;">
              <!-- The black filter -->
              <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div>

              
              <div class="carousel-caption d-none d-md-block bottom-0 text-start start-0 ms-5">
                    <h3 style="color: white;">New Products</h3>
                    <h5 class="text-white mb-1">Title: <?php echo $row['Title']; ?></h5>
                    <p class="mb-1">Price: <?php echo $row['Price']; ?></p>
                    <p>Quantity: <?php echo $row['Quantity']; ?></p>
                  </div>
                </div>
             
                <?php $i++;
                        } ?> 

              </div>
              <button class="carousel-control-prev w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
        </div>
      </div>
  
<?php include "footer.php"; ?>
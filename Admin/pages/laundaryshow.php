<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";
include 'header.php';

?>
<h2 class="text-center text-light"><strong>Laundry Services</strong></h2><br>
<div style="display: flex; justify-content: center;">
    <a href="laundaryservices.php" class="btn btn-danger">Add Service</a>
</div>
<div class="row" style="display: flex; justify-content: center;">
<?php
$sql="SELECT * FROM `laundary services`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){?>
     <div class="card col-lg-3 col-md-4 m-4">
            <div class="card-body">
                
            <img src="Users/<?php echo $row['serviceImageURL']; ?>" style="height: 150px;" alt="Image Description" class="card-img-top">
            <br>   <br>
            <h5 class="card-title" style="text-align: center;"><?php echo $row['serviceTitle']; ?></h5>
            <p class="card-text">Decscription: <?php echo $row['serviceDescription']; ?></p>
            <p class="card-text">Price: <?php echo $row['servicePrice']; ?></p>
            <p class="card-text">Duration: <?php echo $row['duration']; ?></p>
            <p class="card-text">is_active: <?php echo $row['is_active']; ?></p>
            <td>
            <a class="btn btn-danger" href="updateservices.php?updateid=<?php echo $row['id']; ?>"class="text-light">update</a>
            <a class="btn btn-danger" href="deleteservices.php?deleteid=<?php echo $row['id']; ?>"class="text-light">Delete</a>
       </td>
            </div>
         
            
        </div> 
  
   <?php } } ?>

    </div>

    <?php
include 'footer.php';
?>




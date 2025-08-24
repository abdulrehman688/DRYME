<?php
session_start();
//Checking User Logged or Not
if(empty($_SESSION['user'])){
 header('location:login.php');
}

include "config.php";
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="DELETE FROM `laundary services` WHERE id=$id";
    $result=mysqli_query($conn,$sql);
 
    if($result){
        
        header('location: laundaryshow.php');
        $_SESSION['status'] = " DELETED SUCCESSFULLY";
        $_SESSION['status_code'] = "success";

    } else{
        $_SESSION['status'] = " ERROR SUCCESSFULLY";
        $_SESSION['status_code'] = "error";
       
      
    }
}

?>



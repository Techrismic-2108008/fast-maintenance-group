<?php 
define('TITLE', 'Change Password');
define('PAGE', 'RequesterChangePass');
include('includes/header.php');
include('../dbConnection.php');
session_start();
   if(isset($_SESSION['is_login']) && $_SESSION['is_login']){
      $rEmail = $_SESSION['rEmail'];
   } else {
      echo "<script> location.href='RequesterLogin.php'</script>";
      exit;
}
      $rEmail = $_SESSION['rEmail'];
      if(isset($_REQUEST['updatepass'])){
         if($_REQUEST['rPassword'] == ""){
            $passmsg = '<div class="alert alert-warning col-sm-6 mt-2">Fill All The Fields..</div>';
         } else{
      $rPass = $_REQUEST['rPassword'];
      $sql = "UPDATE requesterlogin_tb SET r_password = '$rPass' WHERE r_email = '$rEmail'";
      
      if($conn->query($sql) == TRUE){
         $passmsg = '<div class="alert alert-success col-sm-6 mt-2">Updated Successfully..</div>';
      } else{
         $passmsg = '<div class="alert alert-danger col-sm-6 mt-2">Unable to Update: ' . $conn->error . '</div>';
    }
  }
}
?>

   <div class="col-sm-9 col-md-6">         <!-- start user change password form(2nd col)  -->
            <form action="" method="POST" class="mx-5 mt-5 font-weight-bold">
                <div class="form-group">
                    <label for="inputEmail"><i class="fa-solid fa-envelope "></i> Email</label>
                    <input type="email" class="form-control" id="inputEmail" value="<?php echo $rEmail; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="inputnewpassword"><i class="fa-solid fa-key"></i> New Password</label>
                    <input type="password" class="form-control" id="inputnewpassword" placeholder="New Password" name="rPassword">
                </div>
                <button type="submit" class="btn btn-danger mr-4 mt-2" name="updatepass">Update</button>
                <button type="reset" class="btn btn-secondary mt-2">Reset</button>
               
                <?php if(isset($passmsg)) {echo $passmsg;} ?>
           
               </form>
   </div>                      <!-- end user change password form(2nd col)  -->




<?php 
   include('includes/footer.php');
?>
<?php
define('TITLE', 'Change Password'); 
define('PAGE', 'changepass');
include('../dbConnection.php');
include('includes/header.php');
session_start();
    if(isset($_SESSION['is_adminlogin'])){
        $aEmail = $_SESSION['aEmail'];
    } else{
        echo "<script> location.href='login.php'; </script>";
    }
        $aEmail = $_SESSION['aEmail'];
        if(isset($_REQUEST['updatepass'])){
        if($_REQUEST['aPassword'] == ""){
            $passmsg = '<div class="alert alert-warning col-sm-6 mt-2">Fill All The Fields..</div>';
        } else{
        $aPass = $_REQUEST['aPassword'];
        $sql = "UPDATE adminlogin_tb SET a_password = '$aPass' WHERE a_email = '$aEmail'";

        if($conn->query($sql) == TRUE){
        $passmsg = '<div class="alert alert-success col-sm-6 mt-2">Updated Successfully..</div>';
        } else{
        $passmsg = '<div class="alert alert-danger col-sm-6 mt-2">Unable to Update: ' . $conn->error . '</div>';
    }
  }
 }
?>

<div class="col-sm-9 col-md-6">         <!-- start admin change password form(2nd col)  -->
      <form action="" method="POST" class="mx-5 mt-5">
          <div class="form-group">
              <label for="inputEmail"><i class="fa-solid fa-envelope font-weight-bold "></i> Email</label>
              <input type="email" class="form-control" id="inputEmail" value="<?php echo $aEmail; ?>" readonly>
          </div>
          <div class="form-group">
              <label for="inputnewpassword"><i class="fa-solid fa-key font-weight-bold"></i> New Password</label>
              <input type="password" class="form-control" id="inputnewpassword" placeholder="New Password" name="aPassword">
          </div>
          <button type="submit" class="btn btn-danger mr-4 mt-2" name="updatepass">Update</button>
          <button type="reset" class="btn btn-secondary mt-2">Reset</button>
         
          <?php if(isset($passmsg)) {echo $passmsg;} ?>
     
         </form>
</div>                      <!-- end admin change password form(2nd col)  -->



<?php 
include('includes/footer.php');
?>
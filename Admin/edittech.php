<?php 
define('TITLE', ' Update Technician');
define('PAGE', 'technician');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
 } else {
       echo  "<script> location.href='login.php'; </script>";
 }
       if(isset($_REQUEST['techupdate'])){
        if(($_REQUEST['tech_name'] == "") || ($_REQUEST['tech_city'] == "") || ($_REQUEST['tech_mobile'] == "") || ($_REQUEST['tech_email'] == "")){
          $msg = '<div class="alert alert-warning col-sm-6 mt-2" role="alert">Fill All The Fields..</div>';
        } else{
            $tid = $_REQUEST['tech_id'];
            $tname = $_REQUEST['tech_name'];
            $tcity = $_REQUEST['tech_city'];
            $tmobile = $_REQUEST['tech_mobile'];
            $temail = $_REQUEST['tech_email'];
            $sql = "UPDATE technician_tb SET tech_name='$tname', tech_city='$tcity', tech_mobile='$tmobile', tech_email='$temail' WHERE tech_id = '$tid'";
            if($conn->query($sql) == TRUE){
                $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Updated Successfully..</div>'; 
            } else{
                $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Unable to Update..</div>';
            }
        }
    }
?>
<div class="col-sm-6 mx-3 mt-5 jumbotron">        <!-- start 2nd col -->
    <h3 class="text-center">Update Technician Details</h3>  
    <?php 
       if(isset($_REQUEST['edit'])){
        $sql = "SELECT * FROM technician_tb WHERE tech_id = {$_REQUEST['id']}";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
      }
    ?>
<form action="" method="POST" class="font-weight-bold">
    <div class="form-group">
       <label for="tech_id" class="ml-2"><i class="fa-solid fa-id-card"></i> Tech ID</label>
       <input type="text" class="form-control" name="tech_id" id="tech_id" value="<?php if(isset($row['tech_id'])) {echo $row['tech_id'];}  ?>" readonly>
    </div>

    <div class="form-group">
       <label for="tech_name" class="ml-2"><i class="fa-solid fa-circle-user"></i> Name</label>
       <input type="text" class="form-control" name="tech_name" id="tech_name" value="<?php if(isset($row['tech_name'])) {echo $row['tech_name'];}  ?>">
    </div>

    <div class="form-group">
       <label for="tech_city" class="ml-2"><i class="fa-solid fa-location-dot"></i> City</label>
       <input type="text" class="form-control" name="tech_city" id="tech_city" value="<?php if(isset($row['tech_city'])) {echo $row['tech_city'];}  ?>">
    </div>

    <div class="form-group">
       <label for="tech_mobile" class="ml-2"><i class="fa-solid fa-mobile-retro"></i> Mobile</label>
       <input type="text" class="form-control" name="tech_mobile" id="tech_mobile" value="<?php if(isset($row['tech_mobile'])) {echo $row['tech_mobile'];}  ?>" onkeypress="isInputNumber(event)">
    </div>

    <div class="form-group">
       <label for="tech_email" class="ml-2"><i class="fa-solid fa-envelope"></i> Email</label>
       <input type="email" class="form-control" name="tech_email" id="tech_email" value="<?php if(isset($row['tech_email'])) {echo $row['tech_email'];}  ?>">
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-danger mr-2" id="techupdate" name="techupdate">Update</button>
        <a href="technician.php" class="btn btn-success">Close</a>
    </div>
    <?php if(isset($msg)) {echo $msg;} ?>
</form>
</div>          <!-- end 2nd col -->

<script>
   function isInputNumber(evt){
    var ch = String.fromCharCode(evt.which);
    if(!(/[0-9]/.test(ch))){
        evt.preventDefault();
    }
   }
</script>


<?php 
include('includes/footer.php');
?>
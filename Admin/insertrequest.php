<?php 
define('TITLE', 'Requester');
define('PAGE', 'requester');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
 } else {
       echo  "<script> location.href='login.php'</script>";
 }
if(isset($_REQUEST['reqsubmit'])){
    if(($_REQUEST['r_name'] == "") || ($_REQUEST['r_email'] == "") || ($_REQUEST['r_password'] == "")){
        $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Fill All The Fields..</div>';
    } else{
        $rname = $_REQUEST['r_name'];
        $remail = $_REQUEST['r_email'];
        $rpassword = $_REQUEST['r_password'];
        $sql = "INSERT INTO requesterlogin_tb (r_name, r_email, r_password) VALUES ('$rname', '$remail', '$rpassword')";
        if($conn->query($sql) == TRUE){
            $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Added Successfully..</div>'; 
        } else{
            $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Unable to Add..</div>';
        }   
    }
}

?>
             
<div class="col-sm-6 mt-5 mx-3 jumbotron font-weight-bold">       <!-- start 2nd col -->
    <h3 class="text-center">Insert New Work Order Request</h3>
    <form action="" method="POST">
            <div class="form-group">
                <label for="r_name"><i class="fa-solid fa-circle-user"></i> Name</label>
                <input type="text" class="form-control" id="r_name" name="r_name">
            </div>

            <div class="form-group">
                    <label for="r_email"><i class="fa-solid fa-envelope"></i> Email</label>
                    <input type="text" class="form-control" id="r_email" name="r_email">
            </div>

            <div class="form-group">
                    <label for="r_password"><i class="fa-solid fa-lock"></i> Password</label>
                    <input type="text" class="form-control" id="r_password" name="r_password">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-danger" id="reqsubmit" name="reqsubmit">Submit</button>
                <a href="requester.php" class="btn btn-secondary">Close</a>
            </div>
            <?php if(isset($msg)) {echo $msg;} ?>
    </form>
</div>        <!-- end 2nd col -->
         

<?php 
include('includes/footer.php');
?>
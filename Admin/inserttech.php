<?php 
define('TITLE', 'Update Technician');
define('PAGE', 'technician');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
 } else {
       echo  "<script> location.href='login.php'</script>";
 }
if(isset($_REQUEST['techsubmit'])){
    if(($_REQUEST['tech_name'] == "") || ($_REQUEST['tech_city'] == "") || ($_REQUEST['tech_mobile'] == "") || ($_REQUEST['tech_email'] == "")){
        $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Fill All The Fields..</div>';
    } else{
        $tname = $_REQUEST['tech_name'];
        $tcity = $_REQUEST['tech_city'];
        $tmobile = $_REQUEST['tech_mobile'];
        $temail = $_REQUEST['tech_email'];
        $sql = "INSERT INTO technician_tb (tech_name, tech_city, tech_mobile, tech_email) VALUES ('$tname', '$tcity', '$tmobile', '$temail')";
        if($conn->query($sql) == TRUE){
            $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Added Successfully..</div>'; 
        } else{
            $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Unable to Add..</div>';
        }   
    }
}

?>
             
<div class="col-sm-6 mt-5 mx-3 jumbotron">       <!-- start 2nd col -->
    <h3 class="text-center">Add New Technician</h3>
    <form action="" method="POST" class="font-weight-bold">
            <div class="form-group">
                <label for="tech_name"><i class="fa-solid fa-circle-user"></i> Name</label>
                <input type="text" class="form-control" id="tech_name" name="tech_name">
            </div>

            <div class="form-group">
                    <label for="tech_city"><i class="fa-solid fa-location-dot"></i> City</label>
                    <input type="text" class="form-control" id="tech_city" name="tech_city">
            </div>

            <div class="form-group">
                    <label for="tech_mobile"><i class="fa-solid fa-mobile-retro"></i> Mobile</label>
                    <input type="text" class="form-control" id="tech_mobile" name="tech_mobile" onkeypress="isInputNumber(event)">
            </div>

            <div class="form-group">
                    <label for="tech_email"><i class="fa-solid fa-envelope"></i> Email</label>
                    <input type="email" class="form-control" id="tech_email" name="tech_email">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-danger" id="techsubmit" name="techsubmit">Submit</button>
                <a href="technician.php" class="btn btn-secondary">Close</a>
            </div>
            <?php if(isset($msg)) {echo $msg;} ?>
    </form>
</div>        <!-- end 2nd col -->

<!-- only number for input fields -->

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
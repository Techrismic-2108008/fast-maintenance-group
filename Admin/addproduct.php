<?php 
define('TITLE', 'Add New Product');
define('PAGE', 'assets');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
} else{
    echo "<script> location.href='login.php'; </script>";
}
if(isset($_REQUEST['psubmit'])){
   if(($_REQUEST['p_name'] == "") || ($_REQUEST['p_dop'] == "") || ($_REQUEST['p_available'] == "") || ($_REQUEST['p_total'] == "") ||
     ($_REQUEST['p_originalcost'] == "") || ($_REQUEST['p_sellingcost'] == "")){
     $msg = '<div class="alert alert-warning col-sm-6 mt-2" role="alert">Fill All The Fields..</div>';
   }else{
    $p_name = $_REQUEST['p_name'];
    $p_dop = $_REQUEST['p_dop'];
    $p_available = $_REQUEST['p_available'];
    $p_total = $_REQUEST['p_total'];
    $p_originalcost = $_REQUEST['p_originalcost'];
    $p_sellingcost = $_REQUEST['p_sellingcost'];
    $sql = "INSERT INTO assets_tb(p_name, p_dop, p_available, p_total, p_originalcost, p_sellingcost) 
    VALUES ('$p_name', '$p_dop', '$p_available', '$p_total', '$p_originalcost', '$p_sellingcost')";
    if($conn->query($sql) == TRUE){
        $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Added Successfully..</div>';
    } else{
        $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Unable to Add..</div>';
   }
 }
}
?>
<!-- start 2nd col  -->
<div class="col-sm-6 mt-5 mx-3 jumbotron">
<h3 class="text-center">Add New Product</h3>
<form action="" method="POST">
       <div class="form-group">
          <labeL for="p_name">Product Name</labeL>
          <input type="text" class="form-control" name="p_name" id="p_name">
       </div>

       <div class="form-group">
          <labeL for="p_dop">Date of Purchase</labeL>
          <input type="date" class="form-control" name="p_dop" id="p_dop">
       </div>

       <div class="form-group">
          <labeL for="p_available">Available</labeL>
          <input type="text" class="form-control" name="p_available" id="p_available" onkeypress="isInputNumber(event)">
       </div>

       <div class="form-group">
          <labeL for="p_total">Total</labeL>
          <input type="text" class="form-control" name="p_total" id="p_total" onkeypress="isInputNumber(event)">
       </div>

       <div class="form-group">
          <labeL for="p_originalcost">Original Price Each</labeL>
          <input type="text" class="form-control" name="p_originalcost" id="p_originalcost" onkeypress="isInputNumber(event)">
       </div>

       <div class="form-group">
          <labeL for="p_sellingcost">Selling Price Each</labeL>
          <input type="text" class="form-control" name="p_sellingcost" id="p_sellingcost" onkeypress="isInputNumber(event)">
       </div>
   
       <div class="text-center">
        <button type="submit" class="btn btn-danger mt-3" id="psubmit" name="psubmit">Submit</button>
        <a href="assets.php" class="btn btn-secondary mt-3">Close</a>
       </div>
       <?php if(isset($msg))  {echo $msg;} ?>
    </form>
</div>        <!--  end 2nd col -->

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

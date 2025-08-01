<?php 
define('TITLE', 'Update Product');
define('PAGE', 'assets');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
} else{
    echo "<script> location.href='login.php'; </script>";
}
if(isset($_REQUEST['p_update'])){
    if(($_REQUEST['p_name'] == "") || ($_REQUEST['p_dop'] == "") || ($_REQUEST['p_available'] == "") ||
    ($_REQUEST['p_total'] == "") || ($_REQUEST['p_originalcost'] == "") || ($_REQUEST['p_sellingcost'] == "")){
        $msg = '<div class="alert alert-warning col-sm-6 mt-2" role="alert">Fill All The Fields..</div>';
   }else{
    $p_id = $_REQUEST['p_id'];
    $p_name = $_REQUEST['p_name'];
    $p_dop = $_REQUEST['p_dop'];
    $p_available = $_REQUEST['p_available'];
    $p_total = $_REQUEST['p_total'];
    $p_originalcost = $_REQUEST['p_originalcost'];
    $p_sellingcost = $_REQUEST['p_sellingcost'];

    $sql = "UPDATE assets_tb SET p_name ='$p_name' , p_dop='$p_dop', p_available='$p_available', p_total='$p_total', p_originalcost='$p_originalcost', p_sellingcost='$p_sellingcost' WHERE P_id= '$p_id'";
    if($conn->query($sql) == TRUE){
        $msg = '<div class="alert alert-success col-sm-6 mt-2" role="alert">Updated Successfully..</div>';
    } else{
        $msg = '<div class="alert alert-danger col-sm-6 mt-2" role="alert">Unable to Update..</div>';
   }
 }
}
?>

<!-- start 2nd col  -->
<div class="col-sm-6 mt-5 mx-3 jumbotron">
  <h3 class="text-center">Update Product Details</h3>
<?php 
   if(isset($_REQUEST['edit'])){
    $sql = "SELECT * FROM assets_tb WHERE p_id = {$_REQUEST['id']}";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
 }
?>
<form action="" method="POST">     
       <div class="form-group">
          <labeL for="p_id">Product ID</labeL>
          <input type="text" class="form-control" name="p_id" id="p_id" value="<?php if(isset($row['p_id'])){
            echo $row['p_id'];}  ?>"  readonly>
       </div>

       <div class="form-group">
          <labeL for="p_name">Product Name</labeL>
          <input type="text" class="form-control" name="p_name" id="p_name" value="<?php if(isset($row['p_name'])){
            echo $row['p_name'];}  ?>">
       </div>

       <div class="form-group">
          <labeL for="p_dop">Date of Purchase</labeL>
          <input type="date" class="form-control" name="p_dop" id="p_dop" value="<?php if(isset($row['p_dop'])){
            echo $row['p_dop'];}  ?>">
       </div>

       <div class="form-group">
          <labeL for="p_available">Available</labeL>
          <input type="text" class="form-control" name="p_available" id="p_available" onkeypress="isInputNumber(event)" value="<?php if(isset($row['p_available'])){
            echo $row['p_available'];}  ?>">
       </div>

       <div class="form-group">
          <labeL for="p_total">Total</labeL>
          <input type="text" class="form-control" name="p_total" id="p_total" onkeypress="isInputNumber(event)" value="<?php if(isset($row['p_total'])){
            echo $row['p_total'];}  ?>">
       </div>

       <div class="form-group">
          <labeL for="p_originalcost">Original Price Each</labeL>
          <input type="text" class="form-control" name="p_originalcost" id="p_originalcost" onkeypress="isInputNumber(event)" value="<?php if(isset($row['p_originalcost'])){
            echo $row['p_originalcost'];}  ?>">
       </div>

       <div class="form-group">
          <labeL for="p_sellingcost">Selling Price Each</labeL>
          <input type="text" class="form-control" name="p_sellingcost" id="p_sellingcost" onkeypress="isInputNumber(event)" value="<?php if(isset($row['p_sellingcost'])){
            echo $row['p_sellingcost'];}  ?>">
       </div>
   
       <div class="text-center">
        <button type="submit" class="btn btn-danger" id="p_update" name="p_update">Update</button>
        <a href="assets.php" class="btn btn-secondary">Close</a>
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

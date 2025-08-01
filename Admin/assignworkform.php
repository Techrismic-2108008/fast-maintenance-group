<?php 
if(session_id() == ''){
    session_start();
}
if(isset($_SESSION['is_adminlogin'])){
   $aEmail = $_SESSION['aEmail'];
} else {
      echo  "<script> location.href='login.php'</script>";
}

if(isset($_REQUEST['view'])){
  $sql = "SELECT * FROM submitrequest_tb WHERE request_id = {$_REQUEST['id']} ";
  $result = $conn->query($sql);
  $row = $result->fetch_assoc();
 }
 if(isset($_REQUEST['close'])){
    $sql = "DELETE FROM submitrequest_tb WHERE request_id = {$_REQUEST['id']} ";
    if($conn->query($sql) == TRUE){
        echo '<meta http-equiv="refresh" content= "0; URL=?closed" />';
    } else{
        echo "Unable to Delete";
    }
 }
if(isset($_REQUEST['assign'])){
    if(($_REQUEST['request_id'] == "") || ($_REQUEST['request_info'] == "") || ($_REQUEST['requestdesc'] == "") || ($_REQUEST['requestername'] == "") ||
    ($_REQUEST['requesteradd1'] == "") || ($_REQUEST['requesteradd2'] == "") || ($_REQUEST['requestercity'] == "") || ($_REQUEST['requesterstate'] == "") || 
    ($_REQUEST['requesterzip'] == "") || ($_REQUEST['requesteremail'] == "") || ($_REQUEST['requestermobile'] == "") || ($_REQUEST['assigntech'] == "") || 
    ($_REQUEST['inputdate'] == "") || ($_REQUEST['techmobile'] == "") ){
        $msg = '<div class="alert alert-warning col-sm-6 mt-2">Please! Fill All The Fields...</div>';
    } else{
        $rid = $_REQUEST['request_id'];
        $rinfo = $_REQUEST['request_info'];
        $rdesc = $_REQUEST['requestdesc'];
        $rname = $_REQUEST['requestername'];
        $radd1 = $_REQUEST['requesteradd1'];
        $radd2 = $_REQUEST['requesteradd2'];
        $rcity = $_REQUEST['requestercity'];
        $rstate = $_REQUEST['requesterstate'];
        $rzip = $_REQUEST['requesterzip'];
        $remail =$_REQUEST['requesteremail'];
        $rmobile = $_REQUEST['requestermobile'];
        $rassigntech = $_REQUEST['assigntech'];
        $rdate = $_REQUEST['inputdate'];
        $rtechmobile = $_REQUEST['techmobile'];

        $sql = "INSERT INTO assignwork_tb (request_id, request_info, request_desc, requester_name, requester_add1, requester_add2, requester_city, 
           requester_state, requester_zip, requester_email, requester_mobile, assign_tech, assign_date, assign_mobile) VALUES ('$rid', '$rinfo', '$rdesc',
           '$rname', '$radd1', '$radd2', '$rcity', '$rstate', '$rzip', '$remail', '$rmobile', '$rassigntech', '$rdate', '$rtechmobile')";
           if($conn->query($sql) == TRUE){
              $msg = '<div class="alert alert-success col-sm-6 mt-2">Assigned Successfully..</div>';
           } else{
            $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2">Unable to Assign work..</div>';
           }
    }
}

?>

<div class="col-sm-5 mt-5 jumbotron">     <!-- start Assigned work 3rd col -->
 <form action="" method="POST">
    <h5 class="text-center">Assigned Work Order Request</h5>
    <div class="form-group font-weight-bold">
        <label for="request_id">Request ID</label>
        <input type="text" class="form-control" id="request_id" name="request_id" value="<?php if(isset($row['request_id'])) { echo $row['request_id']; } ?>" readonly>
    </div>

    <div class="form-group font-weight-bold">     
        <label for="request_info">Request Info</label>
        <input type="text" class="form-control" id="request_info" name="request_info" value="<?php if(isset($row['request_info'])) { echo $row['request_info']; } ?>">
    </div>

    <div class="form-group font-weight-bold">     
        <label for="requestdesc">Description</label>
        <input type="text" class="form-control" id="requestdesc" name="requestdesc" value="<?php if(isset($row['request_desc'])) { echo $row['request_desc']; } ?>">
    </div>

    <div class="form-group font-weight-bold">     
        <label for="requestername">Name</label>
        <input type="text" class="form-control" id="requestername" name="requestername" value="<?php if(isset($row['requester_name'])) { echo $row['requester_name']; } ?>">
    </div>
    
    <div class="form-row font-weight-bold">
      <div class="form-group col-md-6">    
        <label for="address1">Address line 1</label>
        <input type="text" class="form-control" id="requesteradd1" name="requesteradd1" value="<?php if(isset($row['requester_add1'])) { echo $row['requester_add1']; } ?>">
    </div>

    <div class="form-group col-md-6 font-weight-bold">     
        <label for="address2">Address line 2</label>
        <input type="text" class="form-control" id="requesteradd2" name="requesteradd2" value="<?php if(isset($row['requester_add2'])){ echo $row['requester_add2']; } ?>">
    </div>
    </div>

    <div class="form-row font-weight-bold">
      <div class="form-group col-md-4">   
        <label for="requestercity">City</label>
        <input type="text" class="form-control" id="requestercity" name="requestercity" value="<?php if(isset($row['requester_city'])) { echo $row['requester_city']; } ?>">
    </div>

    <div class="form-group col-md-4 font-weight-bold">   
        <label for="requesterstate">State</label>
        <input type="text" class="form-control" id="requesterstate" name="requesterstate" value="<?php if(isset($row['requester_state'])) { echo $row['requester_state']; } ?>">
    </div>

    <div class="form-group col-md-4 font-weight-bold">   
        <label for="requesterzip">Zip</label>
        <input type="text" class="form-control" id="requesterzip" name="requesterzip" value="<?php if(isset($row['requester_zip'])) { echo $row['requester_zip']; } ?>" onkeypress="isInputNumber(event)" >
    </div>
    </div>
      
    <div class="form-row font-weight-bold">
    <div class="form-group col-md-8">   
        <label for="requesteremail">Email</label>
        <input type="text" class="form-control" id="requesteremail" name="requesteremail" value="<?php if(isset($row['requester_email'])) { echo $row['requester_email']; } ?>">
    </div>

    <div class="form-group col-md-4 font-weight-bold">   
        <label for="requestermobile">Mobile</label>
        <input type="text" class="form-control" id="requestermobile" name="requestermobile" value="<?php if(isset($row['requester_mobile'])) { echo $row['requester_mobile']; } ?>" onkeypress="isInputNumber(event)">
    </div> 
    </div> 
    
    <div class="form-row font-weight-bold">
        <div class="form-group col-md-5">
            <label for="assigntech">Assign to Technician</label>
            <input type="text" class="form-control" id="assigntech" name="assigntech">
        </div>
        <div class="form-group col-md-3 font-weight-bold">
            <label for="inputDate">Date</label>
            <input type="date" class="form-control" id="inputdate" name="inputdate">
        </div>
        <div class="form-group col-md-4 font-weight-bold">
            <label for="techmobile">Tech Mobile</label>
            <input type="text" class="form-control" id="techmobile" name="techmobile" onkeypress="isInputNumber(event)">
        </div>
    </div>

    <div class="float-right font-weight-bold">
        <button type="submit" class="btn btn-success" name="assign">Assign</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
 </form>
 <?php if(isset($msg)) {echo $msg;} ?>
</div>       <!-- end Assigned work 3rd col -->

<script>
 function isInputNumber(evt){
    var ch = String.fromCharCode(evt.which);
     if (!(/[0-9]/.test(ch))){
        evt.preventDefault();
     }
 }
</script>
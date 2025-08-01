<?php
define('TITLE', 'Submit Request');
define('PAGE', 'SubmitRequest');
include('includes/header.php');
include('../dbConnection.php');
session_start();

// Redirect if not logged in
if ($_SESSION['is_login']) {
    $rEmail = $_SESSION['rEmail'];
} else {
    echo "<script> location.href='RequesterLogin.php'</script>";
    exit;
}


if(isset($_REQUEST['submitrequest'])) {          //checking for empty fields
    if(($_REQUEST['requestinfo'] == "") || ($_REQUEST['requestdesc'] == "") || ($_REQUEST['requestername'] == "") || ($_REQUEST['requesteradd1'] == "") || 
    ($_REQUEST['requesteradd2'] == "") || ($_REQUEST['requestercity'] == "") || ($_REQUEST['requesterstate'] == "") || ($_REQUEST['requesterZip'] == "") || 
    ($_REQUEST['requesteremail'] == "") || ($_REQUEST['requestermobile'] == "") || ($_REQUEST['requestdate'] == "")){
        $msg = "<div class='alert alert-warning col-sm-6 ml-5 mt-2'>Fill All The Fields</div>";
    } else {
           
        $rinfo = $_REQUEST['requestinfo'];
        $rdesc = $_REQUEST['requestdesc'];
        $rname = $_REQUEST['requestername'];
        $radd1 = $_REQUEST['requesteradd1'];
        $radd2 = $_REQUEST['requesteradd2'];
        $rcity = $_REQUEST['requestercity'];
        $rstate = $_REQUEST['requesterstate'];
        $rzip = $_REQUEST['requesterZip'];
        $remail = $_REQUEST['requesteremail'];      // Ensure this matches the name attribute in the form
        $rmobile = $_REQUEST['requestermobile'];
        $rdate = $_REQUEST['requestdate'];

    // Insert data into database
    $sql = "INSERT INTO submitrequest_tb(request_info, request_desc, requester_name, requester_add1,
            requester_city, requester_state, requester_zip, requester_email, requester_mobile, request_date) 
            VALUES('$rinfo', '$rdesc', '$rname', '$radd1', '$rcity', '$rstate', '$rzip', '$remail', '$rmobile', '$rdate')";

    if($conn->query($sql) == TRUE) {
        $genid = mysqli_insert_id($conn);
        $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2">Request Submitted Successfully..</div>';
        // Redirect to the receipt page
        $_SESSION['myid'] = $genid;
        echo "<script> location.href='requestsuccess.php'</script>";
        exit;
    } else {
        // Error handling: Print MySQL error
        $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2">Unable to Submit Your Request: ' . $conn->error . '</div>';
    }
 }
}
?>

<!-- HTML Form -->
<div class="col-sm-9 col-md-10 mt-5">      <!-- start submit request form 2nd col -->
    <form class="mx-5 font-weight-bold" action="" method="POST">
        <div class="form-group">
            <label for="inputRequestInfo">Request Info<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="inputRequestInfo" placeholder="Request Info" name="requestinfo">
        </div>
        <div class="form-group">
            <label for="inputRequestDescription">Problem Description<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="inputRequestDescription" placeholder="Write Description" name="requestdesc">
        </div>
        <div class="form-group">
            <label for="inputName">Name<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="inputName" placeholder="Name" name="requestername">
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputAddress">Address Line 1<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="inputAddress" placeholder="House No, Road.." name="requesteradd1">
            </div>
            <div class="form-group col-md-6">
                <label for="inputAddress2">Address Line 2<span class="text-danger">*</label>
                <input type="text" class="form-control" id="inputAddress2" placeholder="Landmark, colony.." name="requesteradd2">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputCity">City<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="inputCity" name="requestercity">
            </div>
            <div class="form-group col-md-4">
                <label for="inputState">State<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="inputState" name="requesterstate">
            </div>
            <div class="form-group col-md-2">
                <label for="inputZip">Zip<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="inputZip" placeholder="pincode" name="requesterZip" onkeypress="isInputNumber(event)">
            </div>
        </div>

        <div class="form-row">  
            <div class="form-group col-md-6">
                <label for="inputEmail">Email<span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="inputEmail" name="requesteremail">
            </div>
            <div class="form-group col-md-2">
                <label for="inputMobile">Mobile<span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="inputMobile" placeholder="Enter your mobile number" name="requestermobile" onkeypress="isInputNumber(event)">
            </div>
            <div class="form-group col-md-2">
                <label for="inputDate">Date<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="inputDate" name="requestdate">
            </div>
        </div>

        <button type="submit" class="btn btn-danger" name="submitrequest">Submit</button>
        <button type="reset" class="btn btn-secondary ml-2">Reset</button>
    </form>
    <?php if(isset($msg)) {echo $msg;} ?>
</div>     <!-- end submit request form 2nd col -->

<!-- JavaScript function for allowing only numbers in certain fields -->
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
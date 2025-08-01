<?php
define('TITLE', 'Success');
define('PAGE', 'requestsuccess.php');                                                        
include('../dbConnection.php');

session_start();

if ($_SESSION['is_login']) {
    $rEmail = $_SESSION['rEmail'];
} else {
    echo "<script> location.href='RequesterLogin.php'</script>"; 
    exit;
}

$sql = "SELECT * FROM submitrequest_tb WHERE request_id = {$_SESSION['myid']}";
$result = $conn->query($sql);

// Check if request details are found
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $request_id = $row['request_id'];
    $requester_name = $row['requester_name'];
    $requester_email = $row['requester_email'];
    $request_info = $row['request_info'];
    $request_desc = $row['request_desc'];
    $request_date = $row['request_date'];
    
    $to = $requester_email; // recipient email
    $subject = "Your Request Details";
    $message = "
    <html>
    <head>
        <title>Request Details</title>
    </head>
    <body>
        <h3>Request Details</h3>
        <table>
            <tr>
                <th>Request ID</th>
                <td>{$request_id}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{$requester_name}</td>
            </tr>
            <tr>
                <th>Email ID</th>
                <td>{$requester_email}</td>
            </tr>
            <tr>
                <th>Request Info</th>
                <td>{$request_info}</td>
            </tr>
            <tr>
                <th>Request Description</th>
                <td>{$request_desc}</td>
            </tr>
            <tr>
                <th>Request Date</th>
                <td>{$request_date}</td>
            </tr>
        </table>
        <p>Thank you for your request!</p>
    </body>
    </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: groupfastmaintenance@gmail.com' . "\r\n"; 

    // Send email
    if (mail($to, $subject, $message, $headers)) {
        echo "please check the details in ur email..";   // You can handle successful email sending here if needed
    } else {
        echo "There is a problem";    // You can handle email sending failure here if needed
    }
} else {
    echo "Request details not found.";        // Handle case where no request details are found
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITLE ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/all.min.css">
    <link rel="stylesheet" href="../css/custom.css">
</head>
<body>
    <!-- Banner Section -->
    <nav class="navbar navbar-dark fixed-top bg-success flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="dashboard.php">Fast Maintenance</a>    <!-- top navbar -->

   <!--  <nav class="navbar navbar-expand-sm navbar-dark bg-success-light pl-2 fixed-top">
        <a href="index.php" class="navbar-brand">Fast Maintenance</a>
        <span class="navbar-text">Customer's Satisfaction is our Aim</span>  -->

        <!--<button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#myMenu">-->
        <!--    <span class="navbar-toggler-icon"></span>-->
        <!--</button>-->
    </nav>

    <!-- Main Content Section -->
    <div class="container-fluid" style="margin-top: 120px;"> <!-- Adjust margin-top to accommodate navbar -->
        <div class="ml-2 mt-5">
            <?php if ($result->num_rows == 1): ?>
                <!-- Success Message -->
                <div class="alert alert-success col-sm-2 d-print-none" role="alert">
                    Request submitted successfully!
                </div>

                <!-- Request Details -->
                <h3>Request Details</h3>
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Request ID</th>
                            <td><?php echo $request_id; ?></td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td><?php echo $requester_name; ?></td>
                        </tr>
                        <tr>
                            <th>Email ID</th>
                            <td><?php echo $requester_email; ?></td>
                        </tr>
                        <tr>
                            <th>Request Info</th>
                            <td><?php echo $request_info; ?></td>
                        </tr>
                        <tr>
                            <th>Request Description</th>
                            <td><?php echo $request_desc; ?></td>
                        </tr>
                        <tr>
                            <th>Request Date</th>
                            <td><?php echo $request_date; ?></td>
                        </tr>
                        
                    </tbody>
                </table>

               <div class="ml-3 mt-2 d-print-none">
                <input class="btn btn-danger" type="button" value="Print" onClick="window.print()">   <!-- for printing -->
                
                <a href="SubmitRequest.php" class="btn btn-secondary ml-2">Back</a>         <!-- Back Button to SubmitRequest.php -->
                <br> <br>
                <p4 class="text-danger">*N.B:- please print or note the <b>ID</b> for checking status of your request..*</p4>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>

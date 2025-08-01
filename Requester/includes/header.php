<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/all.min.css">
    <link rel="stylesheet" href="../css/custom.css">
    
    <title><?php echo TITLE ?></title>
    
</head>
<body>
    
<nav class="navbar navbar-dark fixed-top bg-success flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="RequesterProfile.php">Fast Maintenance</a>    <!-- top navbar -->
</nav>

 <div class="container-fluid" style="margin-top:40px;" >     <!-- start container -->
  <div class="row">   <!-- start row-->
    <nav class="col-sm-2 bg-light sidebar py-5 d-print-none">    <!-- start sidebar (1st col)-->
        <div class="sidebar-sticky">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'RequesterProfile') {echo 'active';} ?>" href="RequesterProfile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'SubmitRequest') {echo 'active';} ?>" href="SubmitRequest.php"><i class="fab fa-accessible-icon"></i> Submit Request</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'CheckStatus') {echo 'active';} ?>" href="CheckStatus.php"><i class="fas fa-align center"></i> Check status</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'RequesterChangePass') {echo 'active';} ?>" href="RequesterChangePass.php"><i class="fas fa-key"></i> Change Password</a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
            </ul>
        </div>

    </nav>     <!-- end sidebar (1st col)-->

 
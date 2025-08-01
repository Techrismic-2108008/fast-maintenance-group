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
    <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="dashboard.php">Fast Maintenance</a>    <!-- top navbar -->
</nav>

<div class="container-fluid" style="margin-top:40px;" >     <!-- start container -->
  <div class="row">    <!-- start row-->
    <nav class="col-sm-2 bg-light sidebar py-5">    <!-- start sidebar (1st col)-->
        <div class="sidebar-sticky d-print-none">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'dashboard') {echo 'active';} ?>" href="dashboard.php"><i class="fa-solid fa-indent"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'work') {echo 'active';} ?>" href="work.php"><i class="fa-solid fa-person-walking"></i> Work Order</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'request') {echo 'active';} ?>" href="request.php"><i class="fa-solid fa-hand"></i> Requests</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'assets') {echo 'active';} ?>" href="assets.php"><i class="fa-solid fa-database"></i> Assets</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'technician') {echo 'active';} ?>" href="technician.php"><i class="fa-solid fa-person"></i> Technician</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'requester') {echo 'active';} ?>" href="requester.php"><i class="fa-solid fa-people-group"></i> Requester</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'sellreport') {echo 'active';} ?>" href="soldproductreport.php"><i class="fa-solid fa-receipt"></i> Sells Report</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'workreport') {echo 'active';} ?>" href="workreport.php"><i class="fa-solid fa-table"></i> Work Report</a></li>
                <li class="nav-item"><a class="nav-link <?php if(PAGE == 'changepass') {echo 'active';} ?>" href="changepass.php"><i class="fas fa-key"></i> Change Password</a></li>
                <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
            </ul>
        </div>
    </nav>        <!-- end sidebar (1st col)-->
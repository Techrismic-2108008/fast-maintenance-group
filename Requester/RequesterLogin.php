<?php
 include('../dbConnection.php');
 session_start();
 if(!isset($_SESSION['is_login'])){
  if(isset($_REQUEST['rEmail'])){
    $rEmail = mysqli_real_escape_string($conn, trim($_REQUEST['rEmail']));
    $rPassword = mysqli_real_escape_string($conn, trim($_REQUEST['rPassword']));

    $sql = "SELECT r_email, r_password FROM requesterlogin_tb WHERE r_email = '".$rEmail."' AND r_password = '".$rPassword."' limit 1";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
      $_SESSION['is_login'] = true;
      $_SESSION['rEmail'] = $rEmail;
      echo "<script>location.href='RequesterProfile.php'</script>";
      exit;
    }
      else{
      $msg = '<div class="alert alert-warning mt-2">Enter Valid Email & Password</div>';
    }
  }
} else{
  echo "<script>location.href='RequesterProfile.php'</script>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

     <link rel="stylesheet" href="../css/bootstrap.min.css">

     <link rel="stylesheet" href="../css/all.min.css">

     <style>
      body {
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            height: 100vh;  /*Ensure body takes up the full viewport height */
            background-image: url('../Images/nature.jpg'); /* Replace with the path to your image */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
       }
    .custom-margin{
        margin-top: 10vh;
    }
        </style>

     <title>Login</title>

</head>
<body>
 <div class="text-center custom-margin" style="font-size: 25px;">
    <i class="fa-solid fa-lightbulb"></i>
    <i><span>Online Fast Maintenance</span></i>
 </div>
 <i><p class="text-center" style="font-size: 18px; color: #C0C0C0"><i class="fa-regular fa-face-smile"></i> Welcome to login page <i class="fa-regular fa-face-smile"></i></p></i>

  <div class="container-fluid">
    <div class="row justify-content-center mt-5">
        <div class="col-sm-6 col-md-4">
            <form action="" class="shadow-lg p-4 rounded" method="POST">
                <div class="form-group">
                <i class="fa-solid fa-envelope"></i> <label for="email" class="font-weight-bold pl-2">Email</label><input type="email" class="form-control" placeholder="Email" name="rEmail">
                <small class="form-text">we'll never share ur email to others..</small>                 
                </div>
                <div class="form-group">
                <i class="fa-solid fa-lock"></i> <label for="pass" class="font-weight-bold pl-2">Password</label><input type="password" class="form-control" placeholder="Password" name="rPassword">
                </div>

                 <div class="text-center">
                 <button type="submit" class="btn btn-outline-danger btn-block mt-2 font-weight-bold shadow-sm">Login</button>
                </div>
                <?php if(isset($msg))  {echo $msg;} ?>
            </form>

            <div class="text-center mt-3">
                <a href="../index.php" class="btn btn-success font-weight-bold shadow-sm">Go to Home</a>
            </div>
        </div>
    </div>
  </div>

<!-- js files -->
 <script src="../JS/jquery.min.js"></script>
 <script src="../JS/popper.min.js"></script>
 <script src="../JS/bootstrap.min.js"></script>
 <script src="../JS/all.min.js"></script>
</body>
</html>
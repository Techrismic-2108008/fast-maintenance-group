<?php  
include('dbConnection.php');
if(isset($_REQUEST['rSignUp'])){      //1st click sign up button then it will run

   //Checking for Empty fields
    if(($_REQUEST['rName'] == "") || ($_REQUEST['rEmail'] == "") || ($_REQUEST['rPassword'] == "")){
        $remsg = '<div class="alert alert-warning mt-2" role="alert">All fields are required..</div>';
    } 
    else{
      //check if Email id already registered 
     $sql = "SELECT r_email FROM requesterlogin_tb WHERE r_email = '".$_REQUEST['rEmail']."'";
     $result = $conn->query($sql);
     if($result->num_rows==1){
        $remsg = '<div class="alert alert-warning mt-2" role="alert">Email ID already Registered..</div>';
     }
      else{
        //Assigning user's values to variable
    $r_Name = $_REQUEST['rName'];
    $r_Email = $_REQUEST['rEmail'];
    $r_Password= $_REQUEST['rPassword'];
    $sql = "INSERT INTO requesterlogin_tb(r_name, r_email, r_password) VALUES('$r_Name', '$r_Email', '$r_Password')";       //insert data into tables
    if($conn->query($sql) == True){       // for execute
      $remsg = '<div class="alert alert-success mt-2" role="alert">Account Created Successfully</div>';
    } else{
      $remsg = '<div class="alert alert-danger mt-2" role="alert">Unable to Create Account</div>';
    }
   } 
  }
}
?>



<div class="container pt-4" id="Registration">
    <h2 class="text-center">Create your Account</h2>
    <div class="row mt-4 mb-4">
        <div class="col-md-6 offset-md-3">
            <form action="" class="bg-secondary shadow-lg p-4" method="POST">
                <div class="form-group">
                <i class="fas fa-user"></i> <label for="name" class="font-weight-bold ">Name</label><input type="text" class="form-control" placeholder="Name" name="rName">
                </div>

                <div class="form-group">
                <i class="fas fa-envelope"></i> <label for="email" class="font-weight-bold ">Email</label><input type="email" class="form-control" placeholder="Email" name="rEmail">
                <small class="form-text">we'll never share ur mail to others..</small>
                </div>

                <div class="form-group">
                <i class="fa-solid fa-lock"></i> <label for="password" class="font-weight-bold ">New Password</label><input type="password" class="form-control" placeholder="Password" name="rPassword">
                </div>
                  
                <div class="text-center">
                  <button type="submit" class="btn btn-danger mt-3 shadow-lg font-weight-bold" name="rSignUp">Sign Up</button>
                  <div style="margin-top: 10px;">
                  <em style="font-size: 15px;">N.B:- By clicking Sign Up, U agree to our terms & Policy..</em>
                </div>
                </div>
              
                <?php if(isset($remsg))   {echo $remsg;}  ?>           
                
               

            </form>

        </div>
    </div>
</div>
<?php 
define('TITLE', 'Requester');
define('PAGE', 'requester');
include('includes/header.php');
include('../dbConnection.php');
session_start();
if(isset($_SESSION['is_adminlogin'])){
    $aEmail = $_SESSION['aEmail'];
 } else {
       echo  "<script> location.href='login.php'</script>";
 }
?>

<div class="col-sm-9 col-md-10 mt-5 text-center">               <!-- start 2nd col  -->
   <p class="bg-dark text-white p-2">List of Requesters</p>
   <?php
     $sql = "SELECT * FROM requesterlogin_tb";
     $result = $conn->query($sql);
     if($result->num_rows > 0){
        echo '<table class="table">';
          echo '<thead>';
            echo '<tr>';
              echo '<th scope="col"> Requester ID</th>';
              echo '<th scope="col">Name</th>';
              echo '<th scope="col">Email</th>';
              echo '<th scope="col">Action</th>';           
            echo '</tr>';
          echo '</thead>';
           echo '<tbody>';
             while ($row = $result->fetch_assoc()){
                echo '<tr>';
                  echo '<td>'.$row['r_login_id'].'</td>';
                  echo '<td>'.$row['r_name'].'</td>';
                  echo '<td>'.$row['r_email'].'</td>';
                  echo '<td>';
                    echo '<form action="editrequest.php" class="d-inline" method="POST">';
                      echo '<input type="hidden" name="id" value='.$row["r_login_id"].'><button type="submit" class="btn btn-success mr-3 mr-3" name="edit" value="Edit"><i class="fa-solid fa-pen"></i></button>';
                    echo '</form>';

                    echo '<form action="" class="d-inline" method="POST">';
                      echo '<input type="hidden" name="id" value='.$row["r_login_id"].'><button type="submit" class="btn btn-secondary mr-3 mr-3" name="delete" value="Delete"><i class="far fa-trash-alt"></i></button>';
                    echo '</form>';
                  echo '</td>';
                echo '</tr>';
             }
           echo '</tbody>';
        echo '<table>';
     } else{
        echo '<div class="alert alert-warning text-center" role="alert" style="margin: auto; width: 50%;">0 Result</div>';
     }
   ?>
</div>          <!-- end 2nd col  -->

    <?php  
    if(isset($_REQUEST['delete'])){
        $sql = "DELETE FROM requesterlogin_tb WHERE r_login_id = {$_REQUEST['id']}";
        if($conn->query($sql) == TRUE ){
            echo '<meta http-equiv="refresh" content= "0;URL=?deleted" />';
        } else{
            echo 'Unable to Delete';
        }
    }
    ?>

 

</div>     <!-- end row-->
<div class="float-right mr-3 mt-3">
    <a href="insertrequest.php" class="btn btn-danger"><i class="fa-solid fa-plus fa-2x"></i></a>
</div>
</div>      <!-- End container -->
                                

 <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7dIh2V" crossorigin="anonymous"></script>
 <script src="../JS/jquery.min.js"></script>
 <script src="../JS/popper.min.js"></script>
 <script src="../JS/bootstrap.min.js"></script>
 <script src="../JS/all.min.js"></script>
</body>
</html>
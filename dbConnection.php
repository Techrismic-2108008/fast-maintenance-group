<?php 
$db_host= "localhost";
$db_user="u980822925_maintenance";
$db_password="Maintenance@2024#";
$db_name="u980822925_maintenance";

//create connection
$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if($conn->connect_error){
    die("Connection Failed");
}

//  else{
//     echo "Connection Successfully";
//  }


?>

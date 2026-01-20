<?php 

    $servername = "localhost";
    $username = "root"; 
    $password = "";
    $dbname = "tutorial";
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if(!$conn){

        die("Connection failed ". mysqli_connect_error());
    }
   // echo "Connected success"  https://youtu.be/3nDwFt_i4jQ?si=lxNhYiTaQxonmloG
?>
<?php
// echo "wwd";
// ini_set('display_errors',1);
// error_reporting(E_ALL);

$con = mysqli_connect("localhost","root","","umar");
$sql = "SELECT * FROM user";
$result = mysqli_query($con,$sql);
// print_r($result);
while($row=mysqli_fetch_array($result)){
 print_r($row);
    echo "<br>";
}

// if(!$con){
//     die("MySQL Connection Failed: " . mysqli_connect_error());
// }else{
// echo "Connection successful";
    
// }

// echo "Connection successful";

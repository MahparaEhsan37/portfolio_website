<?php
$DB=mysqli_connect("localhost","root","","portfolioweb");

if(mysqli_connect_error()){
    echo"cannot connect to database";
    exit();
}
// else{
//     echo"connected";
// }
?>
<?php 

$con=new mysqli('localhost', 'root', '', 'barangay');

if(!$con){
    die(mysqli_error($con));
}
?>
<?php
$conn = mysqli_connect("localhost","root","","foodorderdb");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>

<?php
$host="localhost";
$username="root";
$password="";
$database="lms_db";
$conn=mysqli_connect($host,$username,$password,$database);
if(!$conn){
    die("connection field: ".mysqli_connect_error());
}
?>
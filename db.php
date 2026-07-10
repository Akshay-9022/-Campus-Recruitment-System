<?php
$conn = new mysqli("localhost","root","","campus_db",3307);

if($conn->connect_error){
die("Connection Failed");
}
?>

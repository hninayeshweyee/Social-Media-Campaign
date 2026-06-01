<?php

include ("connection.php");
session_start();

$tID = $_GET['tID'];

$deletetechnique="delete from technique where techID = $tID";

$result = mysqli_query($con,$deletetechnique);
if($result){
	echo "<script>window.alert('Successfully Deleted!')</script>";
	echo "<script>window.location='technique.php'</script>";
}else{
	echo"<script>window.alert('UnSuccessfully Deleted!')</script>";
	echo "<script>window.location='technique.php'</script>";
}

?>
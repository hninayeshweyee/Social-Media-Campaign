<?php

include ("connection.php");
session_start();

$contactID = $_GET['contactID'];

$delete="delete from contact_tbl where contactID = $contactID";

$result = mysqli_query($con,$delete);
if($result){
	// echo "<script>window.alert('Search data successfully deleted!')</script>";
	echo "<script>window.location='contactToAdmin.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='contactToAdmin.php'</script>";
}

?>
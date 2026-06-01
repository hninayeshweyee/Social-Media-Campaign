<?php

include ("connection.php");
session_start();

$participateID = $_GET['participateID'];

$delete="delete from participate_tbl where participateID = $participateID";

$result = mysqli_query($con,$delete);
if($result){
	// echo "<script>window.alert('Search data successfully deleted!')</script>";
	echo "<script>window.location='user_participate.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='user_participate.php'</script>";
}

?>
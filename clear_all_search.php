<?php

include ("connection.php");
session_start();

$userID = $_GET['userID'];

$delete="delete from search_history where userID = $userID";

$result = mysqli_query($con,$delete);
if($result){
	echo "<script>window.location='search_history.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='search_history.php'</script>";
}

?>
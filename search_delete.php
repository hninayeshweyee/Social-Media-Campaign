<?php

include ("connection.php");
session_start();

$searchID = $_GET['searchID'];

$delete="delete from search_history where searchID = $searchID";

$result = mysqli_query($con,$delete);
if($result){
	// echo "<script>window.alert('Search data successfully deleted!')</script>";
	echo "<script>window.location='search_history.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='search_history.php'</script>";
}

?>
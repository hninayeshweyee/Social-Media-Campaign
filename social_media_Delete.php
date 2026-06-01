<?php

include ("connection.php");
session_start();

$smID = $_GET['smID'];

$deleteSocialMedia="delete from social_media where SocialMediaID = $smID";

$result = mysqli_query($con,$deleteSocialMedia);
if($result){
	echo "<script>window.alert('Successfully Deleted!')</script>";
	echo "<script>window.location='social_media.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='social_media.php'</script>";
}

?>
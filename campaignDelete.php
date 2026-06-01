<?php

include ("connection.php");
session_start();

$campID = $_GET['campID'];

$deletecampaign="delete from campaign where campaignID = $campID";

$result = mysqli_query($con,$deletecampaign);
if($result){
	echo "<script>window.alert('Successfully Deleted!')</script>";
	echo "<script>window.location='campaign.php'</script>";
}else{
	echo"<script>window.alert('Successfully Deleted!')</script>";
	echo "<script>window.location='campaign.php'</script>";
}

?>
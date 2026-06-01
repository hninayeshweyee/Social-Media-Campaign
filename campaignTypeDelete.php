<?php

include ("connection.php");
session_start();

$campaignTID = $_GET['camptID'];

$deleteCampaignType="delete from campaigntype where campaignTypeID = $campaignTID";

$result = mysqli_query($con,$deleteCampaignType);
if($result){
	echo "<script>window.alert('Campaign type data successfully deleted!')</script>";
	echo "<script>window.location='campaignType.php'</script>";
}else{
	echo"<script>window.alert('Unsuccessfully Deleted!')</script>";
	echo "<script>window.location='campaignType.php'</script>";
}

?>
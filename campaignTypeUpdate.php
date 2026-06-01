<?php

session_start();
include("connection.php");


//Data Update
if (isset($_POST['btnUpdate'])) {

	$txtcmtID = $_POST['txtCamptID'];
	$txtcmtName = $_POST['txtCamptName'];

	$UpdateCampaignType="update campaignType set campaignTypeName = '$txtcmtName' where campaignTypeID = '$txtcmtID'";

	$ctresult = mysqli_query($con,$UpdateCampaignType);

	if ($ctresult) {
		// code...
		echo"<script>window.alert('Campaign Type Data Successfully Update!')</script>";
		echo"<script>window.location='campaignType.php'</script>";

	}else{
		echo"<script>window.alert('Unsuccessfully Update!')</script>";
		echo"<script>window.location='campaignType.php'</script>";
	}	
}

$ctID=$_GET['camptID'];

$ctquery="select * from campaignType where campaignTypeID = $ctID";

$ctresult=mysqli_query($con,$ctquery);

$arr=mysqli_fetch_array($ctresult);

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
	<!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Campaign Type Update</title>
</head>
<body>
	<!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php" class="active">Campaign Type</a>
        <a href="social_media.php">Platform</a>
        <a href="technique.php">Technique</a>
        <a href="contactToAdmin.php">InBox</a>
        <a href="user_participate.php">User Participate</a>
        <?php

            include("connection.php");

            if(isset($_SESSION['fName'])){
                echo"<a href='adminLogout.php'>Logout</a>";

            }else{
                echo"<a href='adminLogin.php'>Login</a>";
                echo"<a href='adminRegistration.php'>Register</a>";
            }

        ?>
        <a href="javascript:void(0);" class="icon" onclick="myFunction()">
            <i class="fa fa-bars"></i>
        </a>

</div>
<!-- ***************************** -->

	<div class="campaign-type-update-container">
		<form action="campaignTypeUpdate.php" method="POST" >
			<h2 class="ct-h2">Enter Campaign Type Update Information:</h2>
				<div class="update-input-form">					
					<div class="campaign-type-updateform">
						
							<input class="input-box" type="text" name="txtCamptName" value="<?php echo $arr['campaignTypeName']?>" required>
						
					</div>
					<div class="campaign-type-updateform">
						
							<input type="hidden" name="txtCamptID" value="<?php echo $arr['campaignTypeID']?>" >
							<input class="ctupdate-btn" type="submit" name="btnUpdate" value="Update">

						
					</div>
				</div>
		
		</form>
	</div>
</div>



<script type="text/javascript">
    function myFunction() {
        var x = document.getElementById("my-admin-nav");
        if (x.className === "admin-nav") {
            x.className += " responsive";
        } else {
            x.className = "admin-nav";
        }
    }
</script>
</body>
</html>
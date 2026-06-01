<?php

	session_start();
	include("connection.php");

	if(!isset($_SESSION['aID']))
    {
        echo "<script>window.alert('Please Login.')</script>";
        echo "<script>window.location='adminLogin.php'</script>";
    }

            $fName= $_SESSION['fName'];
            $sName= $_SESSION['sName'];

    // ********************

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
	<!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Admin Dashboard</title>
</head>
<body>
	<!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php" class="active">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php" >Campaign Type</a>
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
<h2>Welcome Back <?php echo $fName.' '.$sName; ?></h2>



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
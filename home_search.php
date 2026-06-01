<?php
session_start();
include("connection.php");

if(!isset($_SESSION['uID']))
    {
        echo "<script>window.alert('Please Login.')</script>";
        echo "<script>window.location='userLogin.php'</script>";
    }

    $fName= $_SESSION['fName'];
    $sName= $_SESSION['sName'];
    $ID=$_SESSION['uID'];
?>
 

 
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Home Search</title>
</head>
<body>

	<!-- Customer nav -->
    <div class="user-nav" id="my-user-nav">
        <h2>SMC</h2>
        <a href="index.php" class="active">Home</a>
       
        <div class="dropdown">
          <button class="dropbtn">Informations
            <i class="fa fa-caret-down"></i>
          </button>
          <div class="dropdown-content">
            <a href="information.php">Information</a>
            <a href="howParentCanHelp.php">How Parent Can Help</a>
            <a href="legislation.php">Legislation and Guidance</a>
          </div>
        </div>

        <a href="most_popular_social_media_apps.php">Most Popular Social Media Apps</a> 
        <a href="livestreaming.php">Livestreaming</a>
        <a href="contact.php">Contact</a>
        
        <?php
            include("connection.php");

            if(isset($_SESSION['fName'])){
                echo"<a href='userLogout.php'>Logout</a>";
            }else{
                echo"<a href='userLogin.php'>Login</a>";
                echo"<a href='userRegistration.php'>Sign Up</a>";
            }
        ?>
        <a href="javascript:void(0);" class="icon" onclick="myFunction()">
            <i class="fa fa-bars"></i>
        </a>
</div>
<!-- ***************************** -->

	<form action="home_search.php" method="post">
 
	<div class="home-search">
		<a href="index.php" class="back-home">
			<i class="fa-solid fa-arrow-left-long"></i>
		</a>
    <div class="search-icon">
        <input type="text" name="txtSearch" placeholder="Search..." id="input-search">
         <button type="submit" name="search-info"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
</div>
<div class="search-history">
    <a href="search_history.php">See All Search History</a>
</div>
</form>
 
 
<!-- **************************** -->
<!-- Show information -->
<div class="search-container">
    <div class="search-body">

				
	<?php 
		if (isset($_POST['search-info'])) {
    	// code...
    	$name=$_POST['txtSearch'];
    	$mname = $_POST['txtSearch'];



        if (isset($_SESSION['uID'])) {
            $userId = $_SESSION['uID'];
        } 



        $sname = $_POST['txtSearch'];
        $searchtable="insert into search_history(userID,searchName) values ('$userId','$sname')";

        $searchResult=mysqli_query($con,$searchtable);
 
    	$cquery="select * from campaign where campaignName like '%$name%'";
    	$cresult = mysqli_query($con,$cquery);
   		$crow=mysqli_num_rows($cresult);
 
 
   		$mquery="select * from social_media where SocialMediaName like '%$mname%'";
    	$mresult = mysqli_query($con,$mquery);
   		$mrow=mysqli_num_rows($mresult);
 
 
    
    if (empty($name) && empty($mname)) {
    	// code...
    	echo "Please enter information!";
    }else{

    if ($crow == 0 && $mrow == 0){
    	// code...
    	echo "There is no information!";
 
    }else{
 
 
    for ($i=0; $i < $crow; $i++) { 
    	// code...
    	$carr=mysqli_fetch_array($cresult);
 
    	$cName=$carr['campaignName'];
    	$camp_id = $carr['campaignID'];
    	$campImg1 = $carr['campaignPhoto1'];
 
    	echo "
        <div class='show-data'>
        <div class='show-img'><img src='$campImg1'></div>
		<div class='search-title camp-title'>
		<h2>$cName</h2>
        </div>
        <div class='search-detail'><a href='each_campaign_detail.php?campID=$camp_id' class='detail-link'>View Details</a></div>
        </div>
 
        ";}
 
        for ($i=0; $i < $mrow; $i++) { 
    	// code...
    	$marr=mysqli_fetch_array($mresult);
 
    	$mName=$marr['SocialMediaName'];
    	$media_id = $marr['SocialMediaID'];
    	$mediaImg = $marr['SocialMediaImage'];
 
       
        echo "
        <div class='show-data'>
        <div class='show-img'><img src='$mediaImg'></div>
		<div class='search-title'>
		<h2>$mName</h2>
        </div>
        <div class='search-detail'><a href='each_social_media_detail.php?mediaID=$media_id' class='detail-link'>View Details</a></div>
        </div>
 
        ";
    }
}
 }
}    
          
?>
</div>
</div>

 
</body>


<script type="text/javascript">
	function myFunction() {
        var x = document.getElementById("my-user-nav");
        if (x.className === "user-nav") {
            x.className += " responsive";
        } else {
            x.className = "user-nav";
        }
    }
</script>
</html>
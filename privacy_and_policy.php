<?php
session_start();
include('connection.php');

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
	<!-- ...Font Awesome... -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Privacy and Policy</title>
</head>
<body>

	<!-- User nav -->
    <div class="user-nav" id="my-user-nav">
        <h2>SMC</h2>
        <a href="index.php">Home</a>
       
        <div class="dropdown">
            <button class="dropbtn">Informations
                <i class="fa fa-caret-down"></i>
            </button>
          <div class="dropdown-content">
            <a href="information.php">Information</a>
            <a href="howParentCanHelp.php">How Parent Can Help</a>
            <a href="legislation_guidance.php">Legislation and Guidance</a>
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

<div class="privacy-policy-container">
	<div class="privacy-policy-div">
		<div class="privacy-policy-title">
			<h2>Privacy and Policy</h2>
		</div>
		<div class="privacy-policy-p">
			<p>Thank you for joining SMC! Your privacy is important to us and we are committed to protecting the personal information you share with us.</p>
		</div>
	</div>
</div>

<div class="policy-container">
	<div class="policy-info">

		<div class="policy-title">
			<h3>Sharing of Information</h3>
		</div>

		<div class="policy-p">
			<p>We don't sell your personal information to others without 	your consent, including as required by law or to fulfill the purposes described in this privacy policy; Not traded or otherwise transferred.
			</p>
		</div>
	
	</div>
</div>

<div class="policy-container">
	<div class="policy-info">

		<div class="policy-title">
			<h3>How We Use Your Information</h3>
		</div>

		<div class="policy-p">
			<p>While you are participating in SMC, we may collect your personal information such as your name, email, address, and any other information you voluntarily provide. We manage and administer SMC. to communicate with participants; Collected information is used to notify winners and fulfill prizes. Your information will be used for marketing purposes related to the SMC Service, but only with your express consent. 
			</p>
		</div>
	
	</div>
</div>

<div class="policy-container">
	<div class="policy-info">

		<div class="policy-title">
			<h3>Children's Privacy</h3>
		</div>

		<div class="policy-p">
			<p>SMC is designed for teenagers. We do not knowingly collect personal information from children under 18 without parental consent. If you are under 18, obtain permission from your parent before participating in SMC.
			</p>
		</div>
	
	</div>
</div>

<?php include("userFooter.php"); ?>
<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Privacy & Policy</b>&nbsp;page.";  
</script>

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


</body>
</html>
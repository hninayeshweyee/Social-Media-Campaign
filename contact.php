<?php
session_start();
include('connection.php');

if(!isset($_SESSION['uID']))
    {
        echo "<script>window.alert('Please Login.')</script>";
        echo "<script>window.location='userLogin.php'</script>";
    }

    $fName= $_SESSION['fName'];
    $sName= $_SESSION['sName'];
    $ID=$_SESSION['uID'];

if (isset($_POST['btnSend'])) {
		// code...
	$fname = $_POST['txtfName'];
	$email=$_POST['txtEmail'];
	$message=$_POST['txtmessage'];
	
	$query="insert into contact_tbl (fullName,email,message)
	 values ('$fname','$email','$message')";

	 $result = mysqli_query($con, $query);

	 if($result){
	 	echo"<script>window.location='contact.php'</script>";
	 }else{
	 	echo "<script>window.alert('Unsuccessful')</script>";
	 	echo"<script>window.location='contact.php'</script>";
	 }

	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    

    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Contact Page</title>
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
        <a href="contact.php" class="active">Contact</a>
        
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
<form action="contact.php" method="POST">
	<div class="contact-body">
		<div class="contact-container">
			<div class="left-contact-container">
				<div class="contact-h3">
					<h3>Contact Us .....</h3>
				</div>	
				<div class="contact-p">
					<p>We are excited to connect with you! If you have any questions about our campaign, we're here to help you.
					</p>
				</div>
					<div class="contact-p phone-contact">
						<i class="fa-solid fa-phone"></i>
						<p>Support +95968768777</p>
					</div>
				</div>

			<div class="right-contact-container">
				
					<div class="message-box-container">
						<div class="contact-h2">
							<h2>We'd love to hear from you! ...</h2>
						</div>
						<div class="mails">
							<div class="input-form">
								<label>Full Name :</label>
								<input type="text" name="txtfName" required\>
							</div>
							<div class="input-form">
								<label>Email :</label>
								<input type="text" name="txtEmail" required>
							</div>
							</div>
							<div class="message-form">
								<label>Message :</label>
								<textarea name="txtmessage" required></textarea>
							</div>
					
						<div class="send-btn">
							<input type="submit" name="btnSend" value="Send">
						</div>

					
						<div class="privacy-policy-link">
							<a href="privacy_and_policy.php">Privacy &  Policy</a>
						</div>
					</div>			
				
			</div>
		</div>
	</div>
</form>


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

	<?php include("userFooter.php"); ?>
<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Contact</b>&nbsp;page.";  
</script>
</body>
</html>
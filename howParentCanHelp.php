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
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
	<!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>How Parents Can Help</title>
</head>
<body>

	<!-- Customer nav -->
    <div class="user-nav" id="my-user-nav">
        <h2>SMC</h2>
        <a href="index.php">Home</a>
        

       
        <div class="dropdown">
          <button class="dropbtn">Informations
            <i class="fa fa-caret-down"></i>
          </button>
          <div class="dropdown-content">
            <a href="information.php">Information</a>
            <a href="howParentCanHelp.php" class="active">How Parent Can Help</a>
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

<div id="google_translate_element"></div>

	<div class="main-content">
        <div class="parent-container">
            <h2>How Parents Can Help</h2>
            <p>This page provides tips that parents can use to support healthy teenagers use of social media.</p>
            
            <div class="support-div">
                <h3>1. Set Boundaries and Guidelines</h3>
                <p>Set rules about how much time your teen can spend on social media and what types of content they can read. Encourage them to balance their online activities with their offline hobbies.</p>
            </div>

            <div class="support-div">
                <h3>2. Educate About Online Safety</h3>
                <p>Discuss the importance of protecting personal information. Discuss the risks of sharing personal information. Teach them to report and block inappropriate behavior.</p>
            </div>

            <div class="support-div">
                <h3>3. Encourage Positive Interactions</h3>
                <p>Promote the concept of using social media to build positive relationships and engage in meaningful conversations. bullying Offensive or negative comments.</p>
            </div>

            <div class="support-div">
                <h3>4. Monitor Social Media Use</h3>
                <p>Pay attention to your teen's social media activity. Use parental controls when appropriate and create an environment where children feel free to share their online experiences with you.</p>
            </div>

            <div class="support-div">
                <h3>5. Lead by Example</h3>
                <p>Develop healthy social media habits yourself. Teach your child how to use social media, screen time and be aware of what you post.</p>
            </div>

            <div class="support-div">
                <h3>6. Discuss the Impact of Social Media</h3>
                <p>Talk to your teen How social media can affect mental health and might affect their self-esteem and physical image. </p>
            </div>

            <div class="support-div">
                <h3>7. Create a Social Media Plan</h3>
                <p>Work with your teen to create a social media plan that includes learning new skills and connecting with positive communities.</p>
            </div>
        </div>
    </div>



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

<!-- Google Translate -->
<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en'
        },'google_translate_element');
    }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<?php include("userFooter.php"); ?>
<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>How Parent Can Help</b>&nbsp;page.";  
</script>


</body>
</html>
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
	<title>Live Streaming</title>
	<link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time (); ?>">

    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
        <a href="livestreaming.php"  class="active">Livestreaming</a>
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
<div id="google_translate_element" class="google-translate"></div>


 <div class="livestream-container">
 	<div class="livestream-left-container">
 		<img src="img/livestream2.webp">
 	</div>
 	<div class="livestream-right-container">
 		<div class="livestream-img">
 			<img src="img/livestream4.jpg">
 		</div>
 		<div class="livestream-p">
 			<p>Livestreaming has become increasingly popular across various platforms, allowing individuals and businesses to connect with audiences in real-time.</p>
 		</div>
 	</div>
 </div>

 <!-- ******************************* -->
 <!-- Live Streaming Tips -->

 <div class="livestream-tip-container">
 	<div class="left-tips">
 		<div class="stream-tip">
 			<i class="fa-brands fa-gratipay"></i>
 			<p>"Platform Settings"</p>
 			<p>Choose a reputable streaming platform that offers robust moderation tools. Familiarize yourself with privacy settings and tools to manage comments and viewers.</p><br><hr><br>

 			<p>"Be Aware of the Content"</p>
 			<p>Personal stories and experiences can be compelling, but sharing them can bring unwanted attention or hurt. Make sure everyone agrees to record and share your live stream.</p><br><br>
 		</div>
 	</div>
 	<div class="middle-tips">
 		<div class="stream-tip">
 			<img src="img/livestream7.jpg">
 		</div>
 	</div>
 	<div class="right-tips">
 		<div class="empty-tip"></div>
 		<div class="stream-right-tip">
 			<i class="fa-brands fa-gratipay"></i>
 			<p>"Protect Your Personal Information"</p>
 			<p>Use screen names instead of your real names. Never share your personal information such as phone number, location, address, etc. Don't inadvertently reveal personal details around you (eg, road signs, school badges).</p><br><hr><br>


 			<p>Keep gaining knowledge</p>
 			<p>Stay updated on the latest online safety practices. Participate in online safety workshops offered by schools or other organizations.</p><br><br>
 		</div>
 	</div>
 </div>

 <div class="stay-safe-tip">
    <div class="left-stay-safe-container">
         <iframe src="https://www.youtube.com/embed/gBrmnB5aOSI?si=OZMrzS7JbGOj5jS3" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
     </div>
     <div class="right-stay-safe-container">
         <p>"Talk to trusted adults"</p>
         <p>Get advice and support from teachers or other trusted adults about safe online behavior. By following these tips, you can enjoy the benefits of live streaming while maintaining your privacy.</p>
     </div>
     
 </div>
 
<!-- ****************************-->


<?php include("userFooter.php"); ?>

 <script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Live Streaming</b>&nbsp;page.";  
</script>
        


<script>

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


</body>
</html>
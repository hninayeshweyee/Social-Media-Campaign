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
	<title>Legislation And Guidance</title>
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
            <a href="legislation_guidance.php" class="active">Legislation and Guidance</a>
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

<div class="guidance-container">
    <div class="guidance-div">
        <img name="slideshowphoto">
    </div>
</div>

<div class="guidance-title">
	<h2>Legislation and Guidance</h2>
</div>

<div class="guidance-info-div">
	<div class="guidance-info"> 
            
                <div class="guidance-info-img">
                    <img src="img/img7.jpeg">
                </div>
                <div class="guidance-info-p">
                    <h2>"Welcome to Social Smart"</h2>
                    <p>Join us to learn top tips and guidelines for empowering yourself online.
                    </p>
                </div>
          
        </div>
</div>

<div class="guidance-info-div">
	<div class="guidance-info"> 
        <div class="guidance-info-p">
            <h2>"Children's Online Privacy Protection Act"</h2>
            <p>Protects the privacy of children under 13 years of age.
            </p>

            <h2>"Best Guidance"</h2>
            <p>Update privacy policies regularly to meet legal requirements. Implement privacy settings that control users' data.
            </p>
        </div>
    	<div class="guidance-info-img">
            <img src="img/img4.jpg">
        </div>
          
    </div>
</div>

<div class="guidance-info-div">
	<div class="guidance-info"> 

		<div class="guidance-info-img">
            <img src="img/img1.webp">
        </div>
        <div class="guidance-info-p">
            <h2>"Advertising Standards"</h2>
            <p>Regulates advertising practices and ensures that ads are accurate and not misleading.
            </p>

            <h2>"Best Guidance"</h2>
            <p>Avoid deceptive advertising practices that mislead users.
            </p>
        </div>
          
    </div>
</div>


<div class="leg-gui">
<div class="leg-container">
	<div class="leg-info">

		<div class="leg-title">
			<h3>"Online Safety and Cyberbullying"</h3>
		</div>

		<div class="leg-p">
			<p>Although laws vary around the world, many countries have enacted specific laws to deal with cyberbullying and online harassment.
			</p><br><br>

			<div class="leg-title">
				<h3>"Best Guidance"</h3>
			</div>

			<p>Promote a safe and respectful online environment. Educate consumers, especially teenagers, about the effects of cyberbullying and how to get help.</p>
		</div>
	
	</div>
</div>

<div class="leg-container">
	<div class="leg-info">

		<div class="leg-title">
			<h3>"Transparency and Accountability"</h3>
		</div>

		<div class="leg-p">	
			<p>How User Data is collected and used; Be transparent about how you share. Maintain accountability for actions on social media platforms.
			</p>
		</div>
	
	</div>
</div>
</div>











<?php include("userFooter.php"); ?>
<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Guidance</b>&nbsp;page.";  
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

<script type="text/javascript">
	var i =0;
    var images =[];
    images[0] = "img/img18.jpeg";
    images[1] = "img/img9.jpg";
    images[2] = "img/img6.webp";
    images[3] = "img/img17.jpeg";
    images[4] = "img/img19.avif";
        


    function slideshowImage(){
        document.slideshowphoto.src = images[i];
        if(i < images.length-1)
            i++;
        else i = 0;
        setTimeout("slideshowImage()",2000);
    }

        window.onLoad = slideshowImage();
</script>
</body>
</html>
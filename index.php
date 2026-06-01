<?php

session_start();
include("connection.php");

        

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
<!-- ...Font Awesome... -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>User Home</title>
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

<!-- Home Search Bar -->
<div class="home-search-container">
    <div id="google_translate_element"></div>
    <div class="home-search-icon" name="txtSearch" id="input-search">
        <p>Search</p>
        <i class="fa-solid fa-magnifying-glass"></i>      
    </div>
</div>

<!-- *********************************** -->
<!-- Slide Show image -->

<div class="home-div">
    <div class="home-slide-photo">
    
        <div class="home-slide">
            <div class="home-slide-paragraph">
                <h2>Together We Thrive: Your Impact Starts Here</h2>
                <p>Welcome to our social media safety campaign website. Here, we provide the tips, tools, and resources you need to stay safe online and secure privacy. Whether you are new to social media or an experienced user, our guidelines will help you protect your privacy and enjoy a safer experience.</p>
            </div>
        </div>
        <div class="slide1">
            <img name="slideshow1">
        </div>
    </div>
</div>
<!-- ************************** -->
<!-- Most popular App -->

<div class="most-popular-app">
    <div class="most-popular-app-div">
        <div class="popular-app-title">
            <h2>The Most Popular Social Media Apps List ... </h2>
        </div>

        <div class="allapp-div">
            <div class="one-div">
                <div class="app-image">
                    <img src="img/facebookLogo.webp">
                </div>
                <div class="title-p">
                    <h3>FaceBook</h3>
                    <p>Monthly Active Users: Over 2.9 billion</p>
                </div>
            </div>
            <div class="one-div">
                <div class="app-image">
                    <img src="img/youtubeLogo.webp">
                </div>
                <div class="title-p">
                    <h3>YouTube</h3>
                    <p>Monthly Active Users: Over 2.5 billion</p>
                </div>
            </div>
            <div class="one-div">
                <div class="app-image">
                    <img src="img/whatsappLogo.webp">
                </div>
                <div class="title-p">
                    <h3>WhatsApp</h3>
                    <p>Monthly Active Users: Over 2 billion</p>
                </div>
            </div>
            <div class="one-div">
                <div class="app-image">
                    <img src="img/instagram.png">
                </div>
                <div class="title-p">
                    <h3>Instagram</h3>
                    <p>Monthly Active Users: Over 2 billion</p>
                </div>
            </div>

            <div class="one-div">
                <div class="app-image">
                    <img src="img/tikTokLogo1.webp">
                </div>
                <div class="title-p">
                    <h3>TikTok</h3>
                    <p>Monthly Active Users: Over 1 billion</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- *********************** -->
<!-- Video -->
<div class="video-container">
    <div class="video-div">
        <div class="video-p">
            <h2>What is Social Media?</h2>
            <p>Social media refers to online platforms and applications that enable users to create, share, and interact with content and each other. These platforms facilitate communication, collaboration, and the sharing of information, ideas, and multimedia (such as photos and videos) in virtual communities and networks.</p>
        </div>

        <div class="home-video">
            <iframe src="https://www.youtube.com/embed/I2pwcAVonKI?si=if0qvVS5i1xSDJrp" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </div>
</div>


<!-- ************************ -->

<!-- How to stay safe online -->
<div class="home-container">
    
    <div class="home-left-container">
        
        <div class="slide-p">
            <div class="slide">
            <img name="slideshow">
        </div>
        <div class="home-h2">
            <h2>How to stay safe online?</h2>
        </div>
        <div class="home-p">
            <p>In today's interconnected era, protecting your personal information and ensuring your online safety has never been more crucial. Our website provides a wealth of tools, tips, and resources designed to help you stay secure on social media and beyond. From creating strong passwords and enabling two-factor authentication to recognizing phishing scams and adjusting privacy settings, we cover all the essentials to keep you safe online.</p>
        </div>
        </div>
    </div>
    <div class="home-right-container">
        <div class="right"> 
            <div class="right-upper-home">
                <div class="right-container-img">
                    <img src="img/p3.jpg">
                </div>
                <div class="home-h2-p">
                    <h2>"Protecting Your Privacy on Social Media"</h2>
                    <p>Steps to adjust privacy settings on popular social media platforms.
                    </p>
                </div>
            </div>
        </div>
        <div class="right">
            <div class="right-upper-home">
                <div class="right-container-img">
                    <img src="img/p4.avif">
                </div>
                <div class="home-h2-p">
                    <h2>"Safe Online Shopping Practices"</h2>
                    <p>Tips for protecting your payment information and ensuring safe transactions.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">

    document.getElementById('input-search').addEventListener('click', function() {
    window.location.href = 'home_search.php?'; 
    });

   function myFunction() {
        var x = document.getElementById("my-user-nav");
        if (x.className === "user-nav") {
            x.className += " responsive";
        } else {
            x.className = "user-nav";
        }
    }

    var i =0;
    var images =[];
    images[0] = "img/slide_photo3.jpg";
    images[1] = "img/slide_photo4.jpg";
    images[2] = "img/slide_photo5.jpg";
    images[3] = "img/slide_photo1.avif";
    images[4] = "img/slide_photo2.avif";
        


    function slideshowImage(){
        document.slideshow.src = images[i];
        if(i < images.length-1)
            i++;
        else i = 0;
        setTimeout("slideshowImage()",2000);
    }

        window.onLoad = slideshowImage();


        var j=0;
        var imageslide = [];
        imageslide[0] = "img/p24.jpg";
        imageslide[1] = "img/p22.webp";
        imageslide[2] = "img/p10.png";
        imageslide[3] = "img/p18.png";

        function slideshowImage1(){
            document.slideshow1.src = imageslide[j];

            if(j < imageslide.length-1)
                j++;
            else j = 0;

            setTimeout("slideshowImage1()",2000);

        }
        window.onLoad = slideshowImage1();



</script>

<?php include("userFooter.php"); ?>

<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Home</b>&nbsp;page.";  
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
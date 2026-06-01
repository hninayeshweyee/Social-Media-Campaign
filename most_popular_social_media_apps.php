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
    <title>Social Media Information</title>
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

        <a href="most_popular_social_media_apps.php" class="active">Most Popular Social Media Apps</a> 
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

<!-- Media Search Bar -->
<div class="home-search-container">
    <div id="google_translate_element"></div>
    <div class="home-search-icon" name="txtSearch" id="input-search">
        <p>Search</p>
        <i class="fa-solid fa-magnifying-glass"></i>
        
    </div>

</div>
 
 
<!-- ****************************-->


<div class="technique-list"><h2>Social Media Techniques</h2></div>

<div class='tech-item-list'>
    <div class='tech-name-desc'>
         <h2>Technique Name</h2>
    </div>
    <div class='tech-name-desc'>
         <p>Description</p>
    </div>

    <div class='tech-name-desc'>Photo</div>
    <div class='tech-name-desc'>Social Media Platform</div>
</div>

    <div class="technique-list-container">


        <?php
        $techquery = "select * from technique";
        $techresult = mysqli_query($con, $techquery);
        $count = mysqli_num_rows($techresult);
        
            if ($count == 0) {
                echo "<div class='no-tech-information'>
                        <p>
                            There is no information!
                        </p>
                    </div>";
            } else {
                while ($tarr = mysqli_fetch_array($techresult)) {
                    $techName = $tarr['techName'];
                    $techdesc = $tarr['techDesc'];
                    $techphoto = $tarr['techImg1'];
                    $mid = $tarr['mediaID'];
                    $tid = $tarr['techID'];
        
                    echo "<div class='technique-item-list'>
                            <div class='t-name-desc'>
                                <h2>$techName</h2>
                            </div>
                            <div class='t-name-desc'>
                                <p>$techdesc</p>
                            </div>
                            <div class='t-img-show'>
                                <img src='$techphoto'>
                            </div>
                            ";
        
                    $mediaquery = "select s.* from social_media s
                                   join technique t on s.SocialMediaID= t.mediaID
                                   where t.techID = $tid";
                    $result = mysqli_query($con, $mediaquery);
        
                    if ($result) {
                        while ($arr = mysqli_fetch_array($result)) {
                            $mediaName = $arr['SocialMediaName'];
                            $mediaId = $arr['SocialMediaID'];
                            echo "<div class='t-name-desc'>
                                    $mediaName
                                  </div>";
                        }
                        echo"</div>";                   
                         } 
                }
            }
        
        ?>



    </div>






   
            
<!-- ****************************************                     -->
<div class='most-popular-social-app'>
    <div class='most-popular-social-app-div'>
        <div class='social-app-title'>
            <h2>The Most Popular Social Media Apps List ... </h2>
        </div>

        <div class='allsocialapp-div'>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/facebookLogo.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>FaceBook</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 2.9 billion</p>
                    <a href='http://www.facebook.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=1'>View Detail</a>

                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/youtubeLogo.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>YouTube</h3>
                   <p>Monthly Active Users:</p>
                    <p>Over 2.5 billion</p>
                    <a href='http://www.youtube.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=8'>View Detail</a>
                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/whatsappLogo.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>WhatsApp</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 2 billion</p>
                    <a href='http://www.whatsapp.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=7'>View Detail</a>
                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/instagram.png'>
                </div>
                <div class='social-title-p'>
                    <h3>Instagram</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 2 billion</p>
                    <a href='http://www.instagram.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=2'>View Detail</a>
                </div>
            </div>

            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/twitter6.avif'>
                </div>
                <div class='social-title-p'>
                    <h3>Twitter</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 2 billion</p>
                    <a href='http://www.twitter.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=6'>View Detail</a>

                </div>
            </div>

            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/tikTokLogo1.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>TikTok</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 2 billion</p>
                    <a href='http://www.tiktok.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=5'>View Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class='most-popular-social-app'>
    <div class='most-popular-social-app-div'>

        <div class='allsocialapp-div'>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/snapchat.png'>
                </div>
                <div class='social-title-p'>
                    <h3>SnapChat</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.snapchat.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=9'>View Detail</a>
                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/pinterest1.png'>
                </div>
                <div class='social-title-p'>
                    <h3>Pinterest</h3>
                   <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.snapchat.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=11'>View Detail</a>
                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/wechat1.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>Wechat</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.wechat.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=12'>View Detail</a>
                </div>
            </div>
            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/telegram1.webp'>
                </div>
                <div class='social-title-p'>
                    <h3>Telegram</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.telegram.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=10'>View Detail</a>
                </div>
            </div>

            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/linkedin1.png'>
                </div>
                <div class='social-title-p'>
                    <h3>LinkIn</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.linkin.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=13'>View Detail</a>

                </div>
            </div>

            <div class='one-social-div'>
                <div class='social-app-image'>
                    <img src='img/vk1.png'>
                </div>
                <div class='social-title-p'>
                    <h3>VK</h3>
                    <p>Monthly Active Users:</p>
                    <p>Over 1.9 billion</p>
                    <a href='http://www.vk.com/'>Click the link</a>
                    <a class='media-detail' href='social_media_one_detail.php?mediaID=14'>View Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
            
            
            
        

<?php include("userFooter.php"); ?>

 <script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Most Popular App</b>&nbsp;page.";  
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

    document.getElementById('input-search').addEventListener('click', function() {
    window.location.href = 'media_search.php?'; 
});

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
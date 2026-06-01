<?php
session_start();
include("connection.php");
 
    // if(!isset($_SESSION['cusID']))
    // {
    //     echo "<script>window.alert('Please Login.')</script>";
    //     echo "<script>window.location='customerLogin.php'</script>";
 
    // }
    	$mid = $_GET['mediaID'];
        $mquery = "select * from social_media where SocialMediaID = '$mid'";
        $result = mysqli_query($con, $mquery);
        $arr = mysqli_fetch_array($result);
 
        $medianame = $arr['SocialMediaName'];
        $medialink = $arr['SocialMediaLink'];
        $socialmediaImg = $arr['SocialMediaImage'];
        $about = $arr['about'];
        $mediaID = $arr['SocialMediaID'];


        // Technique

        $tquery = "select * from technique where mediaID = '$mediaID'";
        $tresult = mysqli_query($con, $tquery);
        $tarr = mysqli_fetch_array($tresult);

        $tName=$tarr['techName'];
        $tDesc=$tarr['techDesc'];
        $tImg=$tarr['techImg1'];
 
?>
 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>One Social Media Detail</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time (); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
 
 
<div class="each-detail-container">
    <div class="each-detail-title">
        <a href="home_search.php" class="back-home-search">
            <i class="fa-solid fa-arrow-left-long"></i>
        </a>
        <h1>Detail Information</h1>
    </div>
 
<div class="media-container">

        <div class="m-detail-photo"><img src="<?php echo $socialmediaImg; ?>">
        </div>


    <div class = "information-detail">
        <h2>Social Media App Name : <?php echo $medianame; ?></h2>
        <p>Social Media Link : <?php echo $medialink; ?></p>
        <p>About : <?php echo $about; ?></p>
        <p>Techniques : <?php echo $tName; ?></p>
        <p>Description : <?php echo $tDesc; ?></p>
    </div>

 
</div>

</div>


 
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
<?php
session_start();
include("connection.php");
 
    // if(!isset($_SESSION['cusID']))
    // {
    //     echo "<script>window.alert('Please Login.')</script>";
    //     echo "<script>window.location='customerLogin.php'</script>";
 
    // }
        if (isset($_GET['techID'])) {

    	$tid = $_GET['techID'];
        $tquery = "select * from technique where techID = '$tid'";
        $result = mysqli_query($con, $tquery);
        $arr = mysqli_fetch_array($result);

        $techniqueName = $arr['techName'];
        $techniqueDesc = $arr['techDesc'];
        $smApp = $arr['mediaID'];
        $techniqueImg1 = $arr['techImg1'];
        $techniqueImg2 = $arr['techImg2'];
        $tID = $arr['techID'];


    }

 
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
        <a href="most_popular_social_media_apps.php" class="back-home-search">
            <i class="fa-solid fa-arrow-left-long"></i>
        </a>
        <h1>Detail Information</h1>
    </div>
 
<div class="tech-container">
    <div class= "t-img">
        <div class="t-detail-photo"><img src="<?php echo $techniqueImg1; ?>">
        </div>

        <div class="t-detail-photo"><img src="<?php echo $techniqueImg2; ?>">
        </div>

 
    </div>

    <div class = "technique-info-detail">
        <h2>Technique Name: <?php echo $techniqueName; ?></h2>
        <p>Description: <?php echo $techniqueDesc; ?></p>

        <?php
         $mediaquery = "select s.* from social_media s
                                   join technique t on s.SocialMediaID= t.mediaID
                                   where t.techID = $tid";
                    $result = mysqli_query($con, $mediaquery);
        
                    if ($result) {
                        while ($arr = mysqli_fetch_array($result)) {
                            $mediaName = $arr['SocialMediaName'];
                            $mediaId = $arr['SocialMediaID'];
                            echo "<div class='sm-app'> Social Media Platform:
                                    $mediaName
                                  </div>";
                        }
                    }

        ?>
    </div>

 
</div>

</div>


 
</body>
</html>
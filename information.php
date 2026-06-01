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
    <title>Campaign Information</title>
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
            <a href="information.php" class="active">Information</a>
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

    <form action="information.php" method="post">
 
    <div class="home-search">
        
    <div class="search-icon">
        <input type="text" name="txtSearch" placeholder="Search..." id="input-search">
         <button type="submit" name="search-campaigninfo"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
</div>
</form>
 
 
<!-- ****************************-->

<div class="campaign-list"><h2>Social Media Campaign List......</h2></div>

<div class='camp-item-list'>
    <div class='camp-name-desc'>
         <h2>Campaign Name</h2>
    </div>
    <div class='camp-name-desc'>
         <p>Description</p>
    </div>

    <div class='camp-name-desc'>
         <p>Aim</p>
    </div>
    <div class='camp-name-desc'>Photo</div>
    <div class='camp-name-desc'>Action</div>
</div>

    <div class="campaign-list-container">
        <?php 
        if (isset($_POST['search-campaigninfo'])) {
            $name = $_POST['txtSearch'];
            $cquery = "select * from campaign where campaignName like '%$name%'";
            $cresult = mysqli_query($con, $cquery);
            $crow = mysqli_num_rows($cresult);

            if ($crow == 0) {
                echo "<div class='no-information'><p>There is no information!</p></div>";
            } else {
                for ($i = 0; $i < $crow; $i++) {
                    $carr = mysqli_fetch_array($cresult);

                    $campaignName = $carr['campaignName'];
                    $desc = $carr['description'];
                    $aim = $carr['aim'];
                    $photo = $carr['campaignPhoto1'];
                    $camp_id = $carr['campaignID'];
                 
                    echo"<div class='campaign-item-list'>
                    
                       <div class='c-name-desc'>
                            <h2>$campaignName</h2>
                       </div>
                       <div class='c-name-desc'>
                            <p>$desc</p>
                       </div>

                       <div class='c-name-desc'>
                            <p>$aim</p>
                       </div>

                       <div class='c-img-show'>
                            <img src='$photo'>
                        </div>
                        <div class='c-search-detail'><a href='information_one_detail.php?campID=$camp_id' class='detail-link'>View Details</a></div>
                        </div>";
                   
               
                    }
               } 
            }
        
        else {
            $dquery = "select * from campaign order by campaignID DESC";
            $dresult = mysqli_query($con, $dquery);
            $count = mysqli_num_rows($dresult);

            if ($count == 0) {
                echo "<div class='no-information'><p>There is no information!</p></div>";
            } else {
                for ($i = 0; $i < $count; $i++) {

                    $darr = mysqli_fetch_array($dresult);
                    $campaignName = $darr['campaignName'];
                    $desc = $darr['description'];
                    $aim = $darr['aim'];
                    $photo = $darr['campaignPhoto1'];
                    $camp_id = $darr['campaignID'];
                    
                    echo"<div class='campaign-item-list'>
                    
                       <div class='c-name-desc'>
                            <h2>$campaignName</h2>
                       </div>
                       <div class='c-name-desc'>
                            <p>$desc</p>
                       </div>

                       <div class='c-name-desc'>
                            <p>$aim</p>
                       </div>
                       <div class='c-img-show'>
                            <img src='$photo'>
                        </div>

                        <div class='c-search-detail'><a href='information_one_detail.php?campID=$camp_id' class='detail-link'>View Details</a></div>
                        </div>";
            
                }
            }
        }

    
        ?>
    </div>




<div class="footer-info">
    
        <div class="left-footer">
        <div class="footer-contactus">
            <a href="privacy_and_policy.php">Privacy & Policy</a>
            <p>Contact us: "smcampaign@gmail.com"</p>
        </div>
        </div>

        <div class="middle-footer">
            <div class="footer-h2">
            <h2>SMC</h2>
        </div>
        <div class="footer-social-media">
            <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a>
            <a href="https://twitter.com/" ><i class="fa-brands fa-twitter"></i></a>
            <a href="https://www.instagram.com/" ><i class="fa-brands fa-instagram"></i></a>
        </div>

        
        <div class="footer-copyright">
            <p>© 2024 SMC Company. All rights reserved.</p>
        </div>
        </div>

        <div id="you-are-here" class="right-footer">
            
        </div>
        
    </div>

<script> 
    document.getElementById("you-are-here").innerHTML = "You are at&nbsp;<b>Information</b>&nbsp;page.";  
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



</body>
</html>
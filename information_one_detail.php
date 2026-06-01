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


if (isset($_POST['participatebtn'])){
    // code...
$userID = $_SESSION['uID']; 
$campaignID = $_GET['campID']; 
$currentTime = date("Y-m-d H:i:s"); 


$sqlquery = "insert into participate_tbl (userID, campaignID, participationDateTime)
        values ('$userID', '$campaignID', '$currentTime')";


$Result=mysqli_query($con,$sqlquery);

                if($Result){
                    echo "<script>window.alert(' Participate Successfully!')</script>";
            // echo "<script>window.location='information_one_detail.php'</script>";
                }else{
                    echo "<script>window.alert('fails!')</script>";
            echo "<script>window.location='information_one_detail.php'</script>";
                }

            }

    	$campid = $_GET['campID'];
        $cquery = "select * from campaign where campaignID = '$campid'";
        $result = mysqli_query($con, $cquery);
        $arr = mysqli_fetch_array($result);
 
        $name = $arr['campaignName'];
        $desc = $arr['description'];
        $startDate = $arr['startDate'];
        $endDate = $arr['endDate'];
        $budget = $arr['budget'];
        $aim = $arr['aim'];
        $vision= $arr['vision'];
        $status = $arr['status'];
        $map = $arr['campaignMap'];
        $p1 = $arr['campaignPhoto1'];
        $p2 = $arr['campaignPhoto2'];
        $p3 = $arr['campaignPhoto3'];
        $mediaID = $arr['mediaID'];
        $campaignTypeID = $arr['campaignTypeID'];
    $campaignID = $arr['campaignID'];



 
?>
 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>One Campaign Detail</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time (); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <form action="information_one_detail.php?campID=<?php echo $campaignID; ?>" method="POST"> 
 
        <div class="each-detail-container">
            <div class="each-detail-title">
                <a href="information.php" class="back-home-search">
                    <i class="fa-solid fa-arrow-left-long"></i>
                </a>
                <h1>Detail Information</h1>
                </div>
 
 
		
 
            <div class="each-detail-lower-container">
                <div class = "map-content">	
                    <div class="map-location"><?php echo $map; ?></div>
                </div>
 
		        <div class = "info-content">
                    <h2>Title : <?php echo $name; ?></h2>
                    <p>Description : <?php echo $desc; ?></p>
                    <p>Start Date : <?php echo $startDate; ?></p>
                    <p>End Date : <?php echo $endDate; ?></p>		
                    <p>Budget : <?php echo $budget; ?></p>
                    <p>Aim : <?php echo $aim; ?></p>
                    <p>Vision : <?php echo $vision; ?></p>
                    <p>Status : <?php echo $status; ?></p>
    
    
                    <input type="submit" name="participatebtn" value="Participate">

  
                </div>
 
            </div>
 
            <div class= "img-content">
                <div class="detail-photo"><img src="<?php echo $p1; ?>" alt="photo1"></div>
                <div class="detail-photo"><img src="<?php echo $p2; ?>" alt="photo2"></div>
                <div class="detail-photo"><img src="<?php echo $p3; ?>" alt="photo3"></div>
             
            </div>
             
        </div>
    </form>
 
</body>
</html>



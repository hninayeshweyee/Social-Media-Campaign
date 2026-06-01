<?php

session_start();
include("connection.php");


if (isset($_POST['btnUpdate'])) {
     $mName = $_POST['txtmName'];
    $mID = $_POST['mID'];

    $fileName = $arr['SocialMediaImage']; 
    $mLink = $arr['SocialMediaLink']; 
    // Check if a new file is uploaded


     if ($_FILES['photo']['name']) {
        $filePhoto = $_FILES['photo']['name'];
        $folder="img/socialMedia/";
        $fileName = $folder . $filePhoto;
        $copy = copy($_FILES['photo']['tmp_name'], $fileName);

        if (!$copy) {
            echo "<p>Social Media Photo cannot upload</p>";
            exit();
        }
    } else {
        // If no new file is selected, use the existing filename
        $fileName = $_POST['existingMediaPhoto'];
    }

    // Check if social media link is empty, get the existing value
    if (!empty($_POST['txtmLink'])) {
        $mLink = $_POST['txtmLink'];
    }

    // Update query
    $UpdateMedia = "update social_media 
                    set SocialMediaName = '$mName', 
                    	SocialMediaLink = '$mLink',
                        SocialMediaImage = '$fileName'
                        where SocialMediaID = $mID";

    $result = mysqli_query($con, $UpdateMedia);

    if ($result) {
        echo "<script>window.alert('Successfully Updated!')</script>";
        echo "<script>window.location='social_media.php'</script>";
    } else {
        echo "<script>window.alert('Unsuccessful Update!')</script>";
        echo "<script>window.location='social_media.php'</script>";
    }
}

$mID = $_GET['smID'];
$mquery = "select * from social_media where SocialMediaID = $mID";
$result = mysqli_query($con, $mquery);
$arr = mysqli_fetch_array($result);

// connection colse
mysqli_close($con);
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Media</title>
	<title>Social Media Update</title>
</head>
<body>


	<!-- admin nav -->

    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php">Campaign Type</a>
        <a href="social_media.php" class="active">Platform</a>
        <a href="technique.php">Technique</a>
        <a href="contactToAdmin.php">InBox</a>
        <a href="user_participate.php">User Participate</a>
        <?php

            include("connection.php");

            if(isset($_SESSION['fName'])){
                echo"<a href='adminLogout.php'>Logout</a>";

            }else{
                echo"<a href='adminLogin.php'>Login</a>";
                echo"<a href='adminRegistration.php'>Register</a>";
            }

        ?>
        <a href="javascript:void(0);" class="icon" onclick="myFunction()">
            <i class="fa fa-bars"></i>
        </a>

</div>
<!-- ***************************** -->


<div class="sm-update-body">
    
	<div class="sm-update-container">
	<form class="sm-u-form" action="social_media_Update.php" method="POST" enctype="multipart/form-data">
		
		
			<h2 class="sm-update-title">Social Media Update Entry Form:</h2>
			<div class="media-input">
                <div class="sm-update-form">
                
                <label>Social Media Name</label>  
                        <input type="text" name="txtmName" value="<?php echo $arr['SocialMediaName']?>" required>
                    
                
                </div>
                <div class="sm-update-form">
                
                    <label>Social Media Link</label>
                    
                        
                        <textarea name="txtmLink"> <?php echo $arr['SocialMediaLink'] ?>
                        </textarea>
                    
                </div>         
				
						
							<input type="hidden" name="mID" value="<?php echo $arr['SocialMediaID']?>" >

							
			
			<div class="sm-update-form">
				
					<label>Social Media Image</label>
					
                		<input type="file" name="photo" accept="img/socialMedia" onchange="loadFile(event)">
                		<input type="hidden" name="existingMediaPhoto" value="<?php echo $arr['SocialMediaImage'] ?>">
                		<div class="sm-updateimg"><img id="output" src="<?php echo $arr['SocialMediaImage'] ?>"/></div>
                		<script>
                    		var loadFile = function(event) {
                        	var image = document.getElementById('output');
                        	image.src = URL.createObjectURL(event.target.files[0]);
                    };
                		</script>
            	
				
				</div>

                </div>

				<div class="smUpdate-btn">
							<input type="submit" name="btnUpdate" value="Update">

							</div>
				
				
	</form>
	
	<a href="social_media.php" class="back-link">Back</a>


	
</div>
</div>

<script>

    function myFunction() {
        var x = document.getElementById("my-admin-nav");
        if (x.className === "admin-nav") {
            x.className += " responsive";
        } else {
            x.className = "admin-nav";
        }
    }
</script>

</body>
</html>
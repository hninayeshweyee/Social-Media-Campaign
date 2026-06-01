<?php
session_start();
include("connection.php");


if (isset($_POST['btnUpdate'])) {
    $tName = $_POST['txtTName'];
    $tDesc = $_POST['txtTDesc'];
    $med = $_POST['cobM'];
    $tID = $_POST['tID'];


    $folder = "img/technique/";

   
    if ($_FILES['photo1']['name']) {
        $filePhoto1 = $_FILES['photo1']['name'];
        $fileName1 = $folder . $filePhoto1;
        $copy1 = copy($_FILES['photo1']['tmp_name'], $fileName1);

        if (!$copy1) {
            echo "<p>Technique Photo1 cannot upload</p>";
            exit();
        }
    } else {

        $fileName1 = $_POST['existingPhoto1'];
    }


    if ($_FILES['photo2']['name']) {
        $filePhoto2 = $_FILES['photo2']['name'];
        $fileName2 = $folder . $filePhoto2;
        $copy2 = copy($_FILES['photo2']['tmp_name'], $fileName2);

        if (!$copy2) {
            echo "<p>Technique Photo2 cannot upload</p>";
            exit();
        }
    } else {

        $fileName2 = $_POST['existingPhoto2'];
    }

    // Update query
    $updateTechnique = "update technique 
                        set techName = '$tName',
                            techDesc = '$tDesc',
                            techImg1 = '$fileName1',
                            techImg2 = '$fileName2',
                            mediaID = '$med'
                        where techID = '$tID'";

    $result = mysqli_query($con, $updateTechnique);

    if ($result) {
        echo "<script>alert('Successfully Updated!')</script>";
        echo "<script>window.location='technique.php'</script>";
    } else {
        echo "<script>alert('Update Failed!')</script>";
        echo "<script>window.location='technique.php'</script>";
    }
}


$tID = $_GET['tID'];
$tquery = "select * from technique where techID = $tID";
$result = mysqli_query($con, $tquery);
$arr = mysqli_fetch_array($result);
$mediaID = $arr['mediaID'];


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Technique Update</title>
</head>
<body>

    <!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php">Campaign Type</a>
        <a href="social_media.php">Platform</a>
        <a href="technique.php" class="active">Technique</a>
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

<div class="tech-update-body">
<div class="tech-update-container">
<form class="tech-form" action="technique_Update.php" method="POST" enctype="multipart/form-data">
    <h2>Technique Update Entry Form:</h2>
    
   
        <div class="tech-update-form">
            <label>Technique Name</label>    
            
                <input type="text" name="txtTName" value="<?php echo $arr['techName']?>" required>
        </div>

        <div class="tech-update-form">
            <label>Description</label>    
            
                <input type="text" name="txtTDesc" value="<?php echo $arr['techDesc']?>" required>
        </div>

        <div class="tech-update-form">
            <label>Media</label>
                  <?php

                $mediashow = "select * from social_media where SocialMediaID = $mediaID";
                $mData = mysqli_query($con, $mediashow);
                $mresult = mysqli_fetch_array($mData);
                $mName = $mresult['SocialMediaName'];
                ?>
                <select name="cobM">
                    <option value="<?php echo $arr['mediaID']?>"><?php echo $mName; ?></option>
                    <?php
             
                    $mediaquery = "select * from social_media";
                    $result = mysqli_query($con, $mediaquery);
                    $count = mysqli_num_rows($result);

                    for ($i = 0; $i < $count; $i++) {
                        $arr1 = mysqli_fetch_array($result);
                        $mName = $arr1['SocialMediaName'];
                        $mediaId = $arr1['SocialMediaID'];
                        echo "<option value='$mediaId'>$mName</option>";
                    }
                    ?>
                </select>
            </div>
 
        <div class="tech-update-form">
            <label class="tech-update-p1">Photo1</label>
          
                <input type="file" name="photo1" accept="image/*" onchange="loadFile1(event)">
                <input type="hidden" name="existingPhoto1" value="<?php echo $arr['techImg1'] ?>">
                <div class="tech-updateimg"><img id="output1" src="<?php echo $arr['techImg1'] ?>"/></div>
                <script>
                    var loadFile1 = function(event) {
                        var image = document.getElementById('output1');
                        image.src = URL.createObjectURL(event.target.files[0]);
                    };
                </script>

                </div>
            


                 <div class="tech-update-form">
                     <label class="tech-update-p1">Photo2</label>
          
       
                <input type="file" name="photo2" accept="image/*" onchange="loadFile2(event)">
                <input type="hidden" name="existingPhoto2" value="<?php echo $arr['techImg2'] ?>">
                <div class="tech-updateimg"><img id="output2"s src="<?php echo $arr['techImg2'] ?>"/></div>
                <script>
                    var loadFile2 = function(event) {
                        var image = document.getElementById('output2');
                        image.src = URL.createObjectURL(event.target.files[0]);
                    };
                </script>
            </div>


        
            

                <input type="hidden" name="tID" value="<?php echo $arr['techID']?>">
                <div class="techUpdate-btn">
                    <input type="submit" name="btnUpdate" value="Update">
                    </div>
            
        
</form>
<a href="technique.php" class="tech-back-link">Back</a>

</div>


<script type="text/javascript">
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
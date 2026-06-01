<?php
session_start();
include("connection.php");


if (isset($_POST['btnUpdate'])) {

    $cName = $_POST['txtcName'];
    $status = $_POST['txtcStatus'];
    $desc = $_POST['txtcDesc'];
    $startDate = $_POST['txtStartDate'];
    $budget = $_POST['txtcBudget'];
    $endDate = $_POST['txtEndDate'];
    $aim = $_POST['txtcAim'];
    $vision = $_POST['txtVision'];
    $cMap = $_POST['txtCampaignMap'];
    $cam = $_POST['cobC'];
    $med = $_POST['cobM'];
    $campaignID = $_POST['campaignID'];

    $folder = "img/campaign/";

   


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


    if ($_FILES['photo3']['name']) {
        $filePhoto3 = $_FILES['photo3']['name'];
        $fileName3 = $folder . $filePhoto3;
        $copy3 = copy($_FILES['photo3']['tmp_name'], $fileName3);

        if (!$copy3) {
            echo "<p>Technique Photo3 cannot upload</p>";
            exit();
        }
    } else {

        $fileName3 = $_POST['existingPhoto3'];
    }

    // Update query
    $updateCampaign = "update campaign 
                        set campaignName = '$cName',
                            status = '$status',
                            description = '$desc',
                            campaignPhoto1 = '$fileName1',
                            campaignPhoto2 = '$fileName2',
                            campaignPhoto3 = '$fileName3',
                            startDate = '$startDate',
                            endDate = '$endDate',
                            budget = $budget,
                            aim = '$aim',
                            vision = '$vision',
                            campaignMap = '$cMap',
                            campaignTypeID = '$cam',
                            mediaID = '$med'
                        where campaignID = '$campaignID'";

    $result = mysqli_query($con, $updateCampaign);

    if ($result) {
        echo "<script>alert('Successfully Updated!')</script>";
        echo "<script>window.location='campaign.php'</script>";
    } else {
        echo "<script>alert('Update Failed!')</script>";
        echo "<script>window.location='campaign.php'</script>";
    }
}


$campaignID = $_GET['campID'];

$cquery = "select * from campaign where campaignID = $campaignID";
$result = mysqli_query($con, $cquery);
$arr = mysqli_fetch_array($result);

$campTypeID = $arr['campaignTypeID'];
$mediaID = $arr['mediaID'];



?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campaign Update Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>

<!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php" class="active">Campaign</a>
        <a href="campaigntype.php">Campaign Type</a>
        <a href="social_media.php">Platform</a>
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

<div class="campaign-update-container">
    <h2 class="campaign-update-title">Campaign Update Entry Form:</h2>
<form action="campaignUpdate.php" method="POST" enctype="multipart/form-data">
    


    <div class="campaign-u-div">
        <div class="c-update-form">
            <label>Campaign Name</label>    
            
                <input type="text" name="txtcName" value="<?php echo $arr['campaignName']?>" required>
            
        </div>

        <div class="c-update-form">
            <label>Description</label>    
            
                <input type="text" name="txtcDesc" value="<?php echo $arr['description']?>" required>
            
        </div>

        <div class="c-update-form">
            <label>Budget</label>    
            
                <input type="text" name="txtcBudget" value="<?php echo $arr['budget']?>" required>
            
        </div>
    </div>

    <div class="campaign-u-div">
        <div class="c-update-form">
            <label>StartDate</label>    
                <input type="text" name="txtStartDate" value="<?php echo $arr['startDate']?>" required>

        </div>

        <div class="c-update-form">
            <label>EndDate</label>    
                <input type="text" name="txtEndDate" value="<?php echo $arr['endDate']?>" required>

        </div>
        <div class="c-update-form">
            <label>Aim</label>    
                <input type="text" name="txtcAim" value="<?php echo $arr['aim']?>" required>

        </div>
    </div>


    <div class="campaign-u-div">

        <div class="c-update-form">
            <label>Vision</label>    
                <input type="text" name="txtVision" value="<?php echo $arr['vision']?>" required>
        </div>

        <div class="c-update-form">
            <label>Status</label>
                <input type="text" name="txtcStatus" value="<?php echo $arr['status']?>" required>
        </div>

        <div class="c-update-form">
            <label>Campaign Map</label>
                <textarea type="text" name="txtCampaignMap"><?php echo $arr['campaignMap']?></textarea>

        </div>
    </div>

        
            


    <div class="c-update-file-btn" >
        <div class="c-update-photo c-update-form">
            <label>Photo1</label>
                <input type="file" name="photo1" accept="image/*" onchange="loadFile1(event)">
                <input type="hidden" name="existingPhoto1" value="<?php echo $arr['campaignPhoto1'] ?>">
                <p><img id="output1" src="<?php echo $arr['campaignPhoto1'] ?>"/></p>
                <script>
                    var loadFile1 = function(event) {
                        var image = document.getElementById('output1');
                        image.src = URL.createObjectURL(event.target.files[0]);
                    };
                </script>
        </div>

        <div class="c-update-photo c-update-form">
            <label>Photo2</label>

                <input type="file" name="photo2" accept="image/*" onchange="loadFile2(event)">
                <input type="hidden" name="existingPhoto2" value="<?php echo $arr['campaignPhoto2'] ?>">
                <p><img id="output2" src="<?php echo $arr['campaignPhoto2'] ?>"/></p>
                <script>
                    var loadFile2 = function(event) {
                        var image = document.getElementById('output2');
                        image.src = URL.createObjectURL(event.target.files[0]);
                    };
                </script>
            </div>

        <div class="c-update-photo c-update-form">            
            <label>Photo3</label>

                <input type="file" name="photo3" accept="image/*" onchange="loadFile3(event)">
                <input type="hidden" name="existingPhoto3" value="<?php echo $arr['campaignPhoto3'] ?>">
                <p><img id="output3" src="<?php echo $arr['campaignPhoto3'] ?>"/></p>
                <script>
                    var loadFile3 = function(event) {
                        var image = document.getElementById('output3');
                        image.src = URL.createObjectURL(event.target.files[0]);
                    };
                </script>

        </div>
    </div>


            <div class="campaign-u-div" id="cu-choose-div">
                <div class="c-update-form cu-choose-form">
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
        


        <div class="c-update-form cu-choose-form">
            <label>CampTypeID</label>

                <?php

                $camptshow = "select * from campaigntype where campaignTypeID = $campTypeID";
                $cData = mysqli_query($con, $camptshow);
                $cresult = mysqli_fetch_array($cData);
                $cName = $cresult['campaignTypeName'];
                ?>
                <select name="cobC">
                    <option value="<?php echo $arr['campaignTypeID']?>"><?php echo $cName; ?></option>
                    <?php
             
                    $cquery = "select * from campaigntype";
                    $result = mysqli_query($con, $cquery);
                    $count = mysqli_num_rows($result);

                    for ($i = 0; $i < $count; $i++) {
                        $arr1 = mysqli_fetch_array($result);
                        $cName = $arr1['campaignTypeName'];
                        $campTypeID = $arr1['campaignTypeID'];
                        echo "<option value='$campTypeID'>$cName</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

                <input type="hidden" name="campaignID" value="<?php echo $arr['campaignID']?>">
                <input class="c-updatebtn" type="submit" name="btnUpdate" value="Update">

                <a class="cu-backbtn" href="campaign.php">Back</a>

</form>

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
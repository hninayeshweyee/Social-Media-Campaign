<?php

session_start();
include("connection.php");
if(!isset($_SESSION['aID']))
    {
        echo "<script>window.alert('Please Login.')</script>";
        echo "<script>window.location='adminLogin.php'</script>";
    }

            $fName= $_SESSION['fName'];
            $sName= $_SESSION['sName'];


if(isset($_POST['btnSave']))
{
    $mName=$_POST['txtsmediaName'];
    $mLink=$_POST['txtsmediaLink'];
    $about=$_POST['txtabout'];
    
    //Photo upload
    $filePhoto=$_FILES['txtsmediaImage']['name'];
    $folder="img/socialMedia/";
    $fileName=$folder.'_'.$filePhoto;
    $copy=copy($_FILES['txtsmediaImage']['tmp_name'], $fileName);

    if (!$copy)
    {
        echo "<p> Social Media Photo cannot upload</p>";
        exit();
    }

    $checkName = "select * from social_media where SocialMediaName = '$mName'";
    $result=mysqli_query($con,$checkName);
    $count = mysqli_num_rows($result);

    if ($count>0) {
        // code...
       echo "<script>window.alert('Social media name already exist!')</script>";
        echo "<script>window.location='social_media.php'</script>";
    }else{

    //data insert
    $socialMediaQuery= "insert into social_media (SocialMediaName,SocialMediaLink,about,SocialMediaImage)
    values ('$mName', '$mLink', '$about' ,'$fileName')";

    $result=mysqli_query($con,$socialMediaQuery);
    if($result)
    {
        echo "<script>window.alert('Social media Data Successful!')</script>";
        echo "<script>window.location='social_media.php'</script>";
    }
    else
    {
        echo "<script>window.alert('Social media data insert unsuccessful!')</script>";
        echo "<script>window.location='social_media.php'</script>";
    }

    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Media</title>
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
    <div class="social-media-container">
    <h2 class="social-media-title">Social Media Entry Form</h2>

    <form  class="social_media-allform" action="social_media.php" method="POST" enctype="multipart/form-data">
        
        <div class="social-media-div">
        <div class="social-media-form">
        <label>Social Media Name</label>
        <input type="text" name="txtsmediaName" placeholder="Enter Social Media Name" required>
        </div>

        <div class="social-media-form">
        <label>Social Media Link</label>
        <input type="text" name="txtsmediaLink" placeholder="Enter Social Media Link" required>
        </div>

        <div class="social-media-form">
        <label>About</label>
        <input type="text" name="txtabout" placeholder="Enter About" required>
        </div>

        <div class="social-media-form">
        <label>Social Media Image</label>
        <input type="file" name="txtsmediaImage" required>
        </div>
        </div>
        <input class="sm-Savebtn" type="submit" name="btnSave" value="Save">
        
    </form>
    </div>


<div class="sm-fieldset">
    <h2 class="sm-title">Social Media List</h2>
    <fieldset>
        <form class="sm-form" action="social_media.php" method="POST">
            <table class="social-media-table">
                <tr class="form-title">
                    <th>Media ID</th>
                    <th>Media Name</th>
                    <th>Media  Link</th>
                    <th>Media Image</th>
                    <th>About</th>
                    <th>Action</th>
                    
                </tr>

                <?php

                   $showMediaQuery= "select * from social_media";
                   $result=mysqli_query($con,$showMediaQuery);
                   $count=mysqli_num_rows($result);

                   for($i=0; $i<$count; $i++)
                   {
                        $arr=mysqli_fetch_array($result);
                        $mID=$arr['SocialMediaID'];
                        $mName=$arr['SocialMediaName'];
                        $mLink=$arr['SocialMediaLink'];
                        $about=$arr['about'];
                        $mImage=$arr['SocialMediaImage'];
                        
                        


                        echo "<tr>";
                        echo "<td>$mID</td>
                        <td>$mName</td>
                        <td>$mLink</td>
                        <td><img src='$mImage' width='80px' height='80px'</td>
                        <td>$about</td>
                        

                        <td>
                        <a href='social_media_Update.php?smID=$mID'> Edit </a>
                        <a href='social_media_Delete.php?smID=$mID'> Delete </a>
                        </td>
                        ";

                        echo "</tr>";
                   }
                ?>
            </table>
        </form>
    </fieldset>

    </div>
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
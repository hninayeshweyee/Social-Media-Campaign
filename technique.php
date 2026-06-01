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
    $TName=$_POST['txtTechName'];
   
    $TDesc=$_POST['txtTechDesc'];

    $medID= $_POST['mediaID'];
    
    //photo1 upload
    $filePhoto1=$_FILES['txtTechImage1']['name'];
    $folder="img/technique/";
    $fileName1=$folder.'_'.$filePhoto1;
    $copy1=copy($_FILES['txtTechImage1']['tmp_name'], $fileName1);

    if (!$copy1)
    {
        echo "<p>Media Photo cannot upload</p>";
        exit();
    }

    //photo2 upload
    $filePhoto2=$_FILES['txtTechImage2']['name'];
    $folder="img/technique/";
    $fileName2=$folder.'_'.$filePhoto2;
    $copy2=copy($_FILES['txtTechImage2']['tmp_name'], $fileName2);

    if (!$copy2)
    {
        echo "<p>Media Photo cannot upload</p>";
        exit();
    }

    $checkName = "select * from technique where techName = '$TName'";
    $result1=mysqli_query($con,$checkName);
    $count = mysqli_num_rows($result1);

    if ($count>0) {
        // code...
       echo "<script>window.alert('Technique name already exist!')</script>";
        echo "<script>window.location='technique.php'</script>";
    }else{

    //data insert
    $query= "insert into technique (techName,techDesc,mediaID,techImg1,techImg2)
    values ('$TName', '$TDesc',$medID,'$fileName1', '$fileName2')";

    $result=mysqli_query($con,$query);
    if($result)
    {
        echo "<script>window.alert('technique Data Successful!')</script>";
        echo "<script>window.location='technique.php'</script>";
    }
    else
    {
        echo "<script>window.alert('Technique Data insert Unsuccessful!')</script>";
        echo "<script>window.location='technique.php'</script>";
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
    <title>Technique</title>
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
<div class="technique-container">
    <h2 class="technique-title">Technique Entry Form</h2>

    <form class="technique-allform" action="technique.php" method="POST" enctype="multipart/form-data">

        <div class="technique-div">
        <div class="technique-form">
        <label>Technique Name</label>
        <input type="text" name="txtTechName" placeholder="Enter Technique Name" required>
    </div>

        <div class="technique-form">
        <label>Technique Description</label>
        <input type="text" name="txtTechDesc" placeholder="Enter Technique Description" required>
    </div>

    <div class="technique-form">
        <label>Choose Media Name</label>
       
       <select name = "mediaID">

        <option>
            
            Select Media Name
        </option>
        <?php
            $showquery= "select * from social_media";
                   $result1=mysqli_query($con,$showquery);
                   $count=mysqli_num_rows($result1);

                   for($i=0; $i<$count; $i++)
                   {
                        $arr=mysqli_fetch_array($result1);
                        $mID=$arr['SocialMediaID'];
                        $mName=$arr['SocialMediaName'];
                        echo "<option value='$mID'>$mName</option>";
                    }
        ?>

       </select>
   </div>

        
   </div>

   <div class="file-btn">

       <div class="technique-form" id="technique-form">

        <label>Choose Image1</label>
        <input type="file" name="txtTechImage1">
    </div>

        <div class="technique-form" id="technique-form">
        <label>Choose Image2</label>
        <input type="file" name="txtTechImage2">
    </div>

    

    </div>
    
    <input class="tech-Savebtn" type="submit" name="btnSave" value="Save">
    

    </div>

        
        

        
    </form>


    </div>

    <div class="tech-fieldset">

    <h2 class="tech-title">Technique List</h2>
    <fieldset>
        <form class="tech-form" action="technique.php" method="POST">
            <table class="technique-table">
                <tr>
                    <th>Technique ID</th>
                    <th>Technique Name</th>
                    <th>Technique Description</th>
                    <th>MediaID</th>
                    <th>Technique Image1</th>
                    <th>Technique Image2</th>
                    <th>Action</th>
                </tr>

                <?php

                   $showquery= "select * from technique";
                   $result1=mysqli_query($con,$showquery);
                   $count=mysqli_num_rows($result1);

                   for($i=0; $i<$count; $i++)
                   {
                        $arr=mysqli_fetch_array($result1);
                        $tID=$arr['techID'];
                        $tName=$arr['techName'];
                        $tDesc=$arr['techDesc'];
                        $tImg1=$arr['techImg1'];
                        $tImg2=$arr['techImg2'];
                       $mId=$arr['mediaID'];
                        


                        echo "<tr>";
                        echo "<td>$tID</td>
                        <td>$tName</td>
                        <td>$tDesc</td>
                        <td>$mId</td>
                        <td><img src='$tImg1' width='120px' height='90px'</td>
                        <td><img src='$tImg2' width='120px' height='90px'</td>
                        
                        

                        <td>
                        <a href='technique_Update.php?tID=$tID'> Edit </a>
                        <a href='technique_Delete.php?tID=$tID'> Delete </a>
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
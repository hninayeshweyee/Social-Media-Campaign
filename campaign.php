<?php

session_start();
include("connection.php");


if(isset($_POST['btnSave']))
{
    $cName=$_POST['txtcName'];
    $cDesc=$_POST['txtcDesc'];
    $startDate=$_POST['txtstartDate'];
    $endDate=$_POST['txtendDate'];
    $budget=$_POST['txtcBudget'];
    $goals=$_POST['txtcAim'];
    $vision=$_POST['txtVision'];
    $Status=$_POST['txtcStatus'];
    $cMap= $_POST['txtcMap'];
    $camptID= $_POST['campTypeID'];
    $medID= $_POST['mediaID'];

    
    
    //photo1 upload
    $filePhoto1=$_FILES['txtcImg1']['name'];
    $folder1="img/campaign/";
    $fileName1=$folder1.'_'.$filePhoto1;
    $copy1=copy($_FILES['txtcImg1']['tmp_name'], $fileName1);

    if (!$copy1)
    {
        echo "<p>Campiagn Photo cannot upload</p>";
        exit();
    }

    //photo1 upload
    $filePhoto2=$_FILES['txtcImg2']['name'];
    $folder2="img/campaign/";
    $fileName2=$folder2.'_'.$filePhoto2;
    $copy2=copy($_FILES['txtcImg2']['tmp_name'], $fileName2);

    if (!$copy2)
    {
        echo "<p>Campaign Photo cannot upload</p>";
        exit();
    }


    //photo1 upload
    $filePhoto3=$_FILES['txtcImg3']['name'];
    $folder3="img/campaign/";
    $fileName3=$folder3.'_'.$filePhoto3;
    $copy3=copy($_FILES['txtcImg3']['tmp_name'], $fileName3);

    if (!$copy3)
    {
        echo "<p>Media Photo cannot upload</p>";
        exit();
    }

    $checkName = "select * from campaign where campaignName = '$cName'";
    $result1=mysqli_query($con,$checkName);
    $count = mysqli_num_rows($result1);

    if ($count>0) {
        // code...
       echo "<script>window.alert('campaign name already exist!')</script>";
        echo "<script>window.location='campaign.php'</script>";
    }else{

    //data insert
    $query= "insert into campaign (campaignName,description,startDate,endDate,budget,aim,vision,status,campaignMap,campaignPhoto1,campaignPhoto2,campaignPhoto3,mediaID,campaignTypeID)
    values ('$cName', '$cDesc', '$startDate','$endDate',$budget,'$goals','$vision','$Status','$cMap','$fileName1','$fileName2','$fileName3',$medID,$camptID)";

    $result=mysqli_query($con,$query);

   
    if($result)
    {
        echo "<script>window.alert('Campaign Data Successful!')</script>";
        echo "<script>window.location='campaign.php'</script>";
    }
    else
    {
        echo "<script>window.alert('Campaign Data insert Unsuccessful!')</script>";
        echo "<script>window.location='campaign.php'</script>";
    }

}
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Campaign</title>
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

<div class="campaign-container">
    <h2 class="campaign-title">Campaign Entry Form</h1>
    
    <form class="campaign-allform" action="campaign.php" method="POST" enctype="multipart/form-data">
        <div class="campaign-div">
            <div class="campaign-form">
                <label>Campaign Name</label>
                <input type="text" name="txtcName"placeholder="Enter Campaign Name" require><br>
            </div> 
        
            <div class="campaign-form">
                <label>Description</label>
                <input type="text" name="txtcDesc" placeholder="Enter Campaign Description" required><br>
            </div>
            <div class="campaign-form">
                <label> Budget</label>
                <input type="text" name="txtcBudget" placeholder="Enter budget" required><br>
            </div>
        </div>

        <div class="campaign-div">

            <div class="campaign-form">
                <label>Start Date</label>
                <input type="text" name="txtstartDate" placeholder="Enter Start Date" required><br>
            </div>
            <div class="campaign-form">
                <label>End Date</label>
                <input type="text" name="txtendDate" placeholder="  Enter End Date" required><br>
            </div>
            <div class="campaign-form">
                <label> Aim</label>
                <input type="text" name="txtcAim" placeholder="Enter Aim" required><br>
            </div>

        </div>
          


        <div class="campaign-div">
            <div class="campaign-form">
                <label>Vision</label>
                <input type="text" name="txtVision" placeholder="Enter Vision" required><br>
            </div>


            <div class="campaign-form">
                <label>Enter status</label>
                <input type="text" name="txtcStatus" placeholder ="Enter Status" required><br>
            </div>

            <div class="campaign-form">
                <label>Campaign Map</label>
                <input type="text" name="txtcMap" placeholder="Enter Campaign Map" required><br>
            </div>
        </div>



        <div class="c-file-btn" >
            <div class="campaign-form campaign-choose-form">
                <label>Campaign Image1</label>
                <input type="file" name="txtcImg1" required>
            </div>

            <div class="campaign-form campaign-choose-form">
                <label>Campaign Image2</label>
                <input type="file" name="txtcImg2" required>
            </div>

            <div class="campaign-form">
                <label>Campaign Image3</label>
                <input type="file" name="txtcImg3" required>
            </div>
        </div>

        <div class="campaign-div" id="c-choose-div">

            <div class="campaign-form campaign-choose-form" >
                <label>Choose Campaign Type Name</label>
                <select name = "campTypeID">

                <option>
                    
                    Select Campaign Type Name
                </option>

            
                <?php
                    $showquery= "select * from campaigntype";
                    $result1=mysqli_query($con,$showquery);
                    $count=mysqli_num_rows($result1);
                    for($i=0; $i<$count; $i++)
                    {
                        $arr=mysqli_fetch_array($result1);
                        $camptID=$arr['campaignTypeID'];
                        $camptName=$arr['campaignTypeName'];
                        echo "<option value='$camptID'>$camptName</option>";
                    }
                ?>
                </select>
            </div>


            <div class="campaign-form">
                <label>Choose Media Name</label>
       
                <select name = "mediaID">

                <option> Select Media Name </option>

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

        

        <input class="campaign-Savebtn" type="submit" name="btnSave" value="Save">
    
    </form>



 <div class="camp-fieldset">
    <h2 class="camp-title">Campaign List</h2>
    <fieldset>
        <form class="camp-form" action="campaign.php" method="POST">
            <table class="camp-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Budget</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Aim</th>
                    <th>Vision</th>
                    <th>Status</th>
                    <th>Type ID</th>
                    <th>MediaID</th>
                    <th>Image1</th>
                    <th>Image2</th>
                    <th>Image3</th>
                    <th>Map</th>
                    <th>Action</th>
                
                </tr>

                <?php

                   $showquery= "select * from campaign";
                   $result1=mysqli_query($con,$showquery);
                   $count=mysqli_num_rows($result1);

                   for($i=0; $i<$count; $i++)
                   {
                        $arr=mysqli_fetch_array($result1);
                        $campID=$arr['campaignID'];
                        $campName=$arr['campaignName'];
                        $campDesc= $arr['description'];
                        $budget= $arr['budget'];
                        $startDate= $arr['startDate'];
                        $endDate= $arr['endDate'];
                        $aim=$arr['aim'];
                        $vision= $arr['vision'];
                        $status= $arr['status'];
                        $camptID= $arr['campaignTypeID'];
                        $mediaID= $arr['mediaID'];
                        $campImg1= $arr['campaignPhoto1'];
                        $campImg2= $arr['campaignPhoto2'];
                        $campImg3= $arr['campaignPhoto3'];
                        $cMap=$arr['campaignMap'];
                        
                        


                        echo "<tr>";
                        echo "<td>$campID</td>
                        <td>$campName</td>
                        <td>$campDesc</td>
                        <td>$budget</td>
                        <td>$startDate</td>
                        <td>$endDate</td>
                        <td>$aim</td>
                        <td>$vision</td>
                        <td>$status</td>
                        <td>$camptID</td>
                        <td>$mediaID</td>
                        <td class='cam-img'><img src='$campImg1' width='70px' height='50px'</td>
                        <td class='cam-img'><img src='$campImg2' width='70px' height='50px'</td>
                        <td class='cam-img'><img src='$campImg3' width='70px' height='50px'</td>
                        <td class='map'>$cMap</td>
                        

                        <td>
                        <a href='campaignUpdate.php?campID=$campID'> Edit </a>
                        <a href='campaignDelete.php?campID=$campID'> Delete </a>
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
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
    $camptName=$_POST['txtcampTypeName'];
    $checkcamptName="select * from campaigntype where campaignTypeName='$camptName'";
    $result=mysqli_query($con,$checkcamptName);
    $count=mysqli_num_rows($result);

    if($count>0)
    {
        echo "<script>window.alert('Campaign type data already exist!.')</script>";
        echo "<script>window.location='campaigntype.php'</script>";
    }else{
        $query="insert into campaigntype(campaignTypeName) values ('$camptName')";
        $result=mysqli_query($con,$query);

        if($result)
        {
            echo "<script>window.alert('Campaign type data setup successful!.')</script>";
            echo "<script>window.location='campaigntype.php'</script>";
        }else{
            echo "<script>window.alert('Campaign type data setup fail!.')</script>";
            echo "<script>window.location='campaigntype.php'</script>";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Campaign</title>
    <title>Campaign Type</title>
</head>
<body>

    


 <!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php" class="active">Campaign Type</a>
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
<div class="campaigntype-body">
    <div class="campaigntype-container">
        <div class="entry-img"><h2>Campign Type Entry</h2>
        </div>

        <div class="campaigntype-form">
            <form action="campaignType.php" method="POST">
                <label>Campaign Type Name</label>
                <input type="text" class="ct-name" name="txtcampTypeName" placeholder="Enter Campaign Type Name" required><br>
                <input class="campT-btn-Save" type="submit" name="btnSave" value="Save">
            </form>

        </div>


        <div class="campaigntype-tbl">
            <fieldset>
        
                <h2>Campaign Type Listing</h2>

                <table class="ct-table-data">
            
                    <tr>
                        <th>Campaing Type ID</th>
                        <th>Campaing Type Name</th>
                        <th>Action</th>
                    </tr>
            
                <?php
                    $camptypeSelect = "select * from campaigntype";
    
                    $result = mysqli_query($con,$camptypeSelect);
    
                    $count = mysqli_num_rows($result);

                    for($i=0; $i<$count; $i++){
                
                    $arr = mysqli_fetch_array ($result);
                    $camptID = $arr['campaignTypeID'];
                    $camptName = $arr['campaignTypeName'];

                    echo "<tr>";
                    echo "<td>$camptID</td>";
                    echo "<td>$camptName</td>";
    
                    echo"<td>
                    <a href='campaignTypeUpdate.php?camptID=$camptID' class= 'ct-edit'> Edit </a>
                    <a href='campaignTypeDelete.php?camptID=$camptID' class='ct-delete'>Delete</a>
                    </td>
                    ";
                    echo "</tr>";

                    }
                ?>

                </table>
            </fieldset>
        </div>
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
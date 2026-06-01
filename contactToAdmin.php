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


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Contact To Admin</title>
</head>
<body>



<!-- admin nav -->
    <div class="admin-nav" id="my-admin-nav">
        <h2>SMC</h2>
        <a href="adminDashboard.php">Dashboard</a>
        <a href="campaign.php">Campaign</a>
        <a href="campaigntype.php">Campaign Type</a>
        <a href="social_media.php">Platform</a>
        <a href="technique.php">Technique</a>
        <a href="contactToAdmin.php" class="active">InBox</a>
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
<div class='message-box-title'>Admin Inbox</div>
    <div class='inBox-container'>
        <div class='inBox-div'>
            <div class='user-message'>ContactID</div>
            <div class='user-message'>FullName</div>
            <div class='user-message'>User Email</div>
            <div class='messagefromuser'>Message</div>
            <div class='user-message'>Action</div>
        </div>

 <?php
                    $showquery= "select * from contact_tbl";
                    $result1=mysqli_query($con,$showquery);
                    $count=mysqli_num_rows($result1);
                    for($i=0; $i<$count; $i++)
                    {
                        $arr=mysqli_fetch_array($result1);
                        $contactID=$arr['contactID'];
                        $fName=$arr['fullName'];
                        $email=$arr['email'];
                        $message=$arr['message'];


                       
                        echo "
                       
                        <div class='inBox-div'>
                        <div class='user-message'>$contactID</div>
                        <div class='user-message'>$fName</div>
                        <div class='user-message'>$email</div>
                        <div class='messagefromuser'>$message</div>
                        <div class='user-message'><a href='contactDelete.php?contactID=$contactID'><i class='fa-regular fa-circle-xmark'></i></a></div>
                        </div>
                      
                        ";

                       
                    }
                ?>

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
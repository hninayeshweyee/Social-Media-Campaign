<?php
    session_start();
    include("connection.php");

    if (isset($_POST['btnlogin']))
    {
        $Email=$_POST['txtEmail'];
        $Pass=$_POST['txtPassword'];

        $query= "select * from admin where adminEmail='$Email' and adminPassword='$Pass'";
        $result=mysqli_query($con,$query);
        $count=mysqli_num_rows($result);

        if ($count>0)
        {

            $arr= mysqli_fetch_array($result);
            $ID= $arr['adminID'];//database column name
            $fName= $arr['adminFirstName'];
            $sName= $arr['adminSurname'];

            $_SESSION['aID']=$ID; //aID ka as you like
            $_SESSION['fName']=$fName;
            $_SESSION['sName']=$sName;

            echo "<script>window.alert('login success.')</script>";
            echo "<script>window.location='adminDashboard.php'</script>"; 
        }
        else
        {
            echo "<script>window.alert('login fail.')</script>";
            echo "<script>window.location='adminLogin.php'</script>";
        }
    }

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    

    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <title>Admin Login</title>
    </head>
    <body>
        
        <div class="body-con">
            <div class="container">
        <!--admin login-->
        <form action="adminLogin.php" class="admin-form" method="POST">
            <h2>Admin Login</h2> 

            <div class="form-input">
                <label>Email </label>
                <input type="text" name="txtEmail" placeholder="Enter your Email."required>
            </div>

            <div class="form-password">
                
                    <label>Password</label>
                    <div class="check-pass">
                    <input type="password" name="txtPassword"id="myInput3" placeholder="Enter your Password.">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction3()"></i> 
                </div>
                </div>

                
            

            <div class="form-btn">
            <input type="submit" name="btnlogin" value="Login">
            </div>

            <div class="login-link"> 
                <p>Not have an account? </p><a href="adminRegistration.php"> Sign Up Now</a>
            </div>

        </div>


        <script type="text/javascript">
            
            function myFunction3()
            {
                var x = document.getElementById("myInput3");
                if (x.type === "password")
                {
                    x.type = "text";
                }
                else
                {
                    x.type ="password";
                }
            }

        </script>
        </form>
    </div>
</div>

    </body>
</html>
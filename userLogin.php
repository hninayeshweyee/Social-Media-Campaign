<?php
    session_start();
    include("connection.php");

    if (isset($_POST['btnlogin']))
    {
        $Email=$_POST['txtEmail'];
        $Pass=$_POST['txtPassword'];

        $query= "select * from user where Email='$Email'";
        $result=mysqli_query($con,$query);
        $count=mysqli_num_rows($result);

        if ($count==0)
        {
            echo "<script>window.alert('Please Register and try again.')</script>";
           
        }

        else
        {
            $arr= mysqli_fetch_array($result);
            $hash_pass=$arr['userPassword'];

            if (password_verify($Pass, $hash_pass))
            {      
                  $ID= $arr['userID'];
                  $FirstName= $arr['userFirstName'];
                  $Surname= $arr['userSurname'];


                  $_SESSION['uID']=$ID;
                  $_SESSION['fName']=$FirstName;
                  $_SESSION['sName']=$Surname;

                echo "<script>window.alert('login success.')</script>";
                 echo "<script>window.location='index.php'</script>"; 
            }
            else
            {

                if(isset($_SESSION['LoginError']))
                {
                    $counterror=$_SESSION['LoginError'];
                    if($counterror==1)
                    {
                        echo "<script>window.alert('Login Failed Attempt One.')</script>";
                        $_SESSION['LoginError']=2;
                    }
                    else if($counterror==2)
                    {
                        echo "<script>window.alert('Login Failed Attempt Two.')</script>";
                        $_SESSION['LoginError']=3;
                    }
                    else if($counterror==3)
                    {
                        echo "<script>window.alert('Login Failed Attempt Three.')</script>";
                         echo "<script>window.location='Timer.php'</script>";
                        
                    }
                }
                else
                {
                     echo "<script>window.alert('Login Failed')</script>";
                     $_SESSION['LoginError']=1;
                }
            }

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
        <title>User Login In</title>
    </head>
    <body>
        
        <div class="ulogin-body-con">
            <div class="ulogin-container">
        <!--user login-->
        <form action="userLogin.php" class="user-form" method="POST" onsubmit="return validateForm()">
            <h2>Login Form..........</h2> 

            <div class="ulogin-form-input">
                <label>Email </label>
                <div class="email-icon">
                <input type="text" name="txtEmail" placeholder="Enter your Email"required>
                <i class="fa-regular fa-envelope"></i>
                </div>
            </div>

            <div class="ulogin-form-password">
                
                    <label>Password</label>
                    <div class="u-check-pass">
                    <input type="password" name="txtPassword"id="myInput3" placeholder="Enter your Password">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction3()"></i> 
                </div>
                </div>
                
            <div class="g-recaptcha" name="g-recaptcha-response" data-sitekey="6LczUwoqAAAAAPNEp6Z_C28QxAdO4yYuyYQ0FQao"></div>

            <div class="ulogin-form-btn">
            <input type="submit" name="btnlogin" value="Login">
            </div>

            <div class="u-login-link"> 
                <p>Not have an account? </p><a href="userRegistration.php"> Sign Up Now</a>
            </div>

        </div>

        <script src="https://www.google.com/recaptcha/api.js"></script>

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

        function validateForm() {
        var response = grecaptcha.getResponse();
        if (response.length === 0) {
            alert('Please complete the reCAPTCHA validation.');
            return false
        }
        return true;
    }



        </script>
        </form>
    </div>
</div>

    </body>
</html>
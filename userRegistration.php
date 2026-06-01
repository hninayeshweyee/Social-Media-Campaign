<?php

include('connection.php');

if (isset($_POST['btnSignUp'])) {
		// code...
	$fname = $_POST['txtFName'];
	$sname=$_POST['txtSName'];
	$email=$_POST['txtEmail'];
	$address=$_POST['txtAddress'];
	$phonenumber=$_POST['txtPhonenumber'];
	$dateofbirth=$_POST['txtDateofbirth'];
	$gender = $_POST['txtGender'];
	$pass=$_POST['txtuPassword'];
	$cpass=$_POST['txtuCPassword'];


	/*check password*/
    $number= preg_match('@[0-9]@',$pass);
    $uppercase= preg_match('@[A-Z]@',$pass);
    $lowercase= preg_match('@[a-z]@',$pass);
    $specialLetter= preg_match('@[^\w]@',$pass); 


    /*check email*/
    $checkEmail= "select * from user where Email='$email'";
    $result= mysqli_query($con,$checkEmail);
    $count= mysqli_num_rows($result);

    if (strlen($pass)<8 || !$number || !$uppercase || !$lowercase || !$specialLetter)
        {
            echo "<script>window.alert('Password must be at least 8 characters in length and at least one upper, one lower, and one special character.')</script>";
            echo "<script>window.location='userRegistration.php'</script>";
        }
        elseif ($count>0)
        {
            echo "<script>window.alert('Email already exist!')</script>";
            echo "<script>window.location='userRegistration.php'</script>";
        }else{

        	if($pass==$cpass){

        		//hash password
        		$hashpass=password_hash($pass, PASSWORD_DEFAULT);

        		$userTable="insert into user(userFirstName,userSurname,Email,Address,Phonenumber,DateOfBirth,Gender,userPassword)
        		values('$fname','$sname','$email','$address','$phonenumber','$dateofbirth','$gender','$hashpass')";

        		$userResult=mysqli_query($con,$userTable);

        		if($userResult){
        			echo "<script>window.alert('User Register Successfully!')</script>";
            echo "<script>window.location='userLogin.php'</script>";
        		}else{
        			echo "<script>window.alert('User Register fails!')</script>";
            echo "<script>window.location='userRegistration.php'</script>";
        		}

        	}else{
        		echo "<script>window.alert('Passwords are not the same')</script>";
        		echo "<script>window.location='userRegistration.php'</script>";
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
	<title>user Register Form</title>
</head>
<body>

	<div class="u-body-con">
		<div class="u-container">
	
			<form action="userRegistration.php" class="user-form" method="POST">

			<h2>Sign Up..........</h2>

			<div class="u-form">
			<div class="u-form-input">
				<label>First Name :</label>
				<input class="name-form" type="text" name="txtFName" class="admin-name" placeholder="Enter your FirstName" required>
			</div>

			<div class="u-form-input">
				<label>SurName :</label>
				<input class="name-form" type="text" name="txtSName" class="admin-name" placeholder="Enter your SurName."required><br>
			</div>
			</div>


			<div class="u-form">

			<div class="u-form-input">
				<label>Address :</label>
				<input type="text" name="txtAddress" placeholder="Enter your Address"required>
			</div>

			<div class="u-form-input">
				<label>Phone Number :</label>
				<input type="text" name="txtPhonenumber" placeholder="Enter your Phone Number."required>
			</div>
			</div>


			<div class="u-form">
			<div class="u-form-password">
                
                    <label>Password :</label>
                    <div class="u-check-pass">
                    <input type="password" name="txtuPassword"id="myInput1" placeholder="Enter your Password.">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction1()"></i> 
                </div>
                </div>


			<div class="u-form-password">
                
                    <label>Confirm Password :</label>
                    <div class="u-check-pass">
                    <input type="password" name="txtuCPassword"id="myInput2" placeholder="Enter your Password.">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction2()"></i> 
                </div>
                </div>

             </div>


			<div class="u-form">

			<div class="u-form-input">
				<label>Date Of Birth :</label>
				<input type="date" name="txtDateofbirth" placeholder="Enter your Address." required>
			</div>

			<div class="u-form-input">
				<label>Gender :</label>
				<div class="choose-Gender">
				<input type="radio" name="txtGender" value="Male" id="male">
        		<label for="male">Male</label>
				<input type="radio" name="txtGender" value="Female" id="female">
				<label for="female">Female</label>
				<input type="radio" name="txtGender" value="Other" id="other">
				<label for="other">Other</label>
				</div>

			</div>
			</div>

			


             <div class="u-email-form">
			<div class="u-email-input">
				<label>Email </label>
				<input type="text" name="txtEmail" placeholder="Enter your Email."required>
			</div>
			</div>


			<div class="u-form-btn">
				<input type="submit" name="btnSignUp" value="Sign Up">
			</div>

			<div class="u-login-link"><p>Already have an account? </p><a href="userLogin.php"> Sign in</a></div>


		</div>

		<script type="text/javascript">
            
            function myFunction1()
            {
                var x = document.getElementById("myInput1");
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

        <script type="text/javascript">
            
            function myFunction2()
            {
                var x = document.getElementById("myInput2");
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
<?php

include('connection.php');

if (isset($_POST['btnReg'])) {
		// code...
	$fname = $_POST['txtFName'];
	$sname=$_POST['txtSName'];
	$email=$_POST['txtEmail'];
	$phonenumber=$_POST['txtPhonenumber'];
	$address=$_POST['txtAddress'];
	$pass = $_POST['txtPassword'];
	$cpass=$_POST['txtCPassword'];


	/*check password*/
    $num= preg_match('@[0-9]@',$pass);
    $uppercase= preg_match('@[A-Z]@',$pass);
    $lowercase= preg_match('@[a-z]@',$pass);
    $special= preg_match('@[^\w]@',$pass); 


    /*check email*/
    $checkEmail= "select * from admin where adminEmail='$email'";
    $result= mysqli_query($con,$checkEmail);
    $count= mysqli_num_rows($result);

    if (strlen($pass)<8 || !$num || !$uppercase || !$lowercase || !$special)
        {
            echo "<script>window.alert('Password must be at least 8 characters in length and at least one upper, one lower, and one special character.')</script>";
            echo "<script>window.location='adminRegister.php'</script>";
        }
        elseif ($count>0)
        {
            echo "<script>window.alert('Email already exist!')</script>";
            echo "<script>window.location='adminReg.php'</script>";
        }else{

        	if($pass==$cpass){

        		//hash password
        		// $hashpass=password_hash($pass, PASSWORD_DEFAULT);

        		$adminTable="insert into admin(adminFirstName,adminSurname,adminEmail,adminPhonenumber,adminAddress,adminPassword)
        		values('$fname','$sname','$email','$phonenumber','$address','$pass')";

        		$adminResult=mysqli_query($con,$adminTable);

        		if($adminResult){
        			echo "<script>window.alert('Admin Register Successful!')</script>";
            echo "<script>window.location='adminRegistration.php'</script>";
        		}else{
        			echo "<script>window.alert('Admin Register fails!')</script>";
            echo "<script>window.location='adminRegistration.php'</script>";
        		}

        	}else{
        		echo "<script>window.alert('Password not same')</script>";
        		echo "<script>window.location='adminRegistration.php'</script>";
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
	<title>Admin Registration Form</title>
</head>
<body>

	<div class="body-con">
		<div class="container">
	
			<form action="adminRegistration.php" class="admin-form" method="POST">

			<h2>Admin Registration Form</h2>

			<div class="form-input">
				<label>First Name </label>
				<input type="text" name="txtFName" class="admin-name" placeholder="Enter your FirstName" required>
			</div>

			<div class="form-input">
				<label>SurName </label>
				<input type="text" name="txtSName" class="admin-name" placeholder="Enter your SurName."required>
			</div>

			<div class="form-input">
				<label>Email </label>
				<input type="text" name="txtEmail" placeholder="Enter your Email."required>
			</div>

			<div class="form-input">
				<label>Phone Number</label>
				<input type="text" name="txtPhonenumber" placeholder="Enter your Phone Number."required>
			</div>

			<div class="form-input">
				<label>Address</label>
				<input type="text" name="txtAddress" placeholder="Enter your Address." required>
			</div>

			<div class="form-password">
                
                    <label>Password</label>
                    <div class="check-pass">
                    <input type="password" name="txtPassword"id="myInput1" placeholder="Enter your Password.">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction1()"></i> 
                </div>
                </div>


			<div class="form-password">
                
                    <label>Confirm Password</label>
                    <div class="check-pass">
                    <input type="password" name="txtCPassword"id="myInput2" placeholder="Enter your Password.">
                    <i class="fa-regular fa-eye" id="eyeIcon" onclick="myFunction2()"></i> 
                </div>
                </div>

			<div class="form-btn">
				<input type="submit" name="btnReg" value="Register">
			</div>

			<div class="login-link"><p>Already have an account? </p><a href="adminLogin.php">Sign in</a></div>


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
<?php
    session_start();
    include("connection.php");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title></title>
</head>
<body>
	<div class="timer-container">
		<div class="timer">
		<h1>Still Count Down Ten Minutes</h1>
		<h2>
			<span id = "countdown">600</span>s
		</h2>
	</div>
	</div>

	<script type="text/javascript">
		var seconds = 600;
		function updateCountdown(){
			document.getElementById('countdown').textContent = seconds;
			seconds--;
			if (seconds<0) {
				window.location.href='userLogin.php';
			}
		}
		setInterval (updateCountdown,1000);
	</script>

</body>
</html>
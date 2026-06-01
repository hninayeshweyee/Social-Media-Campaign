<?php
session_start();
include("connection.php");
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="style.css?v=<? echo time(); ?>">
    <!-- ...Font Awesome... -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>Search History</title>
</head>
<body>

	<div class="search-bar">
        	<div class="history">
        		<div class="left-arrow"><a href="home_search.php"><i class="fa-solid fa-circle-chevron-left"></i></a></div>
        		<p>History</p>
        	</div>
        	<div class="clear-all-btn">
        	     <a href="clear_all_search.php?userID=<?php echo $_SESSION['uID']; ?>">Clear all</a>
              </div>
        </div>


 
 <?php
 if (isset($_SESSION['uID'])) {
        $userId = $_SESSION['uID'];
        $showquery= "select * from search_history where userID = '$userId'";
        $result1=mysqli_query($con,$showquery);
        $count=mysqli_num_rows($result1);

    for($i=0; $i<$count; $i++)
	{
        $arr=mysqli_fetch_array($result1);
        $searchID=$arr['searchID'];
        $userID=$arr['userID'];
        $searchName= $arr['searchName'];

        echo "
        
        <div class='history-container'>
        	<div class='history-div'>
        	<div class='clock'>
        	<i class='fa-regular fa-clock'></i>
        	<div class='search-history-list'>$searchName</div>
        	</div>
        	<div><a href='search_delete.php?searchID=$searchID'><i class='fa-regular fa-circle-xmark'></i></a></div>
        </div>
        </div>";
    }
                    
}

?>

</body>
</html>


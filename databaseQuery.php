<?php
include ('connection.php');
 
// create admin table
// $admin="create table admin 
// (
// 	adminID int not null auto_increment primary key,
// 	adminFirstName varchar(30),
// 	adminSurname varchar(30),
// 	adminEmail varchar(50),
// 	adminPhonenumber varchar(15),
// 	adminAddress varchar(100),
// 	adminPassword varchar(30)
// )";
 
// $adminResult=mysqli_query($con,$admin);
 
// if($adminResult){
// 	echo "<p>Admin table successfully created!</p>";
// }
// else
// {
// 	echo "<p>Admin table created fail!</p>";
// }

/*Create Campaign Type table*/


// $campType="create table campaignType 
// (
// 	campaignTypeID int not null auto_increment primary key,
// 	campaignTypeName varchar (30)
// )";
 
// $campTypeResult=mysqli_query($con,$campType);
 
// if($campTypeResult){
// 	echo "<p>CampaignType table successfully created!</p>";
// }
// else
// {
// 	echo "<p>CampaignType table created fail!</p>";
// }



// Create Social Media table
// $socialMedia="create table social_media 
// (
// 	SocialMediaID int not null auto_increment primary key,
// 	SocialMediaName varchar(30),
// 	SocialMediaLink text,
// 	about varchar(255),
//  	SocialMediaImage varchar(50)
 	
// )";
 
// $socialMediaResult=mysqli_query($con,$socialMedia);
 
// if($socialMediaResult){
// 	echo "<p>Social media table successfully created!</p>";
// }
// else
// {
// 	echo "<p>Social media table created fail!</p>";
// }


//Technique Table create

// $technique="create table technique 
// (
// 	techID int not null auto_increment primary key,
// 	techName varchar(50),
//  	techDesc varchar(225),
//  	mediaID int,
// 	techImg1 varchar(225),
// 	techImg2 varchar(225),
// 	foreign key (mediaID) references social_media (SocialMediaID)
 	
// )";
 
// $techniqueResult=mysqli_query($con,$technique);
 
// if($techniqueResult){
// 	echo "<p>Technique table successfully created!</p>";
// }
// else
// {
// 	echo "<p>Technique table created fail!</p>";
// }


// Campaign table create

// $campaign="create table campaign 
// (
// 	campaignID int not null auto_increment primary key,
// 	campaignName varchar(50),
// 	description varchar(225),
// 	startDate varchar(50),
// 	endDate varchar(50),
// 	budget decimal,
// 	aim text,
// 	vision text,
// 	status varchar(50),
// 	campaignMap text,
// 	campaignPhoto1 varchar(225),
// 	campaignPhoto2 varchar(225),
// 	campaignPhoto3 varchar(225),
// 	mediaID int,
// 	campaignTypeID int,
// 	foreign key (campaignTypeID) references campaigntype (campaignTypeID),
// 	foreign key (mediaID) references social_media (SocialMediaID)
 	
// );";
 
// $campaignResult=mysqli_query($con,$campaign);
 
// if($campaignResult){
// 	echo "<p>campaign table successfully created!</p>";
// }
// else
// {
// 	echo "<p>campaign table created fail!</p>";
// }


// Create User Registration table

// $user="create table user 
// (
// 	userID int not null auto_increment primary key,
// 	userFirstName varchar(30),
// 	userSurname varchar(30),
// 	Email varchar(50),
// 	Address varchar(100),
// 	Phonenumber varchar(15),
// 	DateOfBirth date,
// 	Gender  varchar(10),
// 	userPassword varchar(255)
// )";
 
// $userResult=mysqli_query($con,$user);
 
// if($userResult){
// 	echo "<p>User table successfully created!</p>";
// }
// else
// {
// 	echo "<p>User table created fail!</p>";
// }


// Create Search History table
// $search_history="create table search_history 
// (
// 	searchID int not null auto_increment primary key,
// 	userID int,
// 	searchName varchar(100)
// )";

// $history_result=mysqli_query($con,$search_history);

// if($history_result){
// 	echo "<p>Search History table successfully created!</p>";
// }
// else
// {
// 	echo "<p>Search History table created fail!</p>";
// }

// Create Contact Us table

// $contact_tbl="create table contact_tbl 
// (
// 	contactID int not null auto_increment primary key,
// 	fullName varchar(30),
// 	email varchar(100),
// 	message text
// )";

// $message_from_user=mysqli_query($con,$contact_tbl);

// if($message_from_user){
// 	echo "<p>Contact table successfully created!</p>";
// }
// else
// {
// 	echo "<p>Contact table created fail!</p>";
// }

// Create participate table

$participate_tbl="create table participate_tbl 
(
	participateID int not null auto_increment primary key,
	userID int,
	campaignID int,
	participationDateTime datetime,
	foreign key (userID) references user (userID),
	foreign key (campaignID) references campaign (campaignID)
)";

$participate=mysqli_query($con,$participate_tbl);

if($participate){
	echo "<p>Participate table successfully created!</p>";
}
else
{
	echo "<p>Participate table created fail!</p>";
}


?>


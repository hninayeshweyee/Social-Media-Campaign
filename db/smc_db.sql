-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2024 at 02:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smc_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL,
  `adminFirstName` varchar(30) DEFAULT NULL,
  `adminSurname` varchar(30) DEFAULT NULL,
  `adminEmail` varchar(50) DEFAULT NULL,
  `adminPhonenumber` varchar(15) DEFAULT NULL,
  `adminAddress` varchar(100) DEFAULT NULL,
  `adminPassword` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `adminFirstName`, `adminSurname`, `adminEmail`, `adminPhonenumber`, `adminAddress`, `adminPassword`) VALUES
(1, 'July', 'Moe', 'july@gmail.com', '096656788', 'Yangon', 'July123!@#'),
(2, 'Hnin Aye', 'Shwe Yee', 'h@gmail.com', '08089787', 'Yangon', 'Hnin123!@#');

-- --------------------------------------------------------

--
-- Table structure for table `campaign`
--

CREATE TABLE `campaign` (
  `campaignID` int(11) NOT NULL,
  `campaignName` varchar(50) DEFAULT NULL,
  `description` varchar(225) DEFAULT NULL,
  `startDate` varchar(50) DEFAULT NULL,
  `endDate` varchar(50) DEFAULT NULL,
  `budget` decimal(10,0) DEFAULT NULL,
  `aim` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `campaignMap` text DEFAULT NULL,
  `campaignPhoto1` varchar(225) DEFAULT NULL,
  `campaignPhoto2` varchar(225) DEFAULT NULL,
  `campaignPhoto3` varchar(225) DEFAULT NULL,
  `mediaID` int(11) DEFAULT NULL,
  `campaignTypeID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaign`
--

INSERT INTO `campaign` (`campaignID`, `campaignName`, `description`, `startDate`, `endDate`, `budget`, `aim`, `vision`, `status`, `campaignMap`, `campaignPhoto1`, `campaignPhoto2`, `campaignPhoto3`, `mediaID`, `campaignTypeID`) VALUES
(12, 'Privacy Protection', 'A campaign to raise awareness about online privacy issues.', '01 July 2024', '31 July 2024', 3500, 'To inform teenagers about how to protect their personal information online.', 'To ensure teenagers understand the importance of privacy settings.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d97371.59508842301!2d-88.24703649321481!3d40.30101526807465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x401cf2d28d9480f%3A0x568f649754432979!2sTrinity%20Educational%20Centers!5e0!3m2!1sen!2smm!4v1719644154112!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img5.jpg', 'img/campaign/_img11.jpg', 'img/campaign/_img15.webp', 9, 4),
(13, 'Cyberbullying Prevention', 'A campaign to prevent and address cyberbullying among teenagers.', '1 August 2024', '30 September 2024', 3500, 'To provide resources and support for victims of cyberbullying.', 'To foster a respectful and supportive online community.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d47688.845189175445!2d96.03178484409152!3d16.826338275587197!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1bf005c4ecd8b%3A0x118d45242cb55270!2z4YCV4YC84YCK4YC34YC64YCF4YCv4YC24YCh4YCx4YCs4YCE4YC6!5e0!3m2!1sen!2smm!4v1719769209897!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_image5.jpg', 'img/campaign/_img18.jpeg', 'img/campaign/_img10.png', 1, 3),
(14, 'Online Streaming Safety', 'A campaign to promote safe online gaming practices. ', '1 Sep 2024', '30 Sep 2024', 4000, 'To educate teenagers about the risks of online streaming.', 'To ensure teenagers have a safe and enjoyable streaming experience.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d97371.59508842301!2d-88.24703649321481!3d40.30101526807465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x401cf2d28d9480f%3A0x568f649754432979!2sTrinity%20Educational%20Centers!5e0!3m2!1sen!2smm!4v1719644154112!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img16.png', 'img/campaign/_img14.jpg', 'img/campaign/_p2.webp', 2, 10),
(15, 'Fake News Detection', 'A campaign to help teenagers identify and avoid fake news.', '15 September 2024', '15 October 2024', 3600, 'To improve critical thinking skills among teenagers.', 'To reduce the spread of misinformation.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7637.995917983899!2d96.16283389999998!3d16.826457350000013!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c19351f97f78d7%3A0x9781932da42a7ebd!2sWard%202%2C%20Yangon!5e0!3m2!1sen!2smm!4v1719666473288!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img7.jpeg', 'img/campaign/_img1.webp', 'img/campaign/_img17.jpeg', 6, 6),
(16, 'Online Safety Awareness', 'A campaign to educate teenagers about staying safe online.', '1 October 2024', '30 November 2024', 4000, 'To reduce online risks and promote safe internet practices.', 'To create a safe online environment for teenagers.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7637.995917983899!2d96.16283389999998!3d16.826457350000013!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c19351f97f78d7%3A0x9781932da42a7ebd!2sWard%202%2C%20Yangon!5e0!3m2!1sen!2smm!4v1719666473288!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img19.avif', 'img/campaign/_img4.jpg', 'img/campaign/_img8.jpg', 8, 4),
(17, 'Data Security', 'A campaign to raise awareness about data security issues.', '1 November 2024', '1 December 2024', 3700, 'To teach teenagers how to secure their personal data.', 'To promote best practices in data security.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d47688.845189175445!2d96.03178484409152!3d16.826338275587197!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1bf005c4ecd8b%3A0x118d45242cb55270!2z4YCV4YC84YCK4YC34YC64YCF4YCv4YC24YCh4YCx4YCs4YCE4YC6!5e0!3m2!1sen!2smm!4v1719769209897!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img20.jpg', 'img/campaign/_img13.jpg', 'img/campaign/_slide_photo3.jpg', 7, 4),
(18, 'Healthy Screen Time', 'A campaign to promote healthy screen time habits.', '1 December 2024', '31 December 2024', 4300, 'To reduce the negative effects of excessive screen time.', 'To encourage a balanced approach to technology use.', 'Active', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d47688.845189175445!2d96.03178484409152!3d16.826338275587197!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1bf005c4ecd8b%3A0x118d45242cb55270!2z4YCV4YC84YCK4YC34YC64YCF4YCv4YC24YCh4YCx4YCs4YCE4YC6!5e0!3m2!1sen!2smm!4v1719769209897!5m2!1sen!2smm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'img/campaign/_img2.jpg', 'img/campaign/_img17.jpeg', 'img/campaign/_p23.jpg', 6, 11);

-- --------------------------------------------------------

--
-- Table structure for table `campaigntype`
--

CREATE TABLE `campaigntype` (
  `campaignTypeID` int(11) NOT NULL,
  `campaignTypeName` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaigntype`
--

INSERT INTO `campaigntype` (`campaignTypeID`, `campaignTypeName`) VALUES
(3, 'Prevention'),
(4, 'Awareness'),
(6, 'Education'),
(10, 'Safety'),
(11, 'Health');

-- --------------------------------------------------------

--
-- Table structure for table `contact_tbl`
--

CREATE TABLE `contact_tbl` (
  `contactID` int(11) NOT NULL,
  `fullName` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_tbl`
--

INSERT INTO `contact_tbl` (`contactID`, `fullName`, `email`, `message`) VALUES
(11, 'Marry ', 'marry@gmail.com', 'I want to know more about your campaign.\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `participate_tbl`
--

CREATE TABLE `participate_tbl` (
  `participateID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `campaignID` int(11) DEFAULT NULL,
  `participationDateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participate_tbl`
--

INSERT INTO `participate_tbl` (`participateID`, `userID`, `campaignID`, `participationDateTime`) VALUES
(5, 6, 18, '2024-07-07 18:34:25'),
(6, 6, 16, '2024-07-07 18:34:48'),
(7, 6, 17, '2024-07-08 11:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `search_history`
--

CREATE TABLE `search_history` (
  `searchID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `searchName` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `SocialMediaID` int(11) NOT NULL,
  `SocialMediaName` varchar(30) DEFAULT NULL,
  `SocialMediaLink` text DEFAULT NULL,
  `about` varchar(255) NOT NULL,
  `SocialMediaImage` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`SocialMediaID`, `SocialMediaName`, `SocialMediaLink`, `about`, `SocialMediaImage`) VALUES
(1, 'FaceBook', '   www.facebook.com						                                                ', 'Facebook is a popular social media platform founded by Mark Zuckerberg and his college roommates in 2004.', 'img/socialMedia/facebookLogo.webp'),
(2, 'Instagram', 'www.instagram.com', 'Instagram is a social media platform primarily focused on sharing photos and videos. It was launched in 2010', 'img/socialMedia/_social_media11.jpg'),
(5, 'TikTok', '  www.tiktok.com                                                ', 'TikTok is a social media platform for creating, sharing, and discovering short music videos. It was launched internationally in 2018.', 'img/socialMedia/tiktok.jpg'),
(6, 'Twitter', '  www.twitter.com                                                ', 'Twitter is a social media platform known for its microblogging format, allowing users to post short messages called \"tweets.\"', 'img/socialMedia/twitter6.avif'),
(7, 'WhatsApp', 'www.whatsapp.com', 'WhatsApp is a messaging application that allows users to send text messages, voice messages, make voice and video calls.', 'img/socialMedia/_whatsapp.avif'),
(8, 'YouTube', 'www.youtube.com', 'YouTube is a popular online video-sharing platform where users can upload, view, and share videos. It was created in 2005', 'img/socialMedia/_youtubeLogo.webp'),
(9, 'SnapChat', 'www.snapchat.com', 'Snapchat is a popular multimedia messaging app created by Evan Spiegel, Bobby Murphy, and Reggie Brown, who were students at Stanford University. It was launched in 2011.', 'img/socialMedia/_snapchat.png'),
(10, 'Telegram', 'www.telegram.com', 'Telegram is a cloud-based instant messaging app and service known for its emphasis on speed, security, and features. It was founded by Pavel Durov and his brother Nikolai in 2013. ', 'img/socialMedia/_telegram1.webp'),
(11, 'Pinterest', '  www.pinterest.com                                                ', 'Pinterest is a visual discovery and social media platform launched in 2010 by Ben Silbermann, Paul Sciarra, and Evan Sharp.', 'img/socialMedia/pinterest1.png'),
(12, 'WeChat', 'www.wechat.com', 'WeChat, known as Weixin in China, is a multipurpose messaging, social media, and mobile payment app developed by Tencent. Launched in 2011.', 'img/socialMedia/_wechat1.webp'),
(13, 'LinkedIn', 'www.linkedin.com', 'LinkedIn is a professional networking platform launched in 2003, primarily designed for career development, business connections, and professional networking. ', 'img/socialMedia/_linkedin1.png'),
(14, 'VK', 'www.vk.com', 'VK (originally VKontakte, meaning \"In Contact\") is a Russian online social media and social networking service founded by Pavel Durov in 2006.', 'img/socialMedia/_vk1.png');

-- --------------------------------------------------------

--
-- Table structure for table `technique`
--

CREATE TABLE `technique` (
  `techID` int(11) NOT NULL,
  `techName` varchar(50) DEFAULT NULL,
  `techDesc` varchar(225) DEFAULT NULL,
  `mediaID` int(11) DEFAULT NULL,
  `techImg1` varchar(225) DEFAULT NULL,
  `techImg2` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technique`
--

INSERT INTO `technique` (`techID`, `techName`, `techDesc`, `mediaID`, `techImg1`, `techImg2`) VALUES
(2, 'Hashtag Strategy', 'Hashtags play a crucial role in enhancing visibility and engagement on social media platforms like Instagram and TikTok.', 2, 'img/technique/tech7.jpg', 'img/technique/tech6.jpg'),
(3, 'Influencer Marketing', 'Collaborating with influencers to leverage their audience and credibility to promote your products or services.', 8, 'img/technique/_tech4.jpg', 'img/technique/_image1.jpg'),
(4, 'Live Streaming', 'Broadcasting real-time video content to engage with your audience, provide updates, or host events.', 1, 'img/technique/_tech1.jpg', 'img/technique/_tech10.jpg'),
(5, 'User-Generated Content', 'Encouraging your audience to create and share content related to your brand, products, or services.', 6, 'img/technique/_img16.png', 'img/technique/_image12.webp'),
(6, 'Paid Advertising', 'Utilizing targeted advertising options on social media platforms to reach specific demographics.', 13, 'img/technique/_img15.webp', 'img/technique/_image10.jpg'),
(7, 'Content Calendar Planning', 'Strategically planning and scheduling your social media content to ensure consistency', 7, 'img/technique/_tech8.jpg', 'img/technique/_tech2.jpg'),
(8, 'Privacy Settings', 'Adjusting settings on social media to control who can see your information and posts.', 14, 'img/technique/_image1.jpg', 'img/technique/_p7.png'),
(9, 'Strong Passwords', 'Creating complex and unique passwords to protect accounts.', 12, 'img/technique/_tech13.jpg', 'img/technique/_tech18.webp'),
(10, 'Blocking Users', 'Preventing specific users from interacting with your account.', 11, 'img/technique/_tech19.avif', 'img/technique/_tech14.jpg'),
(11, 'Reporting Abuse', 'Using the platform’s reporting tools to report inappropriate content or behavior.', 9, 'img/technique/_tech21.jpg', 'img/technique/_tech25.webp'),
(12, 'App Permissions', 'Reviewing and limiting app permissions to protect personal data.', 5, 'img/technique/_tech15.webp', 'img/technique/_tech22.jpg'),
(13, 'Secure Messaging', 'Using encrypted messaging services to protect conversations.', 10, 'img/technique/_tech24.webp', 'img/technique/_tech23.webp');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `userFirstName` varchar(30) DEFAULT NULL,
  `userSurname` varchar(30) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Phonenumber` varchar(15) DEFAULT NULL,
  `DateOfBirth` date DEFAULT NULL,
  `Gender` varchar(10) DEFAULT NULL,
  `userPassword` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `userFirstName`, `userSurname`, `Email`, `Address`, `Phonenumber`, `DateOfBirth`, `Gender`, `userPassword`) VALUES
(6, 'Hnin Aye', 'Shwe Yee', 'h@gmail.com', 'Yangon', '0976556767', '2003-09-23', 'Female', '$2y$10$7qygYbhLIrYOAA50OHaUd.yeaIHXaZn47ZvZQ5mhIw8coFlEOGQmW'),
(7, 'John', 'Son', 'john@gmail.com', 'AyeYarWady', '0986755756', '1995-04-02', 'Male', '$2y$10$lwEm9ZgCJhglF6lRxDOng.n29uHfqI/v.OU1RCrV7HWGnNc76qcl6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

--
-- Indexes for table `campaign`
--
ALTER TABLE `campaign`
  ADD PRIMARY KEY (`campaignID`),
  ADD KEY `campaignTypeID` (`campaignTypeID`),
  ADD KEY `mediaID` (`mediaID`);

--
-- Indexes for table `campaigntype`
--
ALTER TABLE `campaigntype`
  ADD PRIMARY KEY (`campaignTypeID`);

--
-- Indexes for table `contact_tbl`
--
ALTER TABLE `contact_tbl`
  ADD PRIMARY KEY (`contactID`);

--
-- Indexes for table `participate_tbl`
--
ALTER TABLE `participate_tbl`
  ADD PRIMARY KEY (`participateID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `campaignID` (`campaignID`);

--
-- Indexes for table `search_history`
--
ALTER TABLE `search_history`
  ADD PRIMARY KEY (`searchID`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`SocialMediaID`);

--
-- Indexes for table `technique`
--
ALTER TABLE `technique`
  ADD PRIMARY KEY (`techID`),
  ADD KEY `mediaID` (`mediaID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `campaign`
--
ALTER TABLE `campaign`
  MODIFY `campaignID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `campaigntype`
--
ALTER TABLE `campaigntype`
  MODIFY `campaignTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contact_tbl`
--
ALTER TABLE `contact_tbl`
  MODIFY `contactID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `participate_tbl`
--
ALTER TABLE `participate_tbl`
  MODIFY `participateID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `search_history`
--
ALTER TABLE `search_history`
  MODIFY `searchID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `SocialMediaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `technique`
--
ALTER TABLE `technique`
  MODIFY `techID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaign`
--
ALTER TABLE `campaign`
  ADD CONSTRAINT `campaign_ibfk_1` FOREIGN KEY (`campaignTypeID`) REFERENCES `campaigntype` (`campaignTypeID`),
  ADD CONSTRAINT `campaign_ibfk_2` FOREIGN KEY (`mediaID`) REFERENCES `social_media` (`SocialMediaID`);

--
-- Constraints for table `participate_tbl`
--
ALTER TABLE `participate_tbl`
  ADD CONSTRAINT `participate_tbl_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`),
  ADD CONSTRAINT `participate_tbl_ibfk_2` FOREIGN KEY (`campaignID`) REFERENCES `campaign` (`campaignID`);

--
-- Constraints for table `technique`
--
ALTER TABLE `technique`
  ADD CONSTRAINT `technique_ibfk_1` FOREIGN KEY (`mediaID`) REFERENCES `social_media` (`SocialMediaID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

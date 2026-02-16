-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 05, 2024 at 12:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alumni_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutus`
--

CREATE TABLE `aboutus` (
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aboutus`
--

INSERT INTO `aboutus` (`description`) VALUES
('The CVSU Imus Alumni Association is a vibrant community of graduates from Cavite State University - Imus Campus, dedicated to fostering connections, promoting professional growth, and contributing to the development of our alma mater and the wider community. Our Association brings together alumni from diverse backgrounds and fields of expertise, creating a rich pool of knowledge, experiences, and opportunities. Whether you graduated recently or decades ago, you are a valued member of our family, and we invite you to join us in our mission to uphold the legacy of excellence that CVSU Imus is known for.');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(2, 'destine', 'april');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `Alumni_ID` int(11) NOT NULL,
  `First_Name` varchar(50) DEFAULT NULL,
  `Middle_Name` varchar(50) DEFAULT NULL,
  `Last_Name` varchar(50) DEFAULT NULL,
  `Suffix` varchar(10) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `Gender` varchar(10) DEFAULT NULL,
  `Date_Of_Birth` date DEFAULT NULL,
  `Marital_Status` varchar(20) DEFAULT NULL,
  `Family_Name` varchar(50) DEFAULT NULL,
  `Student_Number` varchar(20) DEFAULT NULL,
  `Program` varchar(50) DEFAULT NULL,
  `Major` varchar(50) DEFAULT NULL,
  `Admission_Year` int(11) DEFAULT NULL,
  `Year_Graduated` int(11) DEFAULT NULL,
  `Present_Employment` varchar(100) DEFAULT NULL,
  `Region` varchar(50) DEFAULT NULL,
  `Province` varchar(50) DEFAULT NULL,
  `City_Municipality` varchar(50) DEFAULT NULL,
  `Barangay` varchar(50) DEFAULT NULL,
  `House_No_Street` varchar(100) DEFAULT NULL,
  `Zip_Code` varchar(20) DEFAULT NULL,
  `Email_Address` varchar(100) DEFAULT NULL,
  `CvSU_Email` varchar(100) DEFAULT NULL,
  `Phone_Number` varchar(20) DEFAULT NULL,
  `Status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`Alumni_ID`, `First_Name`, `Middle_Name`, `Last_Name`, `Suffix`, `Age`, `Gender`, `Date_Of_Birth`, `Marital_Status`, `Family_Name`, `Student_Number`, `Program`, `Major`, `Admission_Year`, `Year_Graduated`, `Present_Employment`, `Region`, `Province`, `City_Municipality`, `Barangay`, `House_No_Street`, `Zip_Code`, `Email_Address`, `CvSU_Email`, `Phone_Number`, `Status`) VALUES
(1, 'destine', 'dallo', 'fortaliza', '', 20, 'female', '2003-10-14', 'single', '', '202210010', 'bs information technology', '', 2002, 2001, 'none', 'dyan lang', 'sa tabi', 'hehe', 'oms', 'yes', '4102', 'ejajs@gmail.com', 'ejajs@gmail.com', '09281929090', 1);

-- --------------------------------------------------------

--
-- Table structure for table `alumni_details`
--

CREATE TABLE `alumni_details` (
  `Alumni_ID` int(11) NOT NULL,
  `First_Name` varchar(255) NOT NULL,
  `Middle_Name` varchar(255) NOT NULL,
  `Last_Name` varchar(255) NOT NULL,
  `Suffix` varchar(50) DEFAULT NULL,
  `Age` int(11) NOT NULL,
  `Gender` varchar(50) NOT NULL,
  `Date_Of_Birth` date NOT NULL,
  `Marital_Status` varchar(50) NOT NULL,
  `Family_Name` varchar(255) NOT NULL,
  `Upload_Profile` varchar(255) NOT NULL,
  `Student_Number` varchar(255) NOT NULL,
  `Program` varchar(255) NOT NULL,
  `Major` varchar(255) DEFAULT NULL,
  `Admission_Year` year(4) NOT NULL,
  `Year_Graduated` year(4) NOT NULL,
  `Present_Employment` varchar(255) NOT NULL,
  `Upload_Resume` varchar(255) NOT NULL,
  `Region` varchar(255) NOT NULL,
  `Province` varchar(255) NOT NULL,
  `City_Municipality` varchar(255) NOT NULL,
  `Barangay` varchar(255) NOT NULL,
  `House_No_Street` varchar(255) NOT NULL,
  `Zip_Code` varchar(20) NOT NULL,
  `Email_Address` varchar(255) NOT NULL,
  `CvSU_Email` varchar(255) DEFAULT NULL,
  `Phone_Number` varchar(20) NOT NULL,
  `Profile_Picture` varchar(255) DEFAULT NULL,
  `Alumni_CV` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni_details`
--

INSERT INTO `alumni_details` (`Alumni_ID`, `First_Name`, `Middle_Name`, `Last_Name`, `Suffix`, `Age`, `Gender`, `Date_Of_Birth`, `Marital_Status`, `Family_Name`, `Upload_Profile`, `Student_Number`, `Program`, `Major`, `Admission_Year`, `Year_Graduated`, `Present_Employment`, `Upload_Resume`, `Region`, `Province`, `City_Municipality`, `Barangay`, `House_No_Street`, `Zip_Code`, `Email_Address`, `CvSU_Email`, `Phone_Number`, `Profile_Picture`, `Alumni_CV`) VALUES
(1, 'Rovelyn', 'Gubio', 'Leysico', NULL, 18, 'Female', '2005-06-16', 'Single', 'Leysico', '', '202319292', 'BS Information Technology', NULL, '2023', '2027', 'Social Worker', '', '4A', 'Cavite', 'Ternate', 'Poblacion 1A', 'Governors Drive', '4111', 'roverovelyn@gmail.com', 'rovelyn.leysico@cvsu.edu.ph', '0930829335', '../assets/images/profile/ariana.jpg', NULL),
(2, 'Cherish Nicole', 'Malanguis', 'Venus', NULL, 23, 'Female', '2000-10-30', 'Single', 'Venus', '', '201812340', 'BS Hospitality Management', NULL, '2018', '2024', 'UK Researcher', '', '4A', 'Cavite', 'Imus', 'Anabu 1-A', 'Vermosa', '4103', 'cherishnicolemvenus@gmail.com', 'cherish.venus@cvsu.edu.ph', '09465883046', NULL, NULL),
(3, 'Colleen', 'Malanguis', 'Venus', NULL, 21, 'Female', '2003-04-24', 'Single', 'Venus', '', '202110021', 'BS Entrepreneurship', NULL, '2021', '2025', 'Teacher', '', '4A', 'Cavite', 'Imus', 'Anabu 1-A', 'Vermosa', '4103', 'colleenmvenus@gmail.com', 'colleen.venus@cvsu.edu.ph', '09465883000', NULL, NULL),
(4, 'Nholster', 'Eroles', 'Leysico', NULL, 23, 'Male', '2000-09-27', 'Single', 'Leysico', '', '201810349', 'BS Business Management', NULL, '2018', '2024', 'IT Staff', '', '4A', 'Cavite', 'Ternate', 'Poblacion 1A', 'J.P Ramos St.', '4111', 'nholsterleysico@gmail.com', 'nholster.leysico@cvsu.edu.ph', '09309143452', NULL, NULL),
(5, 'Czyrell Gwen', 'Rodriguez', 'Abelita', NULL, 20, 'Female', '2004-04-09', 'Single', 'Abelita', '', '202210136', 'BS Early Childhood Education', NULL, '2022', '2026', 'Customer Associate', '', '4A', 'Cavite', 'Imus City', 'Carsadang Bago 1', '9574 Unit B', '4103', 'czyrellabelita@gmail.com', 'ic.czyrellgwenabelita@cvsu.edu.ph', '09912782917', NULL, NULL),
(7, 'Ruel', 'Ordoñez', 'Baluyot', 'None', 34, 'Male', '1990-12-25', 'Single', 'Baluyot', 'ruelito.png', '2022', 'BS Information Technology', 'Web Development', '2010', '2014', 'Web Developer', 'cutiebaluyot.pdf', 'Calabarzon', 'Cavite', 'Imus', 'Tanzang Luma', 'Blk 10 Lot 10 Phase C Bikini St. Beauty Subdivision', '4103', 'ruelbaluyot@gmail.com', 'ic.ruel.baluyot@cvsu.edu.ph', '09876541131', '../assets/images/profile/ruel.jpg', '../assets/images/cv/cutiebaluyot.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `classification` varchar(255) NOT NULL,
  `photo_path` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `caption` text NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','posted','deleted') DEFAULT 'posted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `classification`, `photo_path`, `title`, `caption`, `publisher`, `date`, `status`) VALUES
(1, 'Event', '../../../uploads/445161288_834473695379065_4919102682252520755_n.jpg', 'JOB MATCHING ACTIVITY', '🎓 Inviting All Cavite State University - Imus Campus Alumni!\r\nWe are excited to announce a job matching event in collaboration with the Local Government of Imus and Cavite State University - Imus Campus! Whether you\'re a recent graduate or an experienced professional, this is a fantastic opportunity to connect with potential employers and take the next step in your career.\r\n📅 Date: June 11, 2024\r\n📍 Venue: 4th floor Movie World, Robinson Imus\r\n🕒 Time: 10: 00 AM - 3:00 PM\r\nNetwork with top companies, explore exciting job opportunities, and get professional career advice. Don\'t miss this chance to kickstart your career or make a career change!\r\nHow to Participate :\r\n1. Bring multiple copies of your resume.\r\n2 Dress in professional attire and be ready to impress!\r\n3. Scan and Fill up our alumni tracer', 'City Government of Imus', '2024-07-02 23:39:52', 'posted'),
(2, 'Event', '../../../uploads/434089665_443009458115869_1916738826607692541_n.jpg', 'CVSU ALUMI DAY', '\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"', 'John  Mark C. Dela Cruz', '2024-07-03 02:12:14', 'posted'),
(3, 'Event', '../../../uploads/434438563_962766895440418_3032524126250652733_n.jpg', 'DANCE THE NIGHT AWAY', '\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"', 'Destine', '2024-07-03 02:12:50', 'posted'),
(4, 'News', '../../../uploads/paul.jpg', 'PAUL THE GREAT', '\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"', 'drake', '2024-07-03 02:13:16', 'posted'),
(5, 'News', '../../../uploads/testimonial-2.jpg', '', '', 'Mama Mo', '2024-07-03 02:15:09', 'deleted');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `job_id`, `applied_at`) VALUES
(1, 15, 1, '2024-07-03 01:50:07'),
(2, 15, 2, '2024-07-03 01:56:24'),
(3, 15, 3, '2024-07-03 01:56:48'),
(4, 1, 1, '2024-07-04 01:28:56'),
(5, 1, 6, '2024-07-04 01:29:17'),
(6, 1, 15, '2024-07-04 01:29:40'),
(7, 7, 1, '2024-07-05 05:58:32');

-- --------------------------------------------------------

--
-- Table structure for table `committee`
--

CREATE TABLE `committee` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `fb_link` varchar(255) DEFAULT NULL,
  `twt_link` varchar(255) DEFAULT NULL,
  `ig_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `committee`
--

INSERT INTO `committee` (`id`, `photo`, `name`, `position`, `fb_link`, `twt_link`, `ig_link`) VALUES
(1, '../../../uploads/des.jpg', 'Destine April D. Fortaliza', 'President', 'https://www.facebook.com/destinezoned', 'https://x.com/desmegurl?t=52dYi9jW9zu3pfUY7AhAag&s=09', 'https://www.instagram.com/destinezoned/'),
(2, '../../../uploads/jm.jpg', 'John Mark C. Dela Cruz', 'Vice President', '', '', ''),
(3, '../../../uploads/ana.jpg', 'Ana Rizza A. Espenida', 'Secretary', '', '', ''),
(4, '../../../uploads/gwen.jpg', 'Czyrell Gwen R. Abelita', 'Asst. Secretary', 'https://www.facebook.com/sarahjohnson', 'https://twitter.com/sarahjohnson', 'https://www.instagram.com/sarahjohnson'),
(5, '../../../uploads/allysa.jpg', 'Allyssa Jhones B. Tanedo', 'Treasurer', 'https://www.facebook.com/davidlee', 'https://twitter.com/davidlee', 'https://www.instagram.com/davidlee'),
(6, '../../../uploads/kurt.jpg', 'Danne Kurt C. Sahagun', 'Auditor', 'https://www.facebook.com/aleck.sahagun?mibextid=ZbWKwL', 'https://x.com/_Dongkey?t=9Pd0H02RWuZAubI_S42ZTA&s=09', 'https://www.instagram.com/dang_koy?igsh=anI1azVpMjRmZzMz');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`) VALUES
(3, 'Who can access the Alumni Directory?', 'The Alumni Directory at Cavite State University - Imus Campus is typically accessible to registered alumni, faculty, and staff members of the university. Access to the directory may require authentication through a login process to ensure privacy and security of the alumni information. Specific details regarding who can access the directory and how to gain access should be available on the university\'s official website or through their alumni association.'),
(4, 'I have lost my diploma. Can I order a replacement?', 'Replacement diplomas can be ordered through the Registrar’s office of the campus you’ve attended.'),
(5, 'Who is eligible to join the Alumni Association?', 'All graduates of Cavite State University - Imus Campus, as well as former faculty and staff members, are eligible to join the alumni association.'),
(6, 'How can I update my contact information in the Alumni Directory?', 'You can update your contact information by logging into the alumni portal on our website. Once logged in, navigate to the profile or account settings section where you can make changes to your contact details.'),
(7, 'What benefits and services are available to CvSU-Imus Alumni?', 'CvSU-Imus Alumni have access to a range of benefits and services, including networking opportunities, career resources, access to alumni events, and the ability to stay connected with fellow alumni and the university community.'),
(8, 'Is there a membership fee to join the Alumni Association?', 'There may be a nominal membership fee to join the alumni association, which helps support alumni initiatives and events. Details regarding membership fees and benefits can be found on our website.'),
(9, 'How can I access job opportunities or career services?', 'Alumni can access job opportunities and career services through the alumni network by logging into the alumni portal and exploring the career resources section. This may include job postings, career workshops, resume assistance, and networking opportunities.'),
(10, 'How can I stay updated with news and events related to CvSU-Imus alumni?', 'You can stay updated with news and events related to CvSU-Imus alumni by regularly visiting our alumni website, following our social media channels, and subscribing to our alumni newsletter. These platforms provide updates on upcoming events, alumni achievements, and important announcements.'),
(11, 'How can I update my contact information?', 'You can usually update your contact information by logging into the website.'),
(12, 'How do I join the alumni association?', 'Typically, you can join by filling out a membership form and paying any required dues. Some associations may also have online registration options.'),
(13, 'Can I volunteer for the alumni association?', 'Yes, many associations welcome alumni volunteers for various activities such as event planning, mentoring, or fundraising.'),
(14, 'How can I support the university through the alumni association?', 'Alumni can support their alma mater by donating to scholarship funds, participating in fundraising campaigns, or volunteering time and expertise.');

-- --------------------------------------------------------

--
-- Table structure for table `featured_alumni`
--

CREATE TABLE `featured_alumni` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `alumni_picture_path` varchar(255) NOT NULL,
  `publish_date` date NOT NULL,
  `status` enum('posted','draft','deleted') DEFAULT 'posted',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `featured_alumni`
--

INSERT INTO `featured_alumni` (`id`, `full_name`, `title`, `description`, `alumni_picture_path`, `publish_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Martiene Ann F. De Juan', 'Innovator and Tech Visionary', 'Martiene Ann, a proud graduate of the BS Computer Science program, has revolutionized the tech industry with his cutting-edge innovations. ', '../../../uploads/372843804_7303664009648958_2319959859228653461_n.jpg', '2024-07-03', 'posted', '2024-07-02 23:43:36', '2024-07-02 23:45:18'),
(2, 'Antonio E. Felisimo', 'Office Administration Expert and Efficiency Guru', 'Antonio E. Felisimo, BS Office Administration graduate, revolutionized office operations at MegaCorp, boosting efficiency by 40%.', '../../../uploads/alum1.jpg', '2024-07-03', 'posted', '2024-07-02 23:46:58', '2024-07-02 23:47:09'),
(3, 'Nathaniel Relox', 'BEST CALL CENTER AGENT', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,', '../../../uploads/nat.jpg', '2024-07-03', 'posted', '2024-07-03 02:05:48', '2024-07-03 02:05:48');

--
-- Triggers `featured_alumni`
--
DELIMITER $$
CREATE TRIGGER `before_insert_featured_alumni` BEFORE INSERT ON `featured_alumni` FOR EACH ROW BEGIN
    SET NEW.publish_date = CURRENT_DATE;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `employer_first_name` varchar(50) NOT NULL,
  `employer_last_name` varchar(50) NOT NULL,
  `employer_phone` varchar(20) NOT NULL,
  `employer_email` varchar(100) NOT NULL,
  `job_name` varchar(100) NOT NULL,
  `job_location` varchar(100) NOT NULL,
  `job_schedule` varchar(50) NOT NULL,
  `job_description` text NOT NULL,
  `job_responsibilities` text NOT NULL,
  `job_requirements` text NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `companyName` varchar(100) NOT NULL,
  `preferredProgram` varchar(100) NOT NULL,
  `status` enum('posted','pending','declined','closed') NOT NULL DEFAULT 'posted',
  `reason_for_decline` text DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `employer_first_name`, `employer_last_name`, `employer_phone`, `employer_email`, `job_name`, `job_location`, `job_schedule`, `job_description`, `job_responsibilities`, `job_requirements`, `submission_date`, `companyName`, `preferredProgram`, `status`, `reason_for_decline`, `date`) VALUES
(1, 'Kanye', 'West', '555-1234', 'destineaprilfortaliza@gmail.com', 'Music Producer', 'Alfonso', 'Full Time', 'Produce music tracks and albums', '1. Oversee music production\n2. Collaborate with artists\n3. Mix and master tracks', '1. Experience in music production\n2. Knowledge of music software\n3. Strong communication skills', '2024-07-02 17:13:48', 'Good Music', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(2, 'Beyonce', 'Knowles', '555-2345', 'czyrellabelita@gmail.com', 'Vocal Coach', 'Amadeo', 'Part Time', 'Train vocalists', '1. Conduct vocal training sessions\n2. Develop vocal exercises\n3. Monitor progress of trainees', '1. Expertise in vocal techniques\n2. Experience in teaching\n3. Patience and dedication', '2024-07-02 17:13:48', 'Parkwood Entertainment', 'BS Hospitality Management', 'posted', NULL, '2024-07-02'),
(3, 'Drake', 'Graham', '555-3456', 'jjimu1427@gmail.com', 'Lyricist', 'Bacoor', 'Full Time', 'Write song lyrics', '1. Create lyrics for songs\n2. Collaborate with composers\n3. Revise lyrics based on feedback', '1. Creativity in writing\n2. Strong language skills\n3. Ability to meet deadlines', '2024-07-02 17:13:48', 'OVO Sound', 'AB Journalism', 'posted', NULL, '2024-07-02'),
(4, 'Taylor', 'Swift', '555-4567', 'kurtshgn637@gmail.com', 'Event Planner', 'Carmona', 'Part Time', 'Plan music events and concerts', '1. Coordinate with venues\n2. Organize event logistics\n3. Manage event budget', '1. Experience in event planning\n2. Strong organizational skills\n3. Ability to multitask', '2024-07-02 17:13:48', 'Taylor Swift Productions', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(5, 'Adele', 'Adkins', '555-5678', 'anarizzae@gmail.com', 'Music Teacher', 'Cavite City', 'Full Time', 'Teach music theory and practice', '1. Conduct music classes\n2. Prepare lesson plans\n3. Assess student progress', '1. Degree in music education\n2. Teaching experience\n3. Passion for music', '2024-07-02 17:13:48', 'Adele Music Academy', 'BS Secondary Education', 'posted', NULL, '2024-07-02'),
(6, 'Ed', 'Sheeran', '555-6789', 'ed@gmail.com', 'Sound Engineer', 'Dasmariñas', 'Part Time', 'Manage sound equipment and recordings', '1. Set up sound equipment\n2. Record and edit audio\n3. Maintain equipment', '1. Knowledge of sound engineering\n2. Technical skills\n3. Attention to detail', '2024-07-02 17:13:48', 'Ed Sheeran Sound', 'BS Information Technology', 'posted', NULL, '2024-07-02'),
(7, 'Rihanna', 'Fenty', '555-7890', 'rihanna@gmail.com', 'Fashion Designer', 'General Trias', 'Full Time', 'Design fashion items', '1. Create fashion sketches\n2. Select fabrics and materials\n3. Oversee production', '1. Degree in fashion design\n2. Creativity\n3. Knowledge of current trends', '2024-07-02 17:13:48', 'Fenty', 'BS Entrepreneurship', 'posted', NULL, '2024-07-02'),
(8, 'Justin', 'Bieber', '555-8901', 'justin@gmail.com', 'Talent Scout', 'Imus', 'Part Time', 'Discover and recruit new talent', '1. Attend performances\n2. Evaluate talent\n3. Negotiate contracts', '1. Experience in talent scouting\n2. Good judgment\n3. Strong networking skills', '2024-07-02 17:13:48', 'Bieber Entertainment', 'BS Psychology', 'posted', NULL, '2024-07-02'),
(9, 'Ariana', 'Grande', '555-9012', 'ariana@gmail.com', 'Marketing Specialist', 'Indang', 'Full Time', 'Develop marketing strategies', '1. Create marketing campaigns\n2. Analyze market trends\n3. Manage social media', '1. Degree in marketing\n2. Analytical skills\n3. Creativity', '2024-07-02 17:13:48', 'Grande Marketing', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(10, 'Eminem', 'Mathers', '555-0123', 'eminem@gmail.com', 'Music Producer', 'Kawit', 'Part Time', 'Produce music tracks and albums', '1. Oversee music production\n2. Collaborate with artists\n3. Mix and master tracks', '1. Experience in music production\n2. Knowledge of music software\n3. Strong communication skills', '2024-07-02 17:13:48', 'Shady Records', 'BS Computer Science', 'posted', NULL, '2024-07-02'),
(11, 'Kendrick', 'Lamar', '555-1235', 'kendrick@gmail.com', 'Songwriter', 'Magallanes', 'Full Time', 'Write song lyrics', '1. Create lyrics for songs\n2. Collaborate with composers\n3. Revise lyrics based on feedback', '1. Creativity in writing\n2. Strong language skills\n3. Ability to meet deadlines', '2024-07-02 17:13:48', 'Top Dawg Entertainment', 'AB Journalism', 'posted', NULL, '2024-07-02'),
(12, 'Nicki', 'Minaj', '555-2346', 'nicki@gmail.com', 'Public Relations Manager', 'Maragondon', 'Part Time', 'Manage public relations', '1. Develop PR strategies\n2. Handle media inquiries\n3. Organize press conferences', '1. Degree in PR or communications\n2. Strong communication skills\n3. Ability to work under pressure', '2024-07-02 17:13:48', 'Minaj PR', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(13, 'Bruno', 'Mars', '555-3457', 'bruno@gmail.com', 'Event Coordinator', 'Mendez', 'Full Time', 'Coordinate music events', '1. Plan event logistics\n2. Coordinate with vendors\n3. Ensure smooth execution', '1. Experience in event coordination\n2. Organizational skills\n3. Ability to multitask', '2024-07-02 17:13:48', 'Mars Events', 'BS Hospitality Management', 'posted', NULL, '2024-07-02'),
(14, 'Cardi', 'B', '555-4568', 'cardi@gmail.com', 'Social Media Manager', 'Naic', 'Part Time', 'Manage social media accounts', '1. Create social media content\n2. Monitor engagement\n3. Analyze performance', '1. Experience in social media management\n2. Creativity\n3. Analytical skills', '2024-07-02 17:13:48', 'Cardi B Media', 'BS Office Administration', 'posted', NULL, '2024-07-02'),
(15, 'Post', 'Malone', '555-5679', 'post@gmail.com', 'Graphic Designer', 'Noveleta', 'Full Time', 'Design graphics for marketing', '1. Create graphic designs\n2. Collaborate with marketing team\n3. Revise designs based on feedback', '1. Degree in graphic design\n2. Creativity\n3. Proficiency in design software', '2024-07-02 17:13:48', 'Post Malone Designs', 'BS Information Technology', 'posted', NULL, '2024-07-02'),
(16, 'The', 'Weeknd', '555-6780', 'weeknd@gmail.com', 'Music Director', 'Rosario', 'Part Time', 'Direct music performances', '1. Plan music programs\n2. Lead rehearsals\n3. Conduct performances', '1. Degree in music\n2. Leadership skills\n3. Experience in conducting', '2024-07-02 17:13:48', 'XO', 'BS Secondary Education', 'posted', NULL, '2024-07-02'),
(17, 'Selena', 'Gomez', '555-7891', 'selena@gmail.com', 'Brand Manager', 'Silang', 'Full Time', 'Manage brand strategies', '1. Develop brand strategies\n2. Coordinate with marketing team\n3. Monitor brand performance', '1. Degree in marketing\n2. Experience in brand management\n3. Strong communication skills', '2024-07-02 17:13:48', 'Rare Beauty', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(18, 'Shawn', 'Mendes', '555-8902', 'shawn@gmail.com', 'Creative Director', 'Tagaytay', 'Part Time', 'Oversee creative projects', '1. Lead creative team\n2. Develop creative concepts\n3. Ensure project completion', '1. Degree in creative arts\n2. Leadership skills\n3. Experience in creative direction', '2024-07-02 17:13:48', 'Shawn Mendes Inc.', 'BS Early Childhood Education', 'posted', NULL, '2024-07-02'),
(19, 'Billie', 'Eilish', '555-9013', 'billie@gmail.com', 'Content Creator', 'Tanza', 'Full Time', 'Create online content', '1. Develop content ideas\n2. Produce videos\n3. Engage with audience', '1. Creativity\n2. Experience in content creation\n3. Knowledge of social media platforms', '2024-07-02 17:13:48', 'Billie Eilish Productions', 'BS Entrepreneurship', 'posted', NULL, '2024-07-02'),
(20, 'Lil', 'Nas X', '555-0124', 'jjimu365@gmail.com', 'Marketing Intern', 'Trece Martires', 'Part Time', 'Assist in marketing campaigns', '1. Support marketing team\n2. Conduct market research\n3. Assist in campaign execution', '1. Enrolled in marketing program\n2. Strong organizational skills\n3. Willingness to learn', '2024-07-02 17:13:48', 'Lil Nas X Marketing', 'BS Business Management', 'posted', NULL, '2024-07-02'),
(21, 'Travis', 'Scott', '555-1122', 'travis@gmail.com', 'Concert Organizer', 'Gen. Mariano Alvarez (GMA)', 'Full Time', 'Organize and manage concerts', '1. Plan concert logistics\n2. Coordinate with venues\n3. Manage event budget', '1. Experience in event management\n2. Strong organizational skills\n3. Ability to work under pressure', '2024-07-03 02:08:00', 'Cactus Jack', 'BS Hospitality Management', 'posted', NULL, '2024-07-02'),
(22, 'Katy', 'Perry', '555-2233', 'katy@gmail.com', 'Music Marketing Specialist', 'Outside Cavite', 'Part Time', 'Develop marketing strategies for music releases', '1. Create marketing plans\n2. Analyze market trends\n3. Manage promotional campaigns', '1. Degree in marketing\n2. Experience in music industry\n3. Creativity and analytical skills', '2024-07-02 17:16:56', 'Katy Perry Productions', 'BS Business Management', 'declined', 'bawal dito', '2024-07-02'),
(23, 'Lady', 'Gaga', '555-3344', 'gaga@gmail.com', 'Dance Choreographer', 'Alfonso', 'Full Time', 'Create and teach dance routines', '1. Develop dance choreography\n2. Conduct dance classes\n3. Prepare dancers for performances', '1. Experience in dance\n2. Creativity in choreography\n3. Teaching skills', '2024-07-02 17:16:56', 'Haus of Gaga', 'BS Secondary Education', 'pending', NULL, '2024-07-02'),
(24, 'Bruno', 'Mars', '555-4455', 'mars@gmail.com', 'Stage Manager', 'Amadeo', 'Part Time', 'Manage stage operations during events', '1. Oversee stage setup\n2. Coordinate with technical crew\n3. Ensure smooth execution of performances', '1. Experience in stage management\n2. Strong organizational skills\n3. Ability to work under pressure', '2024-07-02 17:16:56', 'Mars Productions', 'BS Hospitality Management', 'pending', NULL, '2024-07-02'),
(25, 'Alicia', 'Keys', '555-5566', 'keys@gmail.com', 'Music Therapist', 'Bacoor', 'Full Time', 'Provide music therapy sessions', '1. Conduct therapy sessions\n2. Develop therapy plans\n3. Monitor patient progress', '1. Degree in music therapy\n2. Strong communication skills\n3. Empathy and patience', '2024-07-02 17:16:56', 'Keys Therapy', 'BS Psychology', 'pending', NULL, '2024-07-02'),
(26, 'John', 'Legend', '555-6677', 'john@gmail.com', 'Music Librarian', 'Carmona', 'Part Time', 'Manage music collections', '1. Catalog music collections\n2. Assist in music research\n3. Maintain music archives', '1. Degree in library science or music\n2. Organizational skills\n3. Knowledge of music history', '2024-07-02 17:16:56', 'Legend Music', 'BS Information Technology', 'pending', NULL, '2024-07-02'),
(27, 'Miley', 'Cyrus', '555-7788', 'miley@gmail.com', 'Tour Manager', 'Cavite City', 'Full Time', 'Manage music tours', '1. Plan tour logistics\n2. Coordinate with venues\n3. Manage travel arrangements', '1. Experience in tour management\n2. Strong organizational skills\n3. Ability to handle stressful situations', '2024-07-02 17:16:56', 'Cyrus Tours', 'BS Business Management', 'pending', NULL, '2024-07-02'),
(28, 'Harry', 'Styles', '555-8899', 'harry@gmail.com', 'Music Journalist', 'Dasmariñas', 'Part Time', 'Write articles about music and artists', '1. Conduct interviews\n2. Write and edit articles\n3. Research music industry trends', '1. Degree in journalism\n2. Strong writing skills\n3. Knowledge of music industry', '2024-07-02 17:16:56', 'Styles Media', 'AB Journalism', 'pending', NULL, '2024-07-02'),
(29, 'Beyonce', 'Knowles', '555-9900', 'beyonce@gmail.com', 'Music Publicist', 'General Trias', 'Full Time', 'Manage public image of artists', '1. Develop PR strategies\n2. Handle media inquiries\n3. Organize press events', '1. Degree in public relations\n2. Strong communication skills\n3. Experience in music industry', '2024-07-02 17:16:56', 'Parkwood Entertainment', 'BS Business Management', 'pending', NULL, '2024-07-02'),
(30, 'Elton', 'John', '555-0011', 'elton@gmail.com', 'Music Archivist', 'Imus', 'Part Time', 'Preserve and catalog music collections', '1. Maintain music archives\n2. Catalog music materials\n3. Assist researchers', '1. Degree in library science or music\n2. Attention to detail\n3. Knowledge of music history', '2024-07-02 17:16:56', 'Rocket Music', 'BS Information Technology', 'pending', NULL, '2024-07-02'),
(31, 'DESTINE APRIL', 'FORTALIZA', '09457654142', 'destinezoned@gmail.com', 'CHEF', 'Outside Cavite', 'Part Time', 'CHEFE LUTO LUTO', '1. CHEF\r\n2. MAGLUTO\r\n3. MAGHAIN', '1. 1POGI \r\n2. MATANGKAD', '2024-07-03 02:10:59', 'CHEF INC', 'BS Hospitality Management', 'posted', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `address`, `message`, `is_read`, `created_at`) VALUES
(1, 'DESTINE APRIL', 'FORTALIZA', 'destinezoned@gmail.com', '09457654142', '189 remedios st extension, andrea 2 panapaan 5', 'I have a concern, please contact me ASAP.', 0, '2024-07-03 00:59:05'),
(2, 'allysssa', 'tanedo', 'ajtanedo24@gmail.com', '09357653416', '189 remedios st extension, andrea 2 panapaan 5', 'hm is the alumni fee', 1, '2024-07-03 01:43:26'),
(3, 'John Mark', 'Dela Cruz', 'jmdc7737@gmail.com', '09674121386', 'Block 11 Lot 9 Phase 3 Zennia St. Celina Royale Subd.', 'I have a concern. Please contact me ASAP', 0, '2024-07-05 05:56:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `suffix` varchar(255) DEFAULT NULL,
  `dob` date NOT NULL,
  `marital_status` varchar(255) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `family_name` varchar(255) DEFAULT NULL,
  `student_number` varchar(50) NOT NULL,
  `program` varchar(255) NOT NULL,
  `year_graduated` int(11) NOT NULL,
  `admission_year` int(11) NOT NULL,
  `major` varchar(255) DEFAULT NULL,
  `present_employment` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `declined` tinyint(1) NOT NULL DEFAULT 0,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `middle_name`, `suffix`, `dob`, `marital_status`, `gender`, `family_name`, `student_number`, `program`, `year_graduated`, `admission_year`, `major`, `present_employment`, `email`, `password`, `profile_picture`, `facebook`, `instagram`, `linkedin`, `telegram`, `whatsapp`, `status`, `created_at`, `address`, `phone_number`, `resume`, `declined`, `description`) VALUES
(1, 'Destine April', 'Fortaliza', 'Dallo', '-', '2003-10-14', 'Single', 'Female', '-', '202210016', 'BS Information Technology', 2024, 2020, '-', 'IT Support', 'destinezoned@gmail.com', 'johnmark0927', '../uploads/des.jpg', 'https://www.facebook.com/destinezoned', 'https://www.instagram.com/destinezoned/', '#', 'https://t.me/desapr', '#', 1, '2024-07-02 14:13:21', '188 Remedios St. Ext. SMDP Panapaan V, Bacoor City, Cavite', '09152737156', '../uploads/Fortaliza_Resume.pdf', 0, ''),
(2, 'Allyssa Jhones', 'Tañedo', 'Biscocho', '-', '2002-08-24', 'Single', 'Female', '-', '202210051', 'BS Information Technology', 2024, 2020, '-', 'unemployed', 'allyssajhonesbtanedo@gmail.com', 'akosiallyssa', NULL, 'https://www.facebook.com/profile.php?id=100009403441313&mibextid=ZbWKwL', 'https://www.instagram.com/allyssa_jhones?igsh=MWh4bDR4dzRha245ZA==', '#', '#', '#', 1, '2024-07-02 14:13:21', 'B4 L31 Molave st. Camella Homes Seville HabayII Bacoor Cavite', '09319062018', NULL, 0, ''),
(3, 'Danne Kurt', 'Sahagun', 'Carcedo', '-', '2003-10-28', 'Single', 'Male', 'Baluyot', '202210124', 'BS Information Technology', 2024, 2020, '-', 'Data Analysts', 'kurtshgn637@gmail.com', 'dongkey', NULL, 'https://www.facebook.com/aleck.sahagun?mibextid=ZbWKwL', 'https://www.instagram.com/dang_koy?igsh=anI1azVpMjRmZzMz', '#', '#', '#', 1, '2024-07-02 14:13:21', 'Block 15 Lot 34 Phase A Malagasang 1-F Istana Subdivision Imus Cavite', '09685411316', NULL, 0, NULL),
(4, 'Nathaniel', 'Relox', 'Labarda', '-', '2004-07-17', 'Single', 'Male', '-', '202210122', 'BS Information Technology', 2024, 2020, '-', 'Data Analysts', 'jmpogs7@gmail.com', 'kungkuru', NULL, '#', '#', '#', '#', '#', 2, '2024-07-02 14:13:21', 'San Jose Dasma Cavite', '09471069263', NULL, 0, NULL),
(5, 'Renz Andrei', 'Pambuena', 'Ayson', '-', '2004-08-13', 'Single', 'Male', 'Pambuena', '202210118', 'BS Information Technology', 2024, 2020, '-', 'Freelancer', 'aprildestine8@gmail.com', 'zerand2004', NULL, '#', '#', '#', '#', '#', 0, '2024-07-02 14:13:21', 'kaingen kawit cavite', '09672399488', NULL, 0, NULL),
(6, 'Czyrell Gwen', 'Abelita', 'Rodriguez', '-', '2004-04-09', 'Single', 'Female', 'Abelita', '202210349', 'BS Information Technology', 2026, 2022, '-', 'IT Associate', 'czyrellabelita@gmail.com', 'gwen123', NULL, '#', '#', '#', '#', '#', 1, '2024-07-02 14:13:21', '9574 unit b, carsadang bago 1, imus city, cavite', '09912782917', NULL, 0, NULL),
(7, 'John Mark', 'Dela Cruz', 'Cruzada', '-', '2003-09-27', 'Single', 'Male', '-', '202210010', 'BS Information Technology', 2026, 2022, '-', 'Game Developer', 'jmdc7737@gmail.com', 'destinecrush69', '../uploads/jm.jpg', 'https://www.facebook.com/DestineFanboi/', 'https://www.instagram.com/_jjimu4/', '#', 'https://t.me/jjimuu', '#', 1, '2024-07-02 14:13:21', 'B11 L9 P3 Zennia Street, Celina Royale Subdivision, San Nicolas 3, Bacoor, Cavite', '09674121386', NULL, 0, ''),
(8, 'John Andrei', 'Dela Cruz', 'Cruzada', '-', '2010-08-28', 'Single', 'Male', '-', '202210040', 'BS Hospitality Management', 2022, 2018, '-', 'Chef', 'andrei7737@gmail.com', 'andreidelacruz', NULL, '#', '#', '#', '#', '#', 1, '2024-07-02 14:13:21', 'B11 L9 P3 Zennia Street, Celina Royale Subdivision, San Nicolas 3, Bacoor, Cavite', '09493143490', NULL, 0, NULL),
(9, 'Mary Ann', 'Dela Cruz', 'Cruzada', '-', '1975-04-08', 'Single', 'Male', '-', '202210041', 'BS Computer Science', 2014, 2010, '-', 'Supply Manager', 'delacruzmaryann2615@gmail.com', 'maryann2615', NULL, '#', '#', '#', '#', '#', 1, '2024-07-02 14:13:21', 'B11 L9 P3 Zennia Street, Celina Royale Subdivision, San Nicolas 3, Bacoor, Cavite', '09493143490', NULL, 0, NULL),
(10, 'Jonathan', 'Dela Cruz', 'Somera', '-', '1977-11-01', 'Single', 'Male', '-', '202210042', 'BS Entrepreneurship', 2015, 2011, '-', 'Cargo Dealer', 'jojodelacruz@gmail.com', 'jojodelacruz', NULL, '#', '#', '#', '#', '#', 1, '2024-07-02 14:13:21', 'B11 L9 P3 Zennia Street, Celina Royale Subdivision, San Nicolas 3, Bacoor, Cavite', '09334896651', NULL, 0, NULL),
(11, 'Roland', 'Cruzada', 'Rosales', '-', '1968-11-28', 'Single', 'Male', '-', '202210043', 'BS Hospitality Management', 2005, 2001, '-', 'Unemployed', 'reneboy28@gmail.com', 'reneboy28', NULL, '#', '#', '#', '#', '#', 0, '2024-07-02 14:13:21', 'B11 L9 P3 Zennia Street, Celina Royale Subdivision, San Nicolas 3, Bacoor, Cavite', '09334536651', NULL, 0, NULL),
(12, 'Paul', 'Dela Cuesta', 'Talaue', '-', '1989-07-26', 'Single', 'Male', 'Dela Cuesta', '202210099', 'BS Information Technology', 2024, 2020, '-', 'Web Developer', 'talauepauljustin@gmail.com', 'rizz', NULL, '#', '#', '#', '#', '#', 0, '2024-07-02 14:13:21', 'Blk 2 Lot 17 Kings Town, Imus Cavite', '-', NULL, 0, NULL),
(13, 'Ana Rizza', 'Espenida', 'Amar', '-', '2003-10-13', 'Single', 'Female', 'Espenida', '202210150', 'BS Information Technology', 2026, 2022, '-', 'IT Associate', 'anarizzae@gmail.com', 'anarizza', '../uploads/ana.jpg', '#', '#', '#', '#', '#', 1, '2024-07-02 14:13:21', 'Blk 12 Lot 58 Villa Remedios Subd., Salitran 2, Dasma. Cavite', '09067143657', '../uploads/Espenida_CV.pdf', 0, ''),
(14, 'Antonio', 'Espenida', 'Felismino', '-', '1953-05-24', 'Married', 'Male', 'Espenida', '202210160', 'BS Information Technology', 1990, 1986, '-', 'Web Developer', 'antonioe@gmail.com', 'antonio123', NULL, '#', '#', '#', '#', '#', 0, '2024-07-02 14:13:21', 'Blk 12 Lot 58 Villa Remedios Subd., Salitran 2, Dasma. Cavite', '09067143657', NULL, 0, NULL),
(15, 'Ariana', 'Grande', '', '', '2003-10-14', '', 'Female', '', '202210010', 'AB Journalism', 2024, 2020, 'N/A', 'Singer', 'destineaprilfortaliza@gmail.com', '12345678', '../uploads/testimonial-1.jpg', 'google.com', '', '', '', '', 1, '2024-07-03 01:37:56', '189 remedios st extension andrea 2 panapaan 5 bacoor city cavite', '09152737156', '', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `work_experiences`
--

CREATE TABLE `work_experiences` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_experiences`
--

INSERT INTO `work_experiences` (`id`, `user_id`, `company_name`, `job_title`, `start_date`, `end_date`) VALUES
(1, 1, 'Company A', 'Junior Developer', '2024-06-01', '2025-06-01'),
(2, 1, 'Company B', 'IT Support', '2025-07-01', '2026-07-01'),
(3, 2, 'Company C', 'Intern', '2023-01-01', '2023-06-01'),
(4, 3, 'Company D', 'Junior Data Analyst', '2024-01-01', '2025-01-01'),
(5, 3, 'Company E', 'Data Analyst', '2025-02-01', '2026-02-01'),
(6, 4, 'Company F', 'Intern Data Analyst', '2024-01-01', '2024-12-31'),
(7, 4, 'Company G', 'Junior Data Analyst', '2025-01-01', '2025-12-31'),
(8, 5, 'Freelancer', 'Web Developer', '2024-01-01', NULL),
(9, 6, 'Company H', 'IT Associate', '2026-01-01', NULL),
(10, 7, 'Company I', 'Junior Developer', '2024-01-01', '2025-01-01'),
(11, 7, 'Company J', 'Game Developer', '2025-02-01', '2026-02-01'),
(12, 8, 'Restaurant A', 'Intern Chef', '2022-01-01', '2022-12-31'),
(13, 8, 'Restaurant B', 'Chef', '2023-01-01', '2024-01-01'),
(14, 9, 'Company K', 'Supply Manager', '2015-01-01', NULL),
(15, 10, 'Company L', 'Cargo Dealer', '2016-01-01', NULL),
(16, 11, 'Company M', 'Hotel Staff', '2006-01-01', '2007-01-01'),
(17, 12, 'Company N', 'Intern Developer', '2023-01-01', '2023-12-31'),
(18, 12, 'Company O', 'Web Developer', '2024-01-01', NULL),
(19, 13, 'Company P', 'IT Associate', '2026-01-01', '0000-00-00'),
(20, 14, 'Company Q', 'Web Developer', '1991-01-01', NULL),
(21, 15, 'MUSIC INC.', 'Singer', '2020-10-10', '2024-10-10'),
(22, 15, 'SVI', 'editor', '2004-03-12', '2010-02-05'),
(23, 7, 'Jollibee', 'Service Crew', '2020-10-10', '2021-10-10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`Alumni_ID`);

--
-- Indexes for table `alumni_details`
--
ALTER TABLE `alumni_details`
  ADD PRIMARY KEY (`Alumni_ID`),
  ADD UNIQUE KEY `Student_Number` (`Student_Number`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `committee`
--
ALTER TABLE `committee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `featured_alumni`
--
ALTER TABLE `featured_alumni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `work_experiences`
--
ALTER TABLE `work_experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `Alumni_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alumni_details`
--
ALTER TABLE `alumni_details`
  MODIFY `Alumni_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `committee`
--
ALTER TABLE `committee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `featured_alumni`
--
ALTER TABLE `featured_alumni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `work_experiences`
--
ALTER TABLE `work_experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);

--
-- Constraints for table `work_experiences`
--
ALTER TABLE `work_experiences`
  ADD CONSTRAINT `work_experiences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

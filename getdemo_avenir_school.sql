-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 02:39 PM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `getdemo_avenir_school`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `strName` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strEmail` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strPassword` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strPhoto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) NOT NULL DEFAULT '0',
  `strIP` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admission_applications`
--

CREATE TABLE `admission_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade_to_join` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_mobile` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_mobile` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `flag_popup` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admission_applications`
--

INSERT INTO `admission_applications` (`id`, `student_name`, `grade_to_join`, `father_name`, `mother_name`, `mother_mobile`, `father_mobile`, `created_at`, `updated_at`, `flag_popup`) VALUES
(7, 'xyz', 'Grade 1', 'abc', 'def', '9874563210', '8321654987', '2026-11-25 02:12:57', '2026-11-25 02:12:57', 1),
(8, 'pqr', 'Grade 4', 'abc', 'lxy', '9992345465', '6523894562', '2026-11-25 02:14:55', '2026-11-25 02:14:55', 0);

-- --------------------------------------------------------

--
-- Table structure for table `admission_inquiries`
--

CREATE TABLE `admission_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade_apply` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `secondary_contact` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year_of_passing` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id`, `name`, `year_of_passing`, `photo`, `description`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Aarav Shah', '2022', 'alumni/srT4sUYvWURco9MXbaeM5BZTV08BGhhjht4C9rFL.jpg', '<p>My years at Avenir played an important role in shaping the way I learn, communicate and approach new opportunities. The school encouraged me to look beyond textbooks, ask meaningful questions and participate actively in different academic and co-curricular experiences.</p><p>The guidance of my teachers, the friendships I built and the opportunities to take responsibility helped me become more independent and confident. The values and learning habits I developed at Avenir continue to support me as I move forward in my academic journey.</p>', 1, 1, '2026-11-20 03:28:09', '2026-11-20 06:09:37'),
(2, 'Riya Patel', '2021', 'alumni/kVBfQg6Az9HTHA0Al4J7nXmqFk9XCSZAcGnsZOYJ.jpg', '<p>Avenir gave me an environment where I could explore my interests, express my ideas and learn with confidence. Along with academics, the school encouraged creativity, communication, teamwork and participation in activities that helped me discover my strengths.</p><p>What I value most is the support I received from my teachers. They encouraged us to think independently rather than simply follow answers. Those experiences have stayed with me and continue to influence how I approach learning and personal growth.</p>', 2, 1, '2026-11-20 03:29:07', '2026-11-20 06:09:46'),
(3, 'Kabir Mehta', '2020', 'alumni/z0WDOD5QVkX8KQ6N5basOlFM1nlOex69SvRdpVzy.jpg', '<p>My school journey at Avenir was about much more than completing lessons and examinations. It helped me understand the importance of curiosity, discipline and working with others while giving me opportunities to explore different interests.</p><p>Whether it was classroom learning, projects, activities or conversations with teachers, every experience contributed to my growth. I left school with a stronger academic foundation as well as the confidence to adapt to new environments and challenges.</p>', 3, 1, '2026-11-20 03:29:47', '2026-11-20 06:09:57'),
(4, 'Ananya Desai', '2019', 'alumni/EQzIad8jDK6dey5eVXHGateydoCNViwbCuBcmXqg.jpg', '<p>Avenir was a place where I was encouraged to grow both academically and personally. The learning environment gave me the freedom to participate, communicate openly and develop interests beyond the regular curriculum.</p><p>My time at school helped me become more responsible, organised and confident in making decisions. I continue to carry the lessons, friendships and experiences from Avenir with me as I take on new opportunities in life.</p>', 4, 1, '2026-11-20 03:30:42', '2026-11-20 06:10:06');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `head_code` longtext COLLATE utf8mb4_unicode_ci,
  `body_code` longtext COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `image`, `description`, `meta_title`, `meta_keyword`, `meta_description`, `head_code`, `body_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Building Curiosity Beyond the Classroom', 'building-curiosity-beyond-the-classroom', 'blogs/cNTwbZYDiQXQQ5Oza0IufHk3DEeqy8NkYDdhEW7g.jpg', '<h4>Introduction</h4><p>Learning doesn\'t stop when students leave the classroom. True education happens everywhere — through exploration, creativity, observation, and real-world experiences. Encouraging curiosity beyond traditional lessons helps students develop critical thinking skills and a lifelong love of learning.</p><h4>Why Curiosity Matters</h4><p>Curiosity motivates students to ask questions, explore new ideas, and discover solutions independently. It helps them become confident learners who are eager to understand the world around them.</p><h3>Ways to Build Curiosity Beyond the Classroom</h3><h4>1. Explore the Outdoors</h4><p>Nature walks, science experiments, and environmental activities help students understand concepts through real-life experiences.</p><h4>2. Encourage Creative Thinking</h4><p>Art, music, storytelling, and creative projects allow children to express their imagination and discover their talents.</p><h4>3. Learn Through Technology</h4><p>Educational apps, interactive videos, and online learning platforms make education more engaging and accessible.</p><h4>4. Promote Reading Habits</h4><p>Books introduce students to new worlds, cultures, ideas, and perspectives while improving their imagination and vocabulary.</p><h4>5. Make Learning Practical</h4><p>Cooking, gardening, building models, and simple DIY projects turn everyday activities into meaningful learning opportunities.</p><h4>The Role of Parents and Teachers</h4><p>Parents and teachers play an important role in developing curiosity. By encouraging questions, providing learning opportunities, and supporting experimentation, they can help children become independent thinkers.</p><h4>Conclusion</h4><p>Building curiosity beyond the classroom creates opportunities for students to grow academically, socially, and creatively. When children are encouraged to explore, question, and experiment, learning becomes an exciting journey that lasts a lifetime.</p>', 'Building Curiosity Beyond the Classroom | Student Development', 'building curiosity, learning beyond the classroom, student development, experiential learning, creative thinking, lifelong learning, independent learning, modern education, childhood development', 'Discover how building curiosity beyond the classroom encourages independent learning, creativity, critical thinking, exploration, and lifelong student development.', '<meta name=\"robots\" content=\"index, follow\">\r\n\r\n<meta property=\"og:type\" content=\"article\">\r\n\r\n<meta property=\"og:title\" content=\"Building Curiosity Beyond the Classroom\">\r\n\r\n<meta property=\"og:description\" content=\"Explore how learning beyond the classroom inspires curiosity, creativity, independent thinking and lifelong learning.\">\r\n\r\n<meta name=\"twitter:card\" content=\"summary_large_image\">\r\n\r\n<meta name=\"twitter:title\" content=\"Building Curiosity Beyond the Classroom\">', '<script>\r\n    console.log(\"Building Curiosity Blog Loaded Successfully\");\r\n</script>', 1, '2026-11-19 23:32:05', '2026-11-27 00:24:25'),
(2, 'The Power of Creative Learning in Education', 'the-power-of-creative-learning-in-education', 'blogs/Dy6wrUf7aX3sCrGjxC4dlfg9P8L089mpJxTuzls6.jpg', '<h2>Introduction</h2><p>Creative learning is an essential part of modern education. It encourages students to think differently, explore new possibilities, and develop practical skills. Instead of simply memorizing information, students learn by creating, experimenting, and solving real-world problems.</p><h2>Benefits of Creative Learning</h2><ul><li><strong>Improves Problem-Solving:</strong> Students learn to find innovative solutions to challenges.</li><li><strong>Builds Confidence:</strong> Creative activities help students express their ideas confidently.</li><li><strong>Encourages Teamwork:</strong> Group projects teach communication and collaboration.</li><li><strong>Develops Imagination:</strong> Art, music, storytelling, and design improve creativity.</li><li><strong>Supports Independent Thinking:</strong> Students become more comfortable making their own decisions.</li></ul><h2>Fun Creative Learning Activities</h2><ol><li>Drawing and painting competitions.</li><li>Science model-making projects.</li><li>Storytelling and writing activities.</li><li>Group presentations and discussions.</li><li>DIY crafts using recycled materials.</li></ol><h2>How Teachers Can Encourage Creativity</h2><p>Teachers can create an engaging learning environment by:</p><ul><li>Giving students opportunities to share their ideas.</li><li>Encouraging questions and discussions.</li><li>Organizing interactive classroom activities.</li><li>Providing practical learning experiences.</li><li>Appreciating different approaches and solutions.</li></ul><h2>Conclusion</h2><p>Creative learning transforms education into an enjoyable and meaningful experience. By encouraging creativity, schools can help students develop the skills they need to succeed in the future.</p>', 'The Power of Creative Learning in Education | Student Growth', 'creative learning, education, innovative teaching, student development, creative thinking, modern education, learning strategies, student engagement, problem-solving skills', 'Discover how creative learning in education enhances critical thinking, problem-solving skills, imagination, student engagement, and overall academic development.', '<meta name=\"robots\" content=\"index, follow\">\r\n\r\n<meta property=\"og:type\" content=\"article\">\r\n\r\n<meta property=\"og:title\" content=\"The Power of Creative Learning in Education\">\r\n\r\n<meta property=\"og:description\" content=\"Explore how creative learning enhances student engagement, imagination and academic development.\">\r\n\r\n<meta name=\"twitter:card\" content=\"summary_large_image\">\r\n\r\n<meta name=\"twitter:title\" content=\"The Power of Creative Learning in Education\">', '<script>\r\n    console.log(\"Creative Learning Blog Loaded Successfully\");\r\n</script>', 1, '2026-11-19 23:36:10', '2026-11-27 00:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1795592755),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1795592755;', 1795592755),
('laravel-cache-805b5cce9f5449ed42d96f0df0297bf0e10bb37b', 'i:1;', 1795511620),
('laravel-cache-805b5cce9f5449ed42d96f0df0297bf0e10bb37b:timer', 'i:1795511620;', 1795511620);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campuses`
--

CREATE TABLE `campuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campuses`
--

INSERT INTO `campuses` (`id`, `title`, `image`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Smart & AI Enabled Classrooms', 'campus/Unu251QsK51DaxAG6P1zlN4JRcFjkSk4fprEviOf.jpg', 1, 1, '2026-11-18 07:28:13', '2026-11-26 06:01:20'),
(2, 'Science and Skill Labs', 'campus/KMgFvfxtJtgLQy2sO8joOVwzKNyzZCjSDs2BWFtb.jpg', 2, 1, '2026-11-18 07:29:44', '2026-11-26 06:02:12'),
(3, 'Computer Lab', 'campus/VciTK5motvHK1rX4kYNPJMxZcKJnpvqz6okHgBM0.jpg', 3, 1, '2026-11-18 07:29:58', '2026-11-26 06:02:20'),
(4, 'Space Observatory', 'campus/oqXiQSA6dQa71pN3lq5WgVWV1J7TacXYscfzyYYD.jpg', 4, 1, '2026-11-18 07:30:17', '2026-11-26 06:02:38'),
(5, 'Robotics Lab', 'campus/ZkT0AGi6Po8GyMJQkewkXLDVjlHmZTiZYgGAT5du.jpg', 6, 1, '2026-11-18 07:30:33', '2026-11-26 06:03:15'),
(6, 'Auditorium', 'campus/xZqR1yXwbE6QSzQT7uJzPQ23bWJG61M4aoeUffe6.jpg', 5, 1, '2026-11-18 07:30:48', '2026-11-26 06:02:56'),
(7, 'Digital Library', 'campus/RaJCaG9wcn5cdbVZ9EVShIWwAETekKFyouveKxFc.jpg', 7, 1, '2026-11-18 07:31:57', '2026-11-26 06:03:26'),
(8, 'Sports Facilities', 'campus/NwYt8Vv941qNnh3qrXKmmC0HCkOVOKX6XBaEcpXB.jpg', 8, 1, '2026-11-26 06:04:10', '2026-11-26 06:04:10'),
(9, 'First-aid and Counselling Center', 'campus/Phwzj3Xz9uwYiaJXny6TXU892jcxl1J0ropRsf66.jpg', 9, 1, '2026-11-26 06:04:36', '2026-11-26 06:04:36'),
(10, 'School Transport', 'campus/fPpleqIpc5GnVOXo6WDZtErrXLEtVyIqdaLd9ja8.jpg', 10, 1, '2026-11-26 06:05:05', '2026-11-26 06:05:05'),
(11, 'Safe & Secure Campus', 'campus/GqN5R16jFSvCaEa7bdqxjDK0ogaQhVCmYFf4qUkO.jpg', 11, 1, '2026-11-26 06:05:34', '2026-11-26 06:05:34');

-- --------------------------------------------------------

--
-- Table structure for table `career_applications`
--

CREATE TABLE `career_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `application_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_city` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `preferred_grades` text COLLATE utf8mb4_unicode_ci,
  `specialisations` text COLLATE utf8mb4_unicode_ci,
  `other_specialisation` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_department` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_department` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_role` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualifications` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recent_organisation` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cv` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cv_original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cbse_disclosures`
--

CREATE TABLE `cbse_disclosures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `information` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cbse_disclosures`
--

INSERT INTO `cbse_disclosures` (`id`, `category`, `information`, `detail`, `file`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'General Information', 'Name of the School (testing apollo)', 'Avenir International School', NULL, 1, 1, '2026-11-18 07:48:18', '2026-11-18 07:48:18'),
(2, 'General Information', 'Affiliation No. (If Applicable)', 'To be updated', NULL, 2, 1, '2026-11-18 07:48:41', '2026-11-18 07:48:41'),
(3, 'General Information', 'School Code (If Applicable)', 'To be updated', NULL, 3, 1, '2026-11-18 07:49:19', '2026-11-18 07:49:19'),
(4, 'General Information', 'Complete Address with Pincode', 'Avenir International School, Opp. Sadguru Ashram, Club Babylon Road, Sola, Science City, Ahmedabad - 380 060. Gujarat. INDIA.', NULL, 4, 1, '2026-11-18 07:49:32', '2026-11-18 07:49:32'),
(5, 'General Information', 'Principal Name & Qualification', 'To be updated', NULL, 5, 1, '2026-11-18 07:49:49', '2026-11-18 07:49:49'),
(6, 'General Information', 'School Email ID', 'info@avenirschool.com', NULL, 6, 1, '2026-11-18 07:50:14', '2026-11-18 07:50:14'),
(7, 'General Information', 'Contact Details (Landline/Mobile)', '+91 98 77 42 42 42', NULL, 7, 1, '2026-11-18 07:50:37', '2026-11-18 07:50:37'),
(8, 'Documents and Information', 'Copies of affiliation / upgradation letter and recent extension of affiliation, if any', NULL, NULL, 1, 1, '2026-11-18 07:51:00', '2026-11-20 01:27:05'),
(9, 'Documents and Information', 'Copies of societies / trust / company registration / renewal certificate, as applicable', NULL, NULL, 2, 1, '2026-11-18 07:51:34', '2026-11-18 07:51:34'),
(10, 'Documents and Information', 'Copy of No Objection Certificate (NOC) issued, if applicable, by the State Govt. / UT', NULL, NULL, 3, 1, '2026-11-18 07:51:46', '2026-11-18 07:51:46'),
(11, 'Documents and Information', 'Copies of recognition certificate under RTE Act, 2009, and its renewal if applicable', NULL, NULL, 4, 1, '2026-11-18 07:51:58', '2026-11-18 07:51:58'),
(12, 'Documents and Information', 'Copy of valid building safety certificate as per the National Building Code', NULL, NULL, 5, 1, '2026-11-18 07:52:08', '2026-11-18 07:52:16'),
(13, 'Documents and Information', 'Copy of valid fire safety certificate issued by the competent authority', NULL, NULL, 6, 1, '2026-11-18 07:52:27', '2026-11-18 07:52:27'),
(14, 'Documents and Information', 'Copy of the DEO certificate submitted by the school for affiliation / upgradation / extension of affiliation or self-certification by school', NULL, NULL, 7, 1, '2026-11-18 07:52:39', '2026-11-18 07:52:39'),
(15, 'Documents and Information', 'Copies of valid water, health and sanitation certificates', NULL, NULL, 8, 1, '2026-11-18 07:52:50', '2026-11-18 07:52:50'),
(16, 'Result and Academics', 'Fee structure of the school', NULL, NULL, 1, 1, '2026-11-18 07:53:01', '2026-11-18 07:53:01'),
(17, 'Result and Academics', 'Annual academic calendar', NULL, NULL, 2, 1, '2026-11-18 07:53:11', '2026-11-18 07:53:11'),
(18, 'Result and Academics', 'List of School Management Committee (SMC)', NULL, NULL, 3, 1, '2026-11-18 07:53:22', '2026-11-18 07:53:22'),
(19, 'Result and Academics', 'List of Parents Teachers Association (PTA) members', NULL, NULL, 4, 1, '2026-11-18 07:53:32', '2026-11-18 07:53:32'),
(20, 'General Information', 'Last three-year result of the board examination as per applicability', NULL, NULL, 5, 1, '2026-11-18 07:53:46', '2026-11-18 07:53:46');

-- --------------------------------------------------------

--
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inquiry_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail_sent` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `education_details`
--

CREATE TABLE `education_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_staff`
--

CREATE TABLE `faculty_staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `detailed_description` longtext COLLATE utf8mb4_unicode_ci,
  `qualification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'About Avenir',
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'About Avenir', 'Where is Avenir International School located?', 'Avenir is located behind Club Babylon, near Science City, Ahmedabad. The full address and directions are on our Contact Us page.', 1, 1, '2026-09-30 05:45:14', '2026-11-18 07:45:20'),
(2, 'About Avenir', 'Which curriculum does Avenir follow?', 'Avenir follows the CBSE curriculum, aligned with NEP 2020, as its principal academic and assessment framework. Cambridge International Education enriches the way subjects are taught at every stage, through selected Cambridge resources and Cambridge-inspired methods of inquiry, research and critical thinking.', 2, 1, '2026-11-18 04:14:19', '2026-11-18 07:39:14'),
(3, 'About Avenir', 'Is Cambridge offered as a separate stream?', 'No. Cambridge is woven into the CBSE curriculum, so every student follows one coherent academic path. Students appear for the CBSE board examinations in Grades 10 and 12.', 3, 1, '2026-11-18 04:15:02', '2026-11-18 04:15:02'),
(4, 'About Avenir', 'What makes Avenir distinctive?', 'Three Signature Programs, Space Gurukul, Kiddopreneur and MoneyWise, each have their own syllabus and a regular place on the timetable, alongside six Enrichment Programs. Holistic development rooted in the Indian Knowledge System is part of everyday learning, and a student-to-teacher ratio of 1:10 allows every child to be known well.', 4, 1, '2026-11-18 04:15:26', '2026-11-18 04:15:26'),
(5, 'Admissions', 'When does the admission window open at Avenir International School?', 'Applications for the new academic year usually open in August and are accepted on a rolling basis until all seats are filled.', 1, 1, '2026-11-18 04:15:57', '2026-11-18 07:45:58'),
(6, 'Admissions', 'What are the age criteria for Nursery admission and other grades?', 'A child must have completed 3 years for Nursery, 4 years for Junior KG, 5 years for Senior KG and 6 years for Grade 1, on or before 1st June of the year in which the academic session begins.\r\n\r\nFor Grades 2 to 8, admission follows age-appropriate progression from the previous grade.', 2, 1, '2026-11-18 04:16:23', '2026-11-18 07:46:15'),
(7, 'Admissions', 'What is the admission process?', 'You can review Admission Process on our Admission Criteria & Process page.', 3, 1, '2026-11-18 04:16:42', '2026-11-18 07:46:25'),
(8, 'Admissions', 'Is there an entrance test?', 'Admission to our Pre-Primary and foundational years involves a casual interaction session. For senior grades, applicants may be asked to undergo a dedicated evaluation process.', 4, 1, '2026-11-18 04:17:04', '2026-11-18 07:46:40'),
(9, 'Admissions', 'Can students from other boards apply?', 'Yes. Students from CBSE, ICSE, the Gujarat State Board and other recognised boards are welcome to apply. Admission depends on the age criteria, the previous school\'s records and the availability of seats.', 5, 1, '2026-11-18 04:17:28', '2026-11-18 07:46:49'),
(10, 'Admissions', 'How can we contact the admissions team?', 'Submit an admission enquiry online and our team will be in touch. You can also call us at +91 98 77 42 42 42 or write to info@avenirschool.com', 6, 1, '2026-11-18 04:18:08', '2026-11-18 07:46:58'),
(11, 'Fees and Transport', 'Where can we find the fee structure?', 'The fee structure is shared by the admissions team and published on our CBSE Disclosure page.', 1, 1, '2026-11-18 07:43:28', '2026-11-18 07:43:28'),
(12, 'Fees and Transport', 'Does Avenir provide transport?', 'Yes, the school provides transportation for students of all grades. Details about transportation facility will be shared by our admissions team at the time of admission.', 2, 1, '2026-11-18 07:43:45', '2026-11-18 07:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_images`
--

CREATE TABLE `gallery_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo_gallery_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_images`
--

INSERT INTO `gallery_images` (`id`, `photo_gallery_id`, `image`, `created_at`, `updated_at`) VALUES
(9, 1, 'gallery/1/xouXrF1dOApLckvy0bnp551Emjqon0ZqocpUVnRc.jpg', '2026-11-18 07:55:10', '2026-11-18 07:55:10'),
(10, 1, 'gallery/1/6wvd3BfozoWTbexHyERF1kW6FNYUEPbOocfJJFUF.jpg', '2026-11-18 07:55:10', '2026-11-18 07:55:10'),
(11, 1, 'gallery/1/8hp5cUAHuxa9s2UqJSQRf913XJv80vHpVNiSzCky.jpg', '2026-11-18 07:55:10', '2026-11-18 07:55:10'),
(12, 1, 'gallery/1/RHcSFTpB6snhn501oubwVIsmsoQTSXbf2rAn9FC7.jpg', '2026-11-18 07:55:10', '2026-11-18 07:55:10'),
(13, 2, 'gallery/2/wI4gQsECvmcMgyloiRNwXSuYyPqL60MtMvEVisjB.jpg', '2026-11-18 07:55:59', '2026-11-18 07:55:59'),
(14, 2, 'gallery/2/1gjziS9ySpIUrUS1jm93ymkfqV2j42y3Lea3HGtu.jpg', '2026-11-18 07:55:59', '2026-11-18 07:55:59'),
(15, 2, 'gallery/2/NWWtpTZ2NUtNGHQKzbH1aCzoaZTWYArr2krXMDmA.jpg', '2026-11-18 07:55:59', '2026-11-18 07:55:59'),
(16, 2, 'gallery/2/X9hKRB8M7uSuNXm1sEDrjtSY8EX22AFtd0kNoIOV.jpg', '2026-11-18 07:55:59', '2026-11-18 07:55:59');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mail_settings`
--

CREATE TABLE `mail_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mailer` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smtp',
  `host` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `port` int(10) UNSIGNED DEFAULT NULL,
  `username` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` text COLLATE utf8mb4_unicode_ci,
  `encryption` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_address` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_name` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mail_settings`
--

INSERT INTO `mail_settings` (`id`, `mailer`, `host`, `port`, `username`, `password`, `encryption`, `from_address`, `from_name`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'mail.getdemo.in', 587, 'info@getdemo.in', 'eyJpdiI6IkxJRHBpZk54bytYVGNoL243cU4vZ3c9PSIsInZhbHVlIjoiN3pwNnlmSTNxVnFGMmR2bjhIZHBmQT09IiwibWFjIjoiMmZiOWU2NzA5Y2U0ZTJiOGY5NjE2ZTU1MjkzMTA0YzgxYjRhZDkyNWU0YzQyMGNmY2FhZDdiMGVhNjc5NzM2NyIsInRhZyI6IiJ9', 'tls', 'info@getdemo.in', 'Avenir International School', '2026-11-19 03:16:45', '2026-11-19 03:16:45');

-- --------------------------------------------------------

--
-- Table structure for table `meta_data`
--

CREATE TABLE `meta_data` (
  `id` int(11) NOT NULL,
  `pagename` varchar(50) NOT NULL,
  `h1tag` text,
  `h1taggrey` text,
  `metaTitle` varchar(100) DEFAULT NULL,
  `metaKeyword` varchar(2000) DEFAULT NULL,
  `metaDescription` varchar(8000) DEFAULT NULL,
  `head` text,
  `body` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `meta_data`
--

INSERT INTO `meta_data` (`id`, `pagename`, `h1tag`, `h1taggrey`, `metaTitle`, `metaKeyword`, `metaDescription`, `head`, `body`, `created_at`, `updated_at`) VALUES
(1, 'home', NULL, NULL, 'Avenir International School | Inspiring Future Leaders', 'Avenir International School, international school, quality education, school admissions, student development, academic excellence, modern education', '<p>Avenir International School provides a nurturing learning environment focused on academic excellence, creativity, holistic development and preparing students for a brighter future.</p>', '<meta name=\"robots\" content=\"index, follow\">\r\n\r\n<meta property=\"og:type\" content=\"website\">\r\n\r\n<meta property=\"og:title\"\r\n      content=\"Avenir International School | Inspiring Future Leaders\">\r\n\r\n<meta property=\"og:description\"\r\n      content=\"Discover quality education and holistic student development at Avenir International School.\">\r\n\r\n<meta name=\"twitter:card\" content=\"summary_large_image\">\r\n\r\n<meta name=\"twitter:title\"\r\n      content=\"Avenir International School\">\r\n\r\n<meta name=\"twitter:description\"\r\n      content=\"Inspiring young minds and empowering future leaders.\">', '<script>\r\n    console.log(\"Home page SEO body code loaded successfully.\");\r\n</script>', '2021-06-09 08:31:40', '2026-11-26 23:08:03'),
(2, 'Our Story', NULL, NULL, 'Our Story | Avenir International School Ahmedabad', 'Avenir International School, Our Story, international school Ahmedabad, CBSE school Ahmedabad, Cambridge International Education, school vision, school mission, holistic education, quality education, student development', '<p>Discover the story of Avenir International School, Ahmedabad, and its vision to nurture young minds through academic excellence, strong values, innovative learning and holistic development.</p>', '<meta name=\"robots\" content=\"index, follow\">\r\n\r\n<meta property=\"og:type\" content=\"website\">\r\n\r\n<meta property=\"og:title\" content=\"Our Story | Avenir International School\">\r\n\r\n<meta property=\"og:description\" content=\"Discover our vision, values and commitment to educational excellence.\">\r\n\r\n<meta name=\"twitter:card\" content=\"summary_large_image\">\r\n\r\n<meta name=\"twitter:title\" content=\"Our Story | Avenir International School\">\r\n\r\n<meta name=\"twitter:description\" content=\"Discover the journey and vision of Avenir International School.\">', '<script>\r\n    console.log(\"Our Story page SEO loaded successfully.\");\r\n</script>', '2021-06-09 08:31:40', '2026-11-26 08:11:29'),
(3, 'vision-mission', NULL, NULL, 'Vision & Mission | Avenir International School', 'Avenir International School, vision and mission, quality education, holistic development, academic excellence, innovative learning, student development, future-ready education, global citizenship', '<p>Discover Avenir International School\'s vision and mission to inspire curiosity, nurture creativity, promote academic excellence, and develop responsible global citizens.</p><p>&nbsp;</p>', 'test', '<script>\r\n    console.log(\"Vision and Mission Page Loaded Successfully\");\r\n</script>', '2021-06-09 08:32:23', '2026-11-27 01:10:47'),
(4, 'why-choose', NULL, NULL, 'Why Choose Avenir International School | Quality Education', 'test', '<p>test why choose avenir why choose avenir why choose avenir</p>', 'test', NULL, '2021-06-09 08:32:23', '2026-11-27 01:11:24'),
(5, 'director', NULL, NULL, 'Director\'s Message | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 08:32:54', '2026-11-27 01:11:50'),
(6, 'accreditations-affiliations', NULL, NULL, 'Accreditations & Affiliations | Avenir International School', 'test', '<p>testtest</p>', 'test', NULL, '2021-06-09 08:34:25', '2026-11-27 01:12:24'),
(7, 'alumini', NULL, NULL, 'Alumni | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:34:25', '2026-11-27 01:13:00'),
(8, 'curriculum-overview', NULL, NULL, 'Curriculum Overview | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:35:26', '2026-11-27 01:13:28'),
(9, 'academic-approach', NULL, NULL, 'Academic Approach | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:35:26', '2026-11-27 01:13:55'),
(10, 'pre-primary', NULL, NULL, 'Pre-Primary Education | Avenir International School', 'test', '<p>test</p>', 'test', 'test', '2021-06-09 08:36:26', '2026-11-27 01:14:17'),
(11, 'primary-middle', NULL, NULL, 'Primary & Middle School | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:36:26', '2026-11-27 01:15:01'),
(12, 'secondary', NULL, NULL, 'Secondary Education | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:36:56', '2026-11-27 01:15:43'),
(13, 'senior-secondary', NULL, NULL, 'Senior Secondary Education | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 13:09:35', '2026-11-27 01:16:00'),
(14, 'campus', NULL, NULL, 'School Campus & Facilities | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 13:09:35', '2026-11-27 01:16:33'),
(15, 'signature-program', NULL, NULL, 'Signature Programs | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 13:09:35', '2026-11-27 01:17:09'),
(16, 'apply-admission', NULL, NULL, 'Apply for Admission | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 13:09:35', '2026-11-27 01:17:36'),
(17, 'schedule-visit', NULL, NULL, 'Schedule a School Visit | Avenir International School', 'test', '<p>test</p>', NULL, NULL, '2021-06-09 13:09:35', '2026-11-27 01:18:10'),
(18, 'criteria-process', NULL, NULL, 'Admission Criteria & Process | Avenir International School', 'test', '<p>test</p>', 'test', NULL, '2021-06-09 08:31:40', '2026-11-27 01:18:54'),
(19, 'faqs', NULL, NULL, 'Frequently Asked Questions | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-26 11:05:04', '2026-11-27 01:19:13'),
(20, 'cbsc', NULL, NULL, 'CBSE Curriculum | Avenir International School', 'Cbsc', NULL, NULL, NULL, '2026-11-26 11:05:04', '2026-11-27 01:19:49'),
(21, 'photo-gallery', NULL, NULL, 'Photo Gallery | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-26 11:06:06', '2026-11-27 01:20:13'),
(22, 'video-gallery', NULL, NULL, 'Video Gallery | Avenir International School', 'testrt', NULL, NULL, NULL, '2026-11-26 11:06:06', '2026-11-27 01:20:37'),
(23, 'announcement', NULL, NULL, 'School Announcements | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-26 11:06:19', '2026-11-27 01:21:29'),
(24, 'career', NULL, NULL, 'Career Opportunities | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-26 11:06:19', '2026-11-27 01:21:58'),
(25, 'contact-us', NULL, NULL, 'Contact Us | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-27 05:43:22', '2026-11-27 01:22:25'),
(26, 'blog', NULL, NULL, 'Education Blog & Insights | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-27 05:43:22', '2026-11-27 01:23:09'),
(27, 'announcement.show', NULL, NULL, 'Announcement Details | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-27 05:43:40', '2026-11-27 01:23:39'),
(28, 'terms-conditions', NULL, NULL, 'Terms & Conditions | Avenir International School', 'test', NULL, NULL, NULL, '2026-11-27 05:43:40', '2026-11-27 01:24:38'),
(29, 'privacy-policy', NULL, NULL, 'Privacy Policy | Avenir International School', 'test Privacy-policy', NULL, NULL, NULL, '2026-11-27 05:43:57', '2026-11-27 01:25:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_01_000001_add_profile_fields_to_users_table', 1),
(5, '2025_01_01_000002_create_sliders_table', 1),
(6, '2025_01_01_000003_create_principal_messages_table', 1),
(7, '2025_01_01_000004_create_photo_galleries_table', 1),
(8, '2025_01_01_000005_create_gallery_images_table', 1),
(9, '2025_01_01_000006_create_video_galleries_table', 1),
(10, '2025_01_01_000007_create_faqs_table', 1),
(11, '2025_01_01_000008_create_testimonials_table', 1),
(12, '2025_01_01_000009_create_news_events_table', 1),
(13, '2026_09_19_101824_create_admins_table', 1),
(14, '2026_09_21_000001_create_education_details_table', 1),
(15, '2026_09_21_000002_create_faculty_staff_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `news_events`
--

CREATE TABLE `news_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('news','event','announcement') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'news',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_events`
--

INSERT INTO `news_events` (`id`, `type`, `title`, `slug`, `description`, `image`, `event_date`, `location`, `status`, `created_at`, `updated_at`) VALUES
(1, 'event', 'Annual Cultural Fest – Utsav 2026', 'annual-cultural-fest-utsav-2026', '<p>Avenir International School is delighted to announce its Annual Cultural Fest – Utsav 2026, a vibrant celebration of creativity, talent, culture, and artistic expression. The event aims to provide students with a wonderful platform to showcase their abilities, explore their interests, and build confidence through various cultural and creative activities.</p><p>The celebration will feature a variety of exciting performances, including dance, music, singing, drama, storytelling, art exhibitions, and traditional cultural presentations. Students from different classes will participate enthusiastically and demonstrate their unique talents through engaging performances and creative presentations.</p><p>The event will also include special performances, interactive activities, and exciting opportunities for students to express their creativity and work together as a team.</p><p>Parents, teachers, and distinguished guests are warmly invited to join us in celebrating the achievements and talents of our students. Your presence and encouragement will make this occasion even more memorable.</p><p><strong>Event Details:</strong></p><ul><li><strong>Event Name:</strong> Annual Cultural Fest – Utsav 2026</li><li><strong>Date:</strong> 15th December 2026</li><li><strong>Time:</strong> 10:00 AM onwards</li><li><strong>Venue:</strong> School Auditorium</li><li><strong>Organized By:</strong> Avenir International School</li></ul><p>We look forward to celebrating this special occasion with everyone!</p>', 'news-events/LZkoqsdcXmvSoUM483Y44uCMBsuLcoX72z8TJuJp.jpg', '2026-10-01', 'Maninagar', 1, '2026-09-30 05:40:52', '2026-11-18 08:08:42'),
(2, 'news', 'Annual Sports Day Celebration at Avenir International School', 'annual-sports-day-celebration-at-avenir-international-school', '<p>Avenir International School proudly celebrated its Annual Sports Day with great enthusiasm, energy, and excitement. The event brought together students, teachers, parents, and school management to celebrate the spirit of sportsmanship, teamwork, discipline, and healthy competition.</p><p>The programme commenced with a welcome address, followed by an impressive march-past by students representing their respective houses. Various sporting events, including running races, relay races, fun games, team competitions, and athletic activities, were organized for different age groups.</p><p>Students participated wholeheartedly and demonstrated remarkable talent, determination, confidence, and team spirit throughout the event. The audience enthusiastically encouraged the participants, creating a lively and motivating atmosphere on the school grounds.</p><p>The highlight of the celebration was the prize distribution ceremony, where winners and outstanding performers were recognized with medals, certificates, and trophies for their achievements.</p><p>The school management appreciated the efforts of all participants, teachers, coaches, and organizers for making the event a grand success. The celebration concluded with a vote of thanks, leaving everyone with wonderful memories and valuable lessons about teamwork, perseverance, and the importance of physical fitness.</p><p>The school continues to encourage students to participate in sports and extracurricular activities as an essential part of their overall growth and development.</p>', 'news-events/1KeIHPVdNkLc9HEG4moPpaeagKWMVizCLIQpoZmx.jpg', NULL, NULL, 1, '2026-11-18 06:05:50', '2026-11-18 08:07:43'),
(3, 'announcement', 'Admissions Open for Academic Year 2027–28 (Apollo testing)', 'admissions-open-for-academic-year-2027-28-apollo-testing', '<p>Avenir International School is pleased to announce that admissions are now open for the Academic Year 2027–28. Parents seeking a nurturing, future-focused and engaging learning environment for their children are invited to begin the admission process.</p><p>At Avenir, learning extends beyond conventional academics. Our approach encourages students to think independently, communicate confidently, explore their interests and develop the skills required for an evolving world.</p><h2><strong>Admission Process</strong></h2><p>Families interested in joining Avenir International School can submit the online admission application through the school website. Once the application is received, our admissions team will connect with parents and guide them through the next stage of the process.</p><ul><li>Complete the online admission application form.</li><li>Submit the required student and parent information.</li><li>Our admissions team will review the submitted details.</li><li>Parents will be contacted regarding the next steps.</li></ul><h2><strong>Discover the Avenir Experience</strong></h2><p>Parents are also welcome to schedule a campus visit to explore the school environment, learning spaces and facilities while understanding more about Avenir’s educational approach.</p><blockquote><p><i>Every admission begins with understanding the child, the family and the learning journey ahead.</i></p></blockquote><p>For further information regarding admissions, curriculum or campus visits, parents can contact the school’s admissions team through the enquiry section of the website.</p>', 'news-events/RE0lQaCMIVf8rpXkQYSlp4HYZQ9tyqwGEMbwoyDz.jpg', NULL, NULL, 1, '2026-11-18 08:00:30', '2026-11-18 08:01:55'),
(4, 'announcement', 'Parent Orientation Programme for the New Academic Session', 'parent-orientation-programme-for-the-new-academic-session', '<p>We are delighted to announce the Parent Orientation Programme for the New Academic Session. This programme is specially organized to welcome parents and provide them with a comprehensive overview of the school\'s vision, educational approach, academic curriculum, teaching methodologies, and various activities planned for the upcoming academic year.</p><p>During the orientation session, parents will have the opportunity to interact with the school management, principal, and teachers to understand the school\'s academic framework, classroom practices, student development initiatives, assessment procedures, discipline policies, and co-curricular activities. Important information regarding school timings, attendance, communication channels, and parent-school coordination will also be shared.</p><p>The programme aims to establish a strong and meaningful partnership between parents and the school, ensuring a supportive, engaging, and positive learning environment for every student. We believe that active communication and collaboration between parents and educators play a vital role in shaping a child\'s academic journey and overall personality development.</p><p>We warmly invite all parents to participate in this orientation programme and be a part of our journey towards another successful and enriching academic session. Your presence and valuable involvement will help us work together to provide our students with the best opportunities to learn, grow, and achieve excellence.</p>', 'news-events/jGNhaX2AlJcgt8omZN4H5Gtt8S9MhbA32Q31DP4g.jpg', NULL, NULL, 1, '2026-11-18 08:04:31', '2026-11-18 08:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `page_metas`
--

CREATE TABLE `page_metas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `head_code` longtext COLLATE utf8mb4_unicode_ci,
  `body_code` longtext COLLATE utf8mb4_unicode_ci,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_metas`
--

INSERT INTO `page_metas` (`id`, `page_key`, `page_name`, `description`, `meta_title`, `meta_keyword`, `meta_description`, `head_code`, `body_code`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'privacy-policy', 'Privacy Policy', '<h2>Privacy Policy</h2><p>Avenir International School respects the privacy of parents, guardians, students, prospective families, job applicants and other visitors who use our website. This Privacy Policy explains the kinds of personal information that may be collected through the website, the purposes for which it may be used, and the choices available to individuals who share that information.</p><p>We encourage you to read this policy before submitting an admission enquiry, completing an application, contacting the school or using other website facilities.</p><p>&nbsp;</p><h3><strong>Information We Collect</strong></h3><p>The information collected depends on how you interact with Avenir International School and which website forms or services you use.</p><h4><strong>1.1 Information You Provide</strong></h4><ul><li>Name, email address, telephone number and city or address details.</li><li>Parent or guardian contact details submitted with an admission enquiry.</li><li>Student name, age, grade and other admission-related information where requested.</li><li>Messages, feedback and information entered into contact or enquiry forms.</li><li>Qualifications, work experience, preferred role and CV uploaded through the Career page.</li><li>Other documents or details voluntarily submitted for an identified school-related purpose.</li></ul><h4><strong>1.2 Technical Information</strong></h4><p>When the website is accessed, technical information such as browser type, device information, IP address and basic usage or security logs may be processed by the website or its hosting and security providers, depending on the services configured.</p><h3><strong>&nbsp;How Information Is Used</strong></h3><p>Personal information received through the website may be used only for relevant school-related and operational purposes, as applicable.</p><ol><li><strong>Responding to enquiries:</strong> Contacting individuals who request information about the school.</li><li><strong>Admissions:</strong> Communicating with parents or guardians and reviewing admission-related information.</li><li><strong>Recruitment:</strong> Evaluating teaching and non-teaching applications and contacting suitable applicants.</li><li><strong>School communication:</strong> Sharing relevant information or updates requested by the individual.</li><li><strong>Website operation:</strong> Maintaining functionality, troubleshooting errors and helping protect website security.</li><li><strong>Legal requirements:</strong> Complying with applicable obligations or responding to lawful requests where necessary.</li></ol><p>We share personal information for unrelated purposes only where we have a lawful basis to do so.</p><p>&nbsp;</p><h3><strong>&nbsp;Information Relating to Children</strong></h3><p>Because Avenir International School serves children, information concerning prospective or enrolled students requires particular care. Parents or legal guardians should provide student-related information through the school\'s authorised channels and only when needed for an admission or other legitimate school-related purpose.</p><h4><strong>3.1 Parents and Guardians</strong></h4><ul><li>Provide accurate information concerning the child for whom you are responsible.</li><li>Avoid uploading unnecessary identity documents or sensitive information through general enquiry forms.</li><li>Contact the school if submitted student information needs correction or review.</li></ul><p>Handling of children\'s personal information is subject to applicable legal requirements, including any consent or verification requirements that apply to the particular activity.</p><p>&nbsp;</p><h3><strong>&nbsp;Consent and Your Choices</strong></h3><p>Where we need your consent to collect or use personal information, we explain what information we need and why, and obtain your consent before proceeding. Submitting a form does not give us permission to use that information for unrelated purposes.</p><p>Individuals may contact the school to ask questions about an enquiry, withdraw consent where legally available, or request that optional communications stop. Some information may still need to be retained or processed where permitted or required by applicable law.</p><p>&nbsp;</p><h3><strong>&nbsp;Sharing of Personal Information</strong></h3><p>Information may need to be accessed by authorised school personnel who handle admissions, enquiries, recruitment or website administration.</p><p>Depending on the school\'s arrangements, relevant service providers may also process information for hosting, technical support, communications or secure document handling.</p><h4><strong>5.1 Circumstances for Sharing</strong></h4><ul><li>With authorised team members for the purpose for which the information was submitted.</li><li>With service providers acting on the school\'s instructions, subject to appropriate safeguards.</li><li>With competent authorities when disclosure is legally required or otherwise permitted by law.</li></ul><p>We share personal information for unrelated purposes only where we have a lawful basis to do so.</p><p>&nbsp;</p><h3><strong>&nbsp;Data Security</strong></h3><p>We use reasonable technical and organisational measures to protect your personal information against unauthorised access, alteration, disclosure or loss.</p><p>These may include access controls, secure website configurations and appropriate handling of documents.</p><p>No internet-based system can be guaranteed to be completely secure. Users should avoid submitting passwords, payment credentials or unnecessary confidential documents through general website forms.</p><p>&nbsp;</p><h3><strong>&nbsp;Retention of Information</strong></h3><p>We keep personal information only for as long as it is reasonably needed for its stated purpose, or for a longer period where an applicable legal or regulatory obligation requires it.</p><ul><li>Admission enquiries may be retained for follow-up and related administrative needs.</li><li>Career applications may be kept for recruitment-related purposes under the school\'s applicable retention practices.</li><li>Technical and security logs may be retained for troubleshooting, protection and compliance purposes.</li></ul><h3><strong>&nbsp;Cookies and Website Technologies</strong></h3><p>The website and any enabled third-party services may use cookies or similar technologies to support site functions, understand usage or maintain security.</p><h4><strong>8.1 Managing Cookies</strong></h4><p>Most browsers allow users to review, block or delete cookies through browser settings. Disabling necessary cookies may affect certain website features.</p><h3><strong>&nbsp;Third-Party Links and Services</strong></h3><p>Our website may include links to third-party websites, educational resources, social media platforms or external services.</p><p>Their privacy practices are controlled by their respective operators, and users should review those policies before providing personal information.</p><p>Avenir International School does not control the information practices of independent third-party websites linked from this site.</p><h3><strong>&nbsp;Access, Correction and Privacy Requests</strong></h3><p>Subject to applicable law, individuals may have rights or options concerning personal information, such as requesting access to certain information, asking for corrections, seeking erasure, withdrawing consent or raising a grievance.</p><h4><strong>10.1 How to Make a Request</strong></h4><ol><li>Contact the school using the details below.</li><li>Describe the information or privacy issue clearly.</li><li>Provide information reasonably needed to verify that the request is authorised.</li><li>The school will review the request in accordance with applicable law and its established procedures.</li></ol><p>Requests relating to a child\'s information should be made by a parent, legal guardian or other duly authorised person, as applicable.</p><h3><strong>&nbsp;Changes to This Privacy Policy</strong></h3><p>This Privacy Policy may be revised to reflect changes in the school\'s website, information practices or legal requirements.</p><h3><strong>&nbsp;Contact Information</strong></h3><p>For questions or requests relating to this Privacy Policy or personal information submitted through the website, please contact Avenir International School.</p><h4><strong>Avenir International School</strong></h4><p><strong>Address:</strong> Behind Club Babylon, near Science City, Ahmedabad, Gujarat, India.</p><p><strong>Email:</strong> <a href=\"mailto:info@avenirschool.com\"><strong>info@avenirschool.com</strong></a></p><p><strong>Phone:</strong> <a href=\"tel:+919877424242\"><strong>+91 98 77 42 42 42</strong></a></p><p>Please use official school communication channels when sharing personal information or making a privacy-related request.</p><p>&nbsp;</p>', 'privacy-policy', 'Meta keyword', 'testing', NULL, NULL, 1, '2026-11-20 09:38:37', '2026-11-25 04:11:30'),
(2, 'terms-and-conditions', 'Terms & Conditions', '<h2>Terms &amp; Conditions</h2><p>Welcome to the official website of Avenir International School. These Terms &amp; Conditions outline the guidelines, responsibilities and conditions applicable to visitors, parents, guardians, prospective students, job applicants and other users accessing our website.</p><p>By accessing or using this website, you acknowledge that you have read and understood these Terms &amp; Conditions and agree to comply with them.</p><p>We encourage all visitors to review these terms carefully before using the website, submitting information or accessing any of its services.</p><h3><strong>&nbsp;General Information</strong></h3><p>Avenir International School is an educational institution located in Ahmedabad, Gujarat. Our website is designed to provide information about the school\'s educational philosophy, academic curriculum, programs, facilities, admissions, career opportunities and other school-related activities.</p><p>The information published on this website is intended for general awareness and communication purposes. While we strive to maintain accurate and updated information, certain details may change in accordance with institutional decisions, educational requirements and applicable regulations.</p><h4><strong>1.1 Purpose of the Website</strong></h4><p>The website provides visitors with access to information and services including:</p><ul><li>Information about Avenir International School and its educational vision.</li><li>Academic curriculum, teaching methodologies and educational programs.</li><li>Admission eligibility criteria, procedures and enquiry facilities.</li><li>Details of school facilities, infrastructure and extracurricular activities.</li><li>Career opportunities and online job application facilities.</li><li>School announcements, updates and relevant public disclosures.</li></ul><h3><strong>&nbsp;Acceptance of Terms</strong></h3><p>By accessing, browsing or using any part of this website, you agree to use it responsibly and in accordance with these Terms &amp; Conditions and applicable laws.</p><p>If you do not agree with any provision of these terms, you should discontinue using the affected website services.</p><p>Parents and guardians accessing this website on behalf of their children are responsible for ensuring that any information submitted is accurate and provided with appropriate authority.</p><h3><strong>&nbsp;Website Content and Accuracy</strong></h3><p>Avenir International School makes reasonable efforts to ensure that the information displayed on this website is accurate, relevant and regularly reviewed.</p><p>However, the website may occasionally contain outdated information, technical inaccuracies or typographical errors. The school reserves the right to correct or update such information without prior notice.</p><h4><strong>3.1 Information Subject to Change</strong></h4><p>The following details may be revised from time to time:</p><ul><li>Academic programs, curriculum information and teaching methodologies.</li><li>Admission dates, procedures and eligibility requirements.</li><li>School facilities, activities and enrichment programs.</li><li>Fee-related information, where published.</li><li>Events, announcements and school calendars.</li><li>Recruitment opportunities and job requirements.</li></ul><p>Visitors are encouraged to contact the school directly when confirmation of any specific information is required.</p><h3><strong>&nbsp;Acceptable Use of the Website</strong></h3><p>Visitors are welcome to use the website for lawful purposes relating to education, admissions, school information and communication with Avenir International School.</p><h4><strong>4.1 Permitted Activities</strong></h4><p>Users may:</p><ul><li>Browse publicly available school information.</li><li>Submit genuine admission enquiries.</li><li>Apply for available career opportunities.</li><li>Access publicly available documents and school disclosures.</li><li>Contact the school using its official communication channels.</li></ul><h4><strong>4.2 Prohibited Activities</strong></h4><p>Users must not:</p><ol><li>Use the website for unlawful, fraudulent or misleading purposes.</li><li>Submit false or inaccurate information, or impersonate another person when completing a form.</li><li>Attempt unauthorised access to restricted areas, servers or databases.</li><li>Upload or transmit harmful software, malicious code or disruptive content.</li><li>Interfere with the normal functioning, performance or security of the website.</li><li>Reproduce or commercially exploit protected website content without appropriate permission.</li></ol><p>The school may restrict access to website services where misuse or a security risk is identified, subject to applicable law.</p><h3><strong>&nbsp;Admission Enquiries and Applications</strong></h3><p>The admission-related information available on this website is intended to help parents and guardians understand the school\'s admission criteria, procedures and requirements.</p><p>Submission of an admission enquiry or online application does not guarantee admission to Avenir International School.</p><h4><strong>5.1 Admission Procedure</strong></h4><p>Admission enquiries and applications may involve the following stages, as applicable:</p><ol><li><strong>Enquiry:</strong> Parents or guardians submit an admission enquiry through the website or contact the admissions team.</li><li><strong>School Interaction:</strong> The school may arrange a campus visit, discussion or interaction according to the admission process.</li><li><strong>Application Submission:</strong> Applicants provide the required information and supporting documents.</li><li><strong>Verification:</strong> The school reviews eligibility requirements, relevant records and submitted documents.</li><li><strong>Admission Confirmation:</strong> Admission is confirmed only through official communication from the school after the applicable requirements are completed.</li></ol><h4><strong>5.2 Admission Conditions</strong></h4><p>Admission is subject to the school\'s applicable admission policies, eligibility criteria, required documentation, seat availability and relevant educational regulations.</p><p>The school may request additional information or clarification where necessary to process an application.</p><p>Parents and guardians are responsible for submitting complete and accurate information during the admission process.</p><h3><strong>&nbsp;School Fees and Payment Information</strong></h3><p>Information regarding school fees, payment schedules and related charges will be communicated through the school\'s authorised channels and applicable official documents.</p><p>Any fee information displayed on the website should be considered alongside the latest official fee communication issued by the school.</p><h4><strong>6.1 Payment Guidelines</strong></h4><ul><li>Parents and guardians should refer to the official fee structure communicated by the school.</li><li>Payments should be made only through authorised payment methods or channels.</li><li>Applicable payment deadlines and requirements will be communicated separately by the school.</li><li>Any fee adjustments or corrections will be handled in accordance with applicable school policies and laws.</li></ul><h4><strong>6.2 Withdrawal and Refunds</strong></h4><p>Matters relating to admission withdrawal, fee refunds and other financial adjustments are governed by the school\'s applicable written policies and relevant legal requirements.</p><p>Parents and guardians should obtain the applicable policy details from the school\'s administration before making financial commitments.</p><h3><strong>&nbsp;Academic Programs and Educational Services</strong></h3><p>Avenir International School provides information regarding its CBSE curriculum, enriched by Cambridge International Education, along with its educational approach, Signature Programs and Enrichment Programs.</p><p>Program descriptions, learning activities, teaching arrangements and other academic information are provided to help parents understand the school\'s educational approach.</p><h4><strong>7.1 Academic Updates</strong></h4><p>The school may make appropriate changes to its educational offerings in response to curriculum developments, regulatory requirements, student needs and institutional planning.</p><p>Such changes may relate to:</p><ul><li>Academic schedules and learning activities.</li><li>Teaching methods and classroom practices.</li><li>Signature and Enrichment Programs.</li><li>Assessment procedures and academic planning.</li><li>Extracurricular activities and school events.</li></ul><p>Official school communications and applicable academic policies will govern specific academic arrangements.</p><h3><strong>&nbsp;Online Forms and Submitted Information</strong></h3><p>The website may provide online forms for admission enquiries, general communication, recruitment applications and other school-related purposes.</p><p>Users submitting information through these forms are responsible for ensuring that the details provided are accurate, complete and relevant.</p><h4><strong>8.1 Information Submitted Through Forms</strong></h4><p>Depending on the form, information submitted may include:</p><ul><li>Name and contact information.</li><li>Parent or guardian details.</li><li>Student-related information required for enquiries.</li><li>Academic or educational information.</li><li>Professional qualifications and experience.</li><li>Uploaded documents, including resumes or CVs.</li></ul><h4><strong>8.2 Responsibilities of Users</strong></h4><p>Users should avoid submitting unnecessary sensitive information, confidential documents or information belonging to another person without appropriate authority.</p><p>Where information concerning a child is required, it should be submitted by a parent, legal guardian or another person appropriately authorised to do so.</p><h3><strong>&nbsp;Privacy and Protection of Personal Information</strong></h3><p>Avenir International School recognises the importance of protecting personal information shared through its website.</p><p>Personal information submitted through website forms may be used for relevant purposes such as responding to enquiries, processing applications, providing requested information and managing school-related communication.</p><h4><strong>9.1 Handling of Personal Information</strong></h4><p>The collection, use, retention and protection of personal information are subject to the school\'s applicable Privacy Policy and relevant data protection laws.</p><p>Visitors should review the Privacy Policy to understand how information is handled and how they may raise privacy-related requests or concerns.</p><h4><strong>9.2 Information Concerning Children</strong></h4><p>The school recognises that student information requires appropriate care and protection. Parents and guardians should use official communication channels when submitting information concerning their children.</p><h3><strong>&nbsp;Contact Information</strong></h3><p>If you have any questions about these Terms &amp; Conditions or need clarification regarding information available on the website, please contact Avenir International School.</p><h4><strong>Avenir International School</strong></h4><p><strong>Address:</strong> Behind Club Babylon, near Science City, Ahmedabad, Gujarat, India.</p><p><strong>Email:</strong> <a href=\"mailto:info@avenirschool.com\"><strong>info@avenirschool.com</strong></a></p><p><strong>Phone:</strong> <a href=\"tel:+919877424242\"><strong>+91 98 77 42 42 42</strong></a></p><p>We welcome genuine enquiries and encourage visitors to use the school\'s official communication channels.</p>', 'Terms & Conditions', 'Meta keyword', 'Meta description', NULL, NULL, 2, '2026-11-20 09:38:37', '2026-11-25 04:09:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `photo_galleries`
--

CREATE TABLE `photo_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `photo_galleries`
--

INSERT INTO `photo_galleries` (`id`, `title`, `cover_image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Annual Day Celebration', 'gallery/covers/FIOikuk0K7cMyqtrOhhsq2Th3eIoAO561Ub4PQMO.jpg', 1, '2026-09-30 04:47:31', '2026-11-18 07:54:44'),
(2, 'Sports Day', 'gallery/covers/nQbvmUT63CiLYb073dc0BAr45VInoqukCeOZDbFX.jpg', 1, '2026-11-18 07:55:41', '2026-11-18 07:55:41');

-- --------------------------------------------------------

--
-- Table structure for table `principal_messages`
--

CREATE TABLE `principal_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0ZatYx4Ikka8oAM9S3EmCe8169E3qYC8FpSHWCHC', NULL, '103.1.100.226', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXpZWnpObGFKeEVvd0xRMERnT2JqRUxhSHVJMldqTFFCQkxEVkFzMyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZ2V0ZGVtby5pbi9hdmVuaXJzY2hvb2wiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fX0=', 1795769342),
('A1tl3FOUznZinLH85nf9OZZnIEZA0csSL5PEEmlS', 1, '103.1.100.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaDFKOHV4WGFGcHNFMWYyUjlvcjRMVFJ2bHVoTGJodHZjT2xqTU1qayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTQ6Imh0dHBzOi8vZ2V0ZGVtby5pbi9hdmVuaXJzY2hvb2wvYWRtaW4vcGFnZS1zZW8tc2V0dGluZyI7czo1OiJyb3V0ZSI7czoyODoiYWRtaW4ucGFnZS1zZW8tc2V0dGluZy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1795763253),
('imv5VoJzcXpzNCAUdbqQBBm6F88Zy3ndYN3IvxIU', 1, '103.86.19.165', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTnBXdWZ2cGFLN3NaUDJmWWtMTmNHenM2cHBCSHo3VUxIbkE0aGdpdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZ2V0ZGVtby5pbi9hdmVuaXJzY2hvb2wvYWRtaW4vaW5xdWlyaWVzL2FkbWlzc2lvbi1pbnF1aXJpZXMiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLmlucXVpcmllcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1795763775),
('lW1wALFKGmeig65CXiO5kWPtx9yCDaUjOi1L3TAO', NULL, '103.86.19.165', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib3lsbW9GWlhxVm9CeDdieno5QkczZmVvR1ptRU9VaEJkczJ0Zm1iNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZ2V0ZGVtby5pbi9hdmVuaXJzY2hvb2wiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795762139),
('XGR7h1REeCAFCT7k3tfSxBelVhhh1FtAbLxkVjXn', NULL, '103.1.100.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGx3bnJqTUUxYkRvR0JHVkFUQTRuRXdJb3d3MVJ1bVhybW9lNXdrNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vZ2V0ZGVtby5pbi9hdmVuaXJzY2hvb2wvZmFxcyI7czo1OiJyb3V0ZSI7czo0OiJmYXFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795763454);

-- --------------------------------------------------------

--
-- Table structure for table `signature_programs`
--

CREATE TABLE `signature_programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show_home` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `signature_programs`
--

INSERT INTO `signature_programs` (`id`, `title`, `subtitle`, `description`, `image`, `show_home`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Space Gurukul', 'One-of-a-kind Space and Astronomy Program | Grades 1 to 10', '<p>Space Gurukul takes students from observing the universe to understanding astronomy, rockets, satellites and space technology using equipment, models, experiments and observation. This builds scientific thinking, exploration and a sense of wonder. The aim is to turn ‘why?’ into ‘let me find out’.</p>', 'signature-programs/EBgoQubtc2aV6gaVnyA4ZrrVsvbWTm6rAkHMYqhd.jpg', 1, 1, 1, '2026-11-18 07:17:33', '2026-11-24 00:40:34'),
(2, 'Kiddopreneur', 'Entrepreneurship and Innovation Program | Grade 3 to 10', '<p>Kidopreneur takes students through the whole arc of building something. Students learn to identify problems, develop ideas, think about products and customers, understand value and pitch solutions, building entrepreneurial thinking, creativity, teamwork and the confidence to turn ideas into action.rrrr</p>', 'signature-programs/qIh3Rn6uJtmoYbjPamTVQu9HrO9cpwX0MMu2CUVw.jpg', 1, 2, 1, '2026-11-18 07:18:13', '2026-11-20 00:20:22'),
(3, 'MoneyWise', 'Financial Literacy Program | Grades 1 to 12', '<p>Children learn the fundamentals of money management and financial decision-making. Needs and wants in the early years, then banking, budgeting and digital payments, and in later stages credit, investment and financial planning. Children become financially aware long before they become financially independent.</p>', 'signature-programs/ZiiQL0GilkND3Y7bMWN9hA4isiUcB3ErgBJNSPf6.jpg', 1, 3, 1, '2026-11-18 07:18:51', '2026-11-20 00:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('image','video') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `type`, `image`, `video_url`, `sort_order`, `status`, `created_at`, `updated_at`, `subtitle`, `button_name`, `button_link`) VALUES
(2, 'Avenir International School', 'image', 'sliders/cvu0vNwACJFkTj69eGZGJmUZ2pbVHSkgI4XYf4Rk.jpg', NULL, 1, 0, '2026-09-30 03:48:59', '2026-11-17 04:14:49', NULL, NULL, NULL),
(3, 'Wisdom of Values', 'image', 'sliders/NWvoa6OCZ4qufVpDiRfNd0gHuDDCGPPURsISLamL.jpg', NULL, 2, 0, '2026-11-17 03:50:24', '2026-11-17 04:14:45', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `message`, `photo`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Ravi Patel', 'Devlopers', 'We are happy with the individual attention and opportunities provided to students. The school focuses not only on academic growth but also on communication, values and preparing children with skills they will need for the future.', 'testimonials/rSONjPmXRYT7OZj6iLwJU8li4NGraHoGRPcjcQFm.jpg', 0, '2026-11-19 23:56:30', '2026-11-24 00:53:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `photo`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'School Admin', 'admin@admin.com', NULL, NULL, NULL, '$2y$12$zDJyL5SVqYcxj8FPulBabuJThSrCJnUFa.aFSIfAN1.9CQKIkYjsa', 'RbbOGs5t1TPym5O4EvSbFDLepWIRPLMq0wCvp7089kKkEYBraMtkDlkAZmEN', '2026-09-22 03:34:10', '2026-11-17 00:27:07');

-- --------------------------------------------------------

--
-- Table structure for table `video_galleries`
--

CREATE TABLE `video_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_galleries`
--

INSERT INTO `video_galleries` (`id`, `title`, `video_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Going back to school', 'https://youtu.be/Vs8Uv-2W8-0?si=-48n7GXW81yTt8m0', 1, '2026-09-30 05:36:46', '2026-11-18 07:58:07'),
(2, 'Kids show that knowledge', 'https://youtu.be/6TkpxQoNy50', 1, '2026-11-18 07:58:22', '2026-11-18 07:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `visit_requests`
--

CREATE TABLE `visit_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade_to_join` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_mobile` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_mobile` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_stremail_unique` (`strEmail`);

--
-- Indexes for table `admission_applications`
--
ALTER TABLE `admission_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admission_inquiries`
--
ALTER TABLE `admission_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `campuses`
--
ALTER TABLE `campuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `career_applications`
--
ALTER TABLE `career_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `career_applications_application_type_index` (`application_type`);

--
-- Indexes for table `cbse_disclosures`
--
ALTER TABLE `cbse_disclosures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cbse_disclosures_category_index` (`category`);

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `education_details`
--
ALTER TABLE `education_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty_staff`
--
ALTER TABLE `faculty_staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_images_photo_gallery_id_foreign` (`photo_gallery_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mail_settings`
--
ALTER TABLE `mail_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta_data`
--
ALTER TABLE `meta_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_events`
--
ALTER TABLE `news_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_events_slug_unique` (`slug`);

--
-- Indexes for table `page_metas`
--
ALTER TABLE `page_metas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_metas_page_key_unique` (`page_key`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `photo_galleries`
--
ALTER TABLE `photo_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principal_messages`
--
ALTER TABLE `principal_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `signature_programs`
--
ALTER TABLE `signature_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `video_galleries`
--
ALTER TABLE `video_galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visit_requests`
--
ALTER TABLE `visit_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admission_applications`
--
ALTER TABLE `admission_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `admission_inquiries`
--
ALTER TABLE `admission_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `campuses`
--
ALTER TABLE `campuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `career_applications`
--
ALTER TABLE `career_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cbse_disclosures`
--
ALTER TABLE `cbse_disclosures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `education_details`
--
ALTER TABLE `education_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faculty_staff`
--
ALTER TABLE `faculty_staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mail_settings`
--
ALTER TABLE `mail_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meta_data`
--
ALTER TABLE `meta_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `news_events`
--
ALTER TABLE `news_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `page_metas`
--
ALTER TABLE `page_metas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `photo_galleries`
--
ALTER TABLE `photo_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `principal_messages`
--
ALTER TABLE `principal_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `signature_programs`
--
ALTER TABLE `signature_programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `video_galleries`
--
ALTER TABLE `video_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visit_requests`
--
ALTER TABLE `visit_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD CONSTRAINT `gallery_images_photo_gallery_id_foreign` FOREIGN KEY (`photo_gallery_id`) REFERENCES `photo_galleries` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

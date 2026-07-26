-- MySQL Full Site Schema for OrionLab Platform
CREATE DATABASE IF NOT EXISTS `orionlab` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `orionlab`;

-- 1. COURSES TABLE
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `tag` VARCHAR(100) NOT NULL,
  `grade_level` VARCHAR(100) NOT NULL,
  `short_description` TEXT NOT NULL,
  `full_description` LONGTEXT NOT NULL,
  `duration` VARCHAR(100) NOT NULL,
  `lessons_count` INT NOT NULL DEFAULT 20,
  `price` VARCHAR(100) NOT NULL,
  `raw_price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `rating` DECIMAL(2,1) NOT NULL DEFAULT 4.9,
  `instructor_name` VARCHAR(150) NOT NULL,
  `instructor_title` VARCHAR(255) NOT NULL,
  `instructor_image` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `whatsapp_number` VARCHAR(50) NOT NULL DEFAULT '94756342835',
  `syllabus_json` LONGTEXT NOT NULL,
  `outcomes_json` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. LECTURERS TABLE
CREATE TABLE IF NOT EXISTS `lecturers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `bio` TEXT NOT NULL,
  `photo` VARCHAR(255) NOT NULL,
  `facebook_url` VARCHAR(255) DEFAULT '#',
  `youtube_url` VARCHAR(255) DEFAULT '#',
  `display_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. NEWS & BLOG TABLE
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `category` VARCHAR(100) NOT NULL,
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `published_date` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. GALLERY ALBUMS TABLE
CREATE TABLE IF NOT EXISTS `gallery_albums` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `cover_image` VARCHAR(255) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `year` VARCHAR(50) NOT NULL,
  `photo_count` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. GALLERY PHOTOS TABLE
CREATE TABLE IF NOT EXISTS `gallery_photos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `album_id` INT NOT NULL DEFAULT 1,
  `album_category` VARCHAR(100) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. FAQS TABLE
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. PARTNERS TABLE
CREATE TABLE IF NOT EXISTS `partners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `icon_class` VARCHAR(100) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. SITE SETTINGS TABLE
CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(100) PRIMARY KEY,
  `setting_value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. CONTACT MESSAGES TABLE
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `subject` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(50) DEFAULT 'unread',
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ===================================================
-- SEED DATA
-- ===================================================

-- Truncate existing tables to avoid duplicate inserts on schema refresh
TRUNCATE TABLE `courses`;
TRUNCATE TABLE `lecturers`;
TRUNCATE TABLE `news`;
TRUNCATE TABLE `gallery_albums`;
TRUNCATE TABLE `gallery_photos`;
TRUNCATE TABLE `faqs`;
TRUNCATE TABLE `partners`;
TRUNCATE TABLE `site_settings`;

-- Seed Courses
INSERT INTO `courses` 
(`id`, `slug`, `title`, `tag`, `grade_level`, `short_description`, `full_description`, `duration`, `lessons_count`, `price`, `raw_price`, `rating`, `instructor_name`, `instructor_title`, `instructor_image`, `image`, `whatsapp_number`, `syllabus_json`, `outcomes_json`)
VALUES
(
  1,
  'robotics-for-kids',
  'Robotics for Kids',
  'STEM & Kids',
  'Grade 1 - 3',
  'Fun, hands-on introduction to robotics, smart sensors, motor modules, and visual block programming for young innovators.',
  'A playful, hands-on introduction to spatial design, structural stability, and basic programming concepts. Students build Lego-based modular systems and code their first movements using clear visual drag-and-drop block interfaces. Throughout this 4-month program, young learners explore electronics, sensor interactions, and build fully autonomous vehicles as their graduation capstone project.',
  '4 Months (20 Hours)',
  24,
  'Rs. 10,000',
  10000.00,
  4.9,
  'Chathura Rambodage',
  'Co-Founder & Senior Robotics Engineer',
  'assets/images/chathura-rambodage.jpg',
  'assets/images/course-robotics-kids.png',
  '94756342835',
  '[
    {"month": "Month 1", "topics": ["Introduction to Robotics & Design", "Basic Electronics & Safety", "Programming Concepts with Blocks", "Intro to Arduino & Microcontrollers"]},
    {"month": "Month 2", "topics": ["Block Coding & Logic Flow", "Light Patterns & LED Arrays", "Seven Segment Display Projects", "Intro to Artificial Intelligence Concepts"]},
    {"month": "Month 3", "topics": ["Decision Making in Code", "PIR Motion Sensor Integration", "LDR Sensor (Light Sensing)", "Intro to Ultrasonic Sonar Ranging"]},
    {"month": "Month 4", "topics": ["Robotics Chassis Assembly", "Obstacle Avoiding Autonomous Bot", "Final Capstone Project & Presentation"]}
  ]',
  '["Understand fundamental circuitry & safe electron flow", "Master visual block programming & algorithmic logic", "Build interactive hardware prototypes with light & distance sensors", "Construct and program a functional autonomous robot chassis"]'
),
(
  2,
  'robotics-for-beginners',
  'Robotics for Beginners',
  'Robotics & Electronics',
  'Grade 6 & Upward',
  'Master foundational electronics, microcontrollers, motor drivers, circuit wiring, and practical robotics projects.',
  'Stepping into textual programming and circuitry. Students interface Arduino-compatible microcontrollers, wire circuits using active breadboards, and write core C++ logic to build autonomous, multi-axle smart vehicles. This comprehensive course prepares students with deep understanding of motor controllers, wireless Bluetooth integration, and sensor telemetry.',
  '4 Months (30 Hours)',
  36,
  'Rs. 12,000',
  12000.00,
  4.9,
  'Chathura Rambodage',
  'Co-Founder & Senior Robotics Engineer',
  'assets/images/chathura-rambodage.jpg',
  'assets/images/course-robotics-beginners.png',
  '94756342835',
  '[
    {"month": "Month 1", "topics": ["Basic Electronics & Schematic Reading", "Arduino Microcontroller Architecture", "C++ Coding Basics & Embedded Logic", "The Invisible Eye (IR Sensor Interfacing)"]},
    {"month": "Month 2", "topics": ["LDR Sensor & Automatic Lighting Control", "Robot Arm Control with Servo Motors", "Thief-Catcher Intrusion Detector (PIR Motion)"]},
    {"month": "Month 3", "topics": ["Home High Voltage Light Control (Relay Modules)", "Bat\'s Eye Distance Ranging (Ultrasonic)", "Digital Display Board (LCD I2C Interface)"]},
    {"month": "Month 4", "topics": ["Wireless Magic (HC-06 Bluetooth Telemetry)", "Wheel Driver (L298N Motor Controller)", "4WD Autonomous Smart Car Capstone Project"]}
  ]',
  '["Master C++ syntax for embedded microcontrollers", "Read and design circuit schematics using breadboards", "Interface motors, displays, wireless bluetooth, and relays", "Deploy real-world embedded robotics applications"]'
),
(
  3,
  'internet-of-things-esp',
  'Internet of Things (IoT ESP)',
  'IoT & Embedded Systems',
  'Grade 6 & Upward',
  'Build connected wireless projects with ESP8266/ESP32, web dashboards, Wi-Fi telemetry, and smart automation.',
  'Bringing machines to the cloud. Students work with ESP32 processors, logging real-time environment metrics to remote databases and building interactive web dashboards to command physical actuators from anywhere in the world. Ideal for students and hobbyists wanting to bridge hardware engineering with modern web and cloud technologies.',
  '4 Months (35 Hours)',
  40,
  'Rs. 14,000',
  14000.00,
  5.0,
  'Shashika Dilhara',
  'Co-Founder & Lead IoT Instructor',
  'assets/images/shashika-dilhara.png',
  'assets/images/course-iot-esp.png',
  '94756342835',
  '[
    {"month": "Month 1", "topics": ["Introduction to IoT & Cloud Architecture", "ESP32 Development Board Pinouts & Features", "WiFi Networks Setup & Connection Handling", "HTTP REST APIs Client & JSON Parsing"]},
    {"month": "Month 2", "topics": ["DHT11 Sensor & Telemetry Logging", "Gas & Flame Environmental Sensors", "MQTT Publish/Subscribe Messaging Protocols", "Cloud Remote Logging & Realtime Feeds"]},
    {"month": "Month 3", "topics": ["ThingsSpeak & Blynk Cloud Integration", "Actuator Remote Toggles & Relay Switches", "Triggering Automated Email & Push Alerts", "Smart Home Gateway Design"]},
    {"month": "Month 4", "topics": ["Custom Web Control Dashboards", "Bluetooth Low Energy (BLE) Operations", "IoT Security & Encrypted Transmission", "Final Capstone Project Deployment"]}
  ]',
  '["Program ESP32 WiFi microcontrollers with Arduino C++", "Transmit real-time telemetry over MQTT & REST APIs", "Build custom Web & Mobile control dashboards", "Create fully automated Smart Home and Industrial IoT solutions"]'
);

-- Seed Lecturers
INSERT INTO `lecturers` (`id`, `name`, `title`, `bio`, `photo`, `facebook_url`, `youtube_url`, `display_order`) VALUES
(1, 'Chathura Rambodage', 'Co-Founder & Senior Robotics Engineer', 'Leading STEAM education, robotics hardware design, microcontroller circuit building, and practical workshops at OrionLab.', 'assets/images/chathura-rambodage.jpg', 'https://www.facebook.com/profile.php?id=61590774099672', 'https://www.youtube.com/@OrionLab-m6t', 1),
(2, 'Shashika Dilhara', 'Co-Founder & Lead IoT Instructor', 'Specializing in embedded systems, ESP8266/ESP32 Wi-Fi telemetry, smart home automation, and student capstone projects.', 'assets/images/shashika-dilhara.png', 'https://www.facebook.com/profile.php?id=61590774099672', 'https://www.youtube.com/@OrionLab-m6t', 2);

-- Seed News
INSERT INTO `news` (`id`, `title`, `slug`, `category`, `excerpt`, `content`, `image`, `published_date`) VALUES
(1, 'OrionLab Partners with Tech Giants for 2026 Scholarship Program', 'orionlab-partners-tech-giants-2026', 'Partnerships', 'We\'re thrilled to announce partnerships with leading tech companies to provide 500 full scholarships for aspiring developers and designers worldwide.', 'Full details regarding the scholarship application guidelines, eligibility criteria, and participating corporate mentors.', 'assets/images/gallery-6.png', '2026-07-02'),
(2, '5 In-Demand Skills Employers Are Looking for in 2026', '5-in-demand-skills-employers-looking-for-2026', 'Career Tips', 'From AI proficiency to cloud architecture, discover the skills that top employers are actively seeking and how OrionLab can help you develop them.', 'In-depth analysis of robotics, IoT telemetry, embedded C++ programming, and AI integration.', 'assets/images/gallery-5.png', '2026-06-28'),
(3, 'Introducing Our New AI-Powered Learning Assistant', 'introducing-ai-powered-learning-assistant', 'Product Updates', 'Meet OrionAI — your personal learning companion that adapts to your pace, answers questions in real-time, and recommends the best study paths.', 'Discover how OrionAI assists students during late-night debugging and hands-on kit assembly.', 'assets/images/gallery-1.png', '2026-06-20');

-- Seed Gallery Albums
INSERT INTO `gallery_albums` (`id`, `slug`, `title`, `category`, `cover_image`, `location`, `year`, `photo_count`) VALUES
(1, 'embilipitiya-award-ceremony', 'Certificate Award Ceremony — Embilipitiya', 'embilipitiya', 'assets/images/gallery/01.jpg', 'Embilipitiya Center', '2026', 12),
(2, 'robotics-courses-workshops', 'Robotics Courses & Workshops', 'robotics', 'assets/images/gallery/13.jpg', 'Practical STEAM Labs', 'Active Sessions', 12),
(3, 'student-capstone-projects', 'Student Capstone & Hardware Projects', 'projects', 'assets/images/gallery/25.jpg', 'Innovation Labs', '2026 Showcase', 13);

-- Seed Gallery Photos (37 images)
INSERT INTO `gallery_photos` (`id`, `album_id`, `album_category`, `title`, `image_path`, `display_order`) VALUES
(1, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #01', 'assets/images/gallery/01.jpg', 1),
(2, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #02', 'assets/images/gallery/02.jpg', 2),
(3, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #03', 'assets/images/gallery/03.jpg', 3),
(4, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #04', 'assets/images/gallery/04.jpg', 4),
(5, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #05', 'assets/images/gallery/05.jpg', 5),
(6, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #06', 'assets/images/gallery/06.jpg', 6),
(7, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #07', 'assets/images/gallery/07.jpg', 7),
(8, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #08', 'assets/images/gallery/08.jpg', 8),
(9, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #09', 'assets/images/gallery/09.jpg', 9),
(10, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #10', 'assets/images/gallery/10.jpg', 10),
(11, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #11', 'assets/images/gallery/11.jpg', 11),
(12, 1, 'embilipitiya', 'Certificate Awarding Ceremony Embilipitiya - Photo #12', 'assets/images/gallery/12.jpg', 12),
(13, 2, 'robotics', 'Robotics Course Workshop - Session #01', 'assets/images/gallery/13.jpg', 13),
(14, 2, 'robotics', 'Robotics Course Workshop - Session #02', 'assets/images/gallery/14.jpg', 14),
(15, 2, 'robotics', 'Robotics Course Workshop - Session #03', 'assets/images/gallery/15.jpg', 15),
(16, 2, 'robotics', 'Robotics Course Workshop - Session #04', 'assets/images/gallery/16.jpg', 16),
(17, 2, 'robotics', 'Robotics Course Workshop - Session #05', 'assets/images/gallery/17.jpg', 17),
(18, 2, 'robotics', 'Robotics Course Workshop - Session #06', 'assets/images/gallery/18.jpg', 18),
(19, 2, 'robotics', 'Robotics Course Workshop - Session #07', 'assets/images/gallery/19.jpg', 19),
(20, 2, 'robotics', 'Robotics Course Workshop - Session #08', 'assets/images/gallery/20.jpg', 20),
(21, 2, 'robotics', 'Robotics Course Workshop - Session #09', 'assets/images/gallery/21.jpg', 21),
(22, 2, 'robotics', 'Robotics Course Workshop - Session #10', 'assets/images/gallery/22.jpg', 22),
(23, 2, 'robotics', 'Robotics Course Workshop - Session #11', 'assets/images/gallery/23.jpg', 23),
(24, 2, 'robotics', 'Robotics Course Workshop - Session #12', 'assets/images/gallery/24.jpg', 24),
(25, 3, 'projects', 'Student Hardware Project - Showcase #01', 'assets/images/gallery/25.jpg', 25),
(26, 3, 'projects', 'Student Hardware Project - Showcase #02', 'assets/images/gallery/26.jpg', 26),
(27, 3, 'projects', 'Student Hardware Project - Showcase #03', 'assets/images/gallery/27.jpg', 27),
(28, 3, 'projects', 'Student Hardware Project - Showcase #04', 'assets/images/gallery/28.jpg', 28),
(29, 3, 'projects', 'Student Hardware Project - Showcase #05', 'assets/images/gallery/29.jpg', 29),
(30, 3, 'projects', 'Student Hardware Project - Showcase #06', 'assets/images/gallery/30.jpg', 30),
(31, 3, 'projects', 'Student Hardware Project - Showcase #07', 'assets/images/gallery/31.jpg', 31),
(32, 3, 'projects', 'Student Hardware Project - Showcase #08', 'assets/images/gallery/32.jpg', 32),
(33, 3, 'projects', 'Student Hardware Project - Showcase #09', 'assets/images/gallery/33.jpg', 33),
(34, 3, 'projects', 'Student Hardware Project - Showcase #10', 'assets/images/gallery/34.jpg', 34),
(35, 3, 'projects', 'Student Hardware Project - Showcase #11', 'assets/images/gallery/35.jpg', 35),
(36, 3, 'projects', 'Student Hardware Project - Showcase #12', 'assets/images/gallery/36.jpg', 36),
(37, 3, 'projects', 'Student Hardware Project - Showcase #13', 'assets/images/gallery/37.jpg', 37);

-- Seed FAQs
INSERT INTO `faqs` (`id`, `question`, `answer`, `display_order`) VALUES
(1, 'What types of courses does OrionLab offer?', 'We offer specialized hands-on STEAM courses including Robotics for Kids, Robotics for Beginners, and Internet of Things (IoT ESP). All courses combine practical hardware design, microcontrollers, and coding.', 1),
(2, 'How do I enroll in a course?', 'Simply click on any course to view its details and click "Enroll via WhatsApp". Our admissions team will assist you with schedule options and registration details immediately.', 2),
(3, 'Do I get a certificate after completing a course?', 'Yes! Upon successful completion of any course, you receive an industry-recognized digital and physical graduation certificate acknowledging your hardware and software project completion.', 3),
(4, 'Can I access course materials remotely?', 'Absolutely. Our platform is fully responsive and supports online learning modules, lesson tracking, and remote sensor dashboards on any device.', 4),
(5, 'What is the refund policy?', 'We offer a 30-day satisfaction guarantee. If you are not completely satisfied with a course or kit within the first 30 days, contact our support team.', 5),
(6, 'Are there any prerequisites for courses?', 'Our beginner courses (Robotics for Kids) require no prior experience. Advanced courses like IoT ESP build on foundational electronics provided in our introductory modules.', 6);

-- Seed Partners
INSERT INTO `partners` (`id`, `name`, `icon_class`, `display_order`) VALUES
(1, 'Microsoft', 'fab fa-microsoft', 1),
(2, 'Google', 'fab fa-google', 2),
(3, 'Coursera', 'fas fa-graduation-cap', 3),
(4, 'AWS', 'fab fa-aws', 4),
(5, 'Slack', 'fab fa-slack', 5),
(6, 'Zoom', 'fas fa-video', 6),
(7, 'IBM', 'fab fa-ibm', 7),
(8, 'Udemy', 'fas fa-play-circle', 8);

-- Seed Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'OrionLab'),
('contact_email', 'info@orionlab.lk'),
('contact_phone', '075 634 2835'),
('contact_address', 'No. 559/6, Kandaliyaddapaluwa, Ragama, Sri Lanka.'),
('facebook_url', 'https://www.facebook.com/profile.php?id=61590774099672'),
('youtube_url', 'https://www.youtube.com/@OrionLab-m6t'),
('stat_students', '2500'),
('stat_courses', '50'),
('stat_instructors', '30'),
('stat_satisfaction', '95');

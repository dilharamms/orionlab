-- MySQL Schema for OrionLab Courses
CREATE DATABASE IF NOT EXISTS `orionlab` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `orionlab`;

-- Table structure for table `courses`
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

-- Truncate existing data if needed (optional)
-- TRUNCATE TABLE `courses`;

-- Insert default course details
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

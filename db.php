<?php
/**
 * Database Connection & Data Layer for OrionLab
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'orionlab');

function getDBConnection() {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        // Attempt connection to existing DB
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Try creating DB if connection failed due to missing DB
        try {
            $dsnNoDB = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
            $pdoInit = new PDO($dsnNoDB, DB_USER, DB_PASS);
            $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            // Auto-initialize schema if table missing
            $checkTable = $pdo->query("SHOW TABLES LIKE 'courses'")->rowCount();
            if ($checkTable === 0) {
                $sqlPath = __DIR__ . '/schema.sql';
                if (file_exists($sqlPath)) {
                    $sql = file_get_contents($sqlPath);
                    $pdo->exec($sql);
                }
            }
            return $pdo;
        } catch (PDOException $ex) {
            // DB Server offline or unreachable - return null (fallback will engage)
            return null;
        }
    }
}

/**
 * Fallback static courses array used if MySQL server is disconnected or unreachable.
 */
function getFallbackCourses() {
    return [
        1 => [
            'id' => 1,
            'slug' => 'robotics-for-kids',
            'title' => 'Robotics for Kids',
            'tag' => 'STEM & Kids',
            'grade_level' => 'Grade 1 - 3',
            'short_description' => 'Fun, hands-on introduction to robotics, smart sensors, motor modules, and visual block programming for young innovators.',
            'full_description' => 'A playful, hands-on introduction to spatial design, structural stability, and basic programming concepts. Students build Lego-based modular systems and code their first movements using clear visual drag-and-drop block interfaces. Throughout this 4-month program, young learners explore electronics, sensor interactions, and build fully autonomous vehicles as their graduation capstone project.',
            'duration' => '4 Months (20 Hours)',
            'lessons_count' => 24,
            'price' => 'Rs. 10,000',
            'raw_price' => 10000.00,
            'rating' => 4.9,
            'instructor_name' => 'Chathura Rambodage',
            'instructor_title' => 'Co-Founder & Senior Robotics Engineer',
            'instructor_image' => 'assets/images/chathura-rambodage.jpg',
            'image' => 'assets/images/course-robotics-kids.png',
            'whatsapp_number' => '94756342835',
            'syllabus_json' => json_encode([
                ["month" => "Month 1", "topics" => ["Introduction to Robotics & Design", "Basic Electronics & Safety", "Programming Concepts with Blocks", "Intro to Arduino & Microcontrollers"]],
                ["month" => "Month 2", "topics" => ["Block Coding & Logic Flow", "Light Patterns & LED Arrays", "Seven Segment Display Projects", "Intro to Artificial Intelligence Concepts"]],
                ["month" => "Month 3", "topics" => ["Decision Making in Code", "PIR Motion Sensor Integration", "LDR Sensor (Light Sensing)", "Intro to Ultrasonic Sonar Ranging"]],
                ["month" => "Month 4", "topics" => ["Robotics Chassis Assembly", "Obstacle Avoiding Autonomous Bot", "Final Capstone Project & Presentation"]]
            ]),
            'outcomes_json' => json_encode([
                "Understand fundamental circuitry & safe electron flow",
                "Master visual block programming & algorithmic logic",
                "Build interactive hardware prototypes with light & distance sensors",
                "Construct and program a functional autonomous robot chassis"
            ])
        ],
        2 => [
            'id' => 2,
            'slug' => 'robotics-for-beginners',
            'title' => 'Robotics for Beginners',
            'tag' => 'Robotics & Electronics',
            'grade_level' => 'Grade 6 & Upward',
            'short_description' => 'Master foundational electronics, microcontrollers, motor drivers, circuit wiring, and practical robotics projects.',
            'full_description' => 'Stepping into textual programming and circuitry. Students interface Arduino-compatible microcontrollers, wire circuits using active breadboards, and write core C++ logic to build autonomous, multi-axle smart vehicles. This comprehensive course prepares students with deep understanding of motor controllers, wireless Bluetooth integration, and sensor telemetry.',
            'duration' => '4 Months (30 Hours)',
            'lessons_count' => 36,
            'price' => 'Rs. 12,000',
            'raw_price' => 12000.00,
            'rating' => 4.9,
            'instructor_name' => 'Chathura Rambodage',
            'instructor_title' => 'Co-Founder & Senior Robotics Engineer',
            'instructor_image' => 'assets/images/chathura-rambodage.jpg',
            'image' => 'assets/images/course-robotics-beginners.png',
            'whatsapp_number' => '94756342835',
            'syllabus_json' => json_encode([
                ["month" => "Month 1", "topics" => ["Basic Electronics & Schematic Reading", "Arduino Microcontroller Architecture", "C++ Coding Basics & Embedded Logic", "The Invisible Eye (IR Sensor Interfacing)"]],
                ["month" => "Month 2", "topics" => ["LDR Sensor & Automatic Lighting Control", "Robot Arm Control with Servo Motors", "Thief-Catcher Intrusion Detector (PIR Motion)"]],
                ["month" => "Month 3", "topics" => ["Home High Voltage Light Control (Relay Modules)", "Bat's Eye Distance Ranging (Ultrasonic)", "Digital Display Board (LCD I2C Interface)"]],
                ["month" => "Month 4", "topics" => ["Wireless Magic (HC-06 Bluetooth Telemetry)", "Wheel Driver (L298N Motor Controller)", "4WD Autonomous Smart Car Capstone Project"]]
            ]),
            'outcomes_json' => json_encode([
                "Master C++ syntax for embedded microcontrollers",
                "Read and design circuit schematics using breadboards",
                "Interface motors, displays, wireless bluetooth, and relays",
                "Deploy real-world embedded robotics applications"
            ])
        ],
        3 => [
            'id' => 3,
            'slug' => 'internet-of-things-esp',
            'title' => 'Internet of Things (IoT ESP)',
            'tag' => 'IoT & Embedded Systems',
            'grade_level' => 'Grade 6 & Upward',
            'short_description' => 'Build connected wireless projects with ESP8266/ESP32, web dashboards, Wi-Fi telemetry, and smart automation.',
            'full_description' => 'Bringing machines to the cloud. Students work with ESP32 processors, logging real-time environment metrics to remote databases and building interactive web dashboards to command physical actuators from anywhere in the world. Ideal for students and hobbyists wanting to bridge hardware engineering with modern web and cloud technologies.',
            'duration' => '4 Months (35 Hours)',
            'lessons_count' => 40,
            'price' => 'Rs. 14,000',
            'raw_price' => 14000.00,
            'rating' => 5.0,
            'instructor_name' => 'Shashika Dilhara',
            'instructor_title' => 'Co-Founder & Lead IoT Instructor',
            'instructor_image' => 'assets/images/shashika-dilhara.png',
            'image' => 'assets/images/course-iot-esp.png',
            'whatsapp_number' => '94756342835',
            'syllabus_json' => json_encode([
                ["month" => "Month 1", "topics" => ["Introduction to IoT & Cloud Architecture", "ESP32 Development Board Pinouts & Features", "WiFi Networks Setup & Connection Handling", "HTTP REST APIs Client & JSON Parsing"]],
                ["month" => "Month 2", "topics" => ["DHT11 Sensor & Telemetry Logging", "Gas & Flame Environmental Sensors", "MQTT Publish/Subscribe Messaging Protocols", "Cloud Remote Logging & Realtime Feeds"]],
                ["month" => "Month 3", "topics" => ["ThingsSpeak & Blynk Cloud Integration", "Actuator Remote Toggles & Relay Switches", "Triggering Automated Email & Push Alerts", "Smart Home Gateway Design"]],
                ["month" => "Month 4", "topics" => ["Custom Web Control Dashboards", "Bluetooth Low Energy (BLE) Operations", "IoT Security & Encrypted Transmission", "Final Capstone Project Deployment"]]
            ]),
            'outcomes_json' => json_encode([
                "Program ESP32 WiFi microcontrollers with Arduino C++",
                "Transmit real-time telemetry over MQTT & REST APIs",
                "Build custom Web & Mobile control dashboards",
                "Create fully automated Smart Home and Industrial IoT solutions"
            ])
        ]
    ];
}

/**
 * Get single course by ID or Slug from MySQL DB (or fallback)
 */
function getCourseByIdOrSlug($idOrSlug) {
    $pdo = getDBConnection();
    
    if ($pdo) {
        try {
            if (is_numeric($idOrSlug)) {
                $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = :val LIMIT 1");
            } else {
                $stmt = $pdo->prepare("SELECT * FROM courses WHERE slug = :val LIMIT 1");
            }
            $stmt->execute(['val' => $idOrSlug]);
            $course = $stmt->fetch();
            if ($course) {
                return $course;
            }
        } catch (PDOException $e) {
            // DB query failed, fallback below
        }
    }

    // Fallback logic
    $fallback = getFallbackCourses();
    if (is_numeric($idOrSlug) && isset($fallback[(int)$idOrSlug])) {
        return $fallback[(int)$idOrSlug];
    }
    foreach ($fallback as $c) {
        if ($c['slug'] === $idOrSlug) {
            return $c;
        }
    }
    // Default to first course if requested ID not found
    return reset($fallback);
}

/**
 * Get all courses for listing
 */
function getAllCourses() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY id ASC");
            $courses = $stmt->fetchAll();
            if (!empty($courses)) {
                return $courses;
            }
        } catch (PDOException $e) {
            // Fallback below
        }
    }
    return array_values(getFallbackCourses());
}

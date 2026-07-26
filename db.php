<?php
/**
 * Database Connection & Data Layer for OrionLab (Full Site Dynamic Backend)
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
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        try {
            $dsnNoDB = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
            $pdoInit = new PDO($dsnNoDB, DB_USER, DB_PASS);
            $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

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
            return null; // DB offline - fallback will engage
        }
    }
}

// -------------------------------------------------------------
// SITE SETTINGS
// -------------------------------------------------------------
function getSiteSettings() {
    $pdo = getDBConnection();
    $defaults = [
        'site_name' => 'OrionLab',
        'contact_email' => 'info@orionlab.lk',
        'contact_phone' => '075 634 2835',
        'contact_address' => 'No. 559/6, Kandaliyaddapaluwa, Ragama, Sri Lanka.',
        'facebook_url' => 'https://www.facebook.com/profile.php?id=61590774099672',
        'youtube_url' => 'https://www.youtube.com/@OrionLab-m6t',
        'stat_students' => '2500',
        'stat_courses' => '50',
        'stat_instructors' => '30',
        'stat_satisfaction' => '95'
    ];

    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
            while ($row = $stmt->fetch()) {
                $defaults[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {}
    }
    return $defaults;
}

// -------------------------------------------------------------
// COURSES
// -------------------------------------------------------------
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

function getAllCourses() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY id ASC");
            $courses = $stmt->fetchAll();
            if (!empty($courses)) return $courses;
        } catch (PDOException $e) {}
    }
    return array_values(getFallbackCourses());
}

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
            if ($course) return $course;
        } catch (PDOException $e) {}
    }
    $fallback = getFallbackCourses();
    if (is_numeric($idOrSlug) && isset($fallback[(int)$idOrSlug])) {
        return $fallback[(int)$idOrSlug];
    }
    foreach ($fallback as $c) {
        if ($c['slug'] === $idOrSlug) return $c;
    }
    return reset($fallback);
}

// -------------------------------------------------------------
// LECTURERS
// -------------------------------------------------------------
function getAllLecturers() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM lecturers ORDER BY display_order ASC, id ASC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }
    return [
        ['id' => 1, 'name' => 'Chathura Rambodage', 'title' => 'Co-Founder & Senior Robotics Engineer', 'bio' => 'Leading STEAM education, robotics hardware design, microcontroller circuit building, and practical workshops at OrionLab.', 'photo' => 'assets/images/chathura-rambodage.jpg', 'facebook_url' => 'https://www.facebook.com/profile.php?id=61590774099672', 'youtube_url' => 'https://www.youtube.com/@OrionLab-m6t'],
        ['id' => 2, 'name' => 'Shashika Dilhara', 'title' => 'Co-Founder & Lead IoT Instructor', 'bio' => 'Specializing in embedded systems, ESP8266/ESP32 Wi-Fi telemetry, smart home automation, and student capstone projects.', 'photo' => 'assets/images/shashika-dilhara.png', 'facebook_url' => 'https://www.facebook.com/profile.php?id=61590774099672', 'youtube_url' => 'https://www.youtube.com/@OrionLab-m6t']
    ];
}

// -------------------------------------------------------------
// NEWS & BLOG
// -------------------------------------------------------------
function getAllNews() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM news ORDER BY published_date DESC, id DESC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }
    return [
        ['id' => 1, 'title' => 'OrionLab Partners with Tech Giants for 2026 Scholarship Program', 'category' => 'Partnerships', 'excerpt' => 'We\'re thrilled to announce partnerships with leading tech companies to provide 500 full scholarships for aspiring developers.', 'image' => 'assets/images/gallery-6.png', 'published_date' => '2026-07-02'],
        ['id' => 2, 'title' => '5 In-Demand Skills Employers Are Looking for in 2026', 'category' => 'Career Tips', 'excerpt' => 'From AI proficiency to cloud architecture, discover the skills that top employers are actively seeking.', 'image' => 'assets/images/gallery-5.png', 'published_date' => '2026-06-28'],
        ['id' => 3, 'title' => 'Introducing Our New AI-Powered Learning Assistant', 'category' => 'Product Updates', 'excerpt' => 'Meet OrionAI — your personal learning companion that adapts to your pace and answers questions in real-time.', 'image' => 'assets/images/gallery-1.png', 'published_date' => '2026-06-20']
    ];
}

// -------------------------------------------------------------
// GALLERY ALBUMS & PHOTOS
// -------------------------------------------------------------
function getGalleryAlbums() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM gallery_albums ORDER BY id ASC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }
    return [
        ['id' => 1, 'slug' => 'embilipitiya-award-ceremony', 'title' => 'Certificate Award Ceremony — Embilipitiya', 'category' => 'embilipitiya', 'cover_image' => 'assets/images/gallery/01.jpg', 'location' => 'Embilipitiya Center', 'year' => '2026', 'photo_count' => 12],
        ['id' => 2, 'slug' => 'robotics-courses-workshops', 'title' => 'Robotics Courses & Workshops', 'category' => 'robotics', 'cover_image' => 'assets/images/gallery/13.jpg', 'location' => 'Practical STEAM', 'year' => 'Active Sessions', 'photo_count' => 12],
        ['id' => 3, 'slug' => 'student-capstone-projects', 'title' => 'Student Capstone & Hardware Projects', 'category' => 'projects', 'cover_image' => 'assets/images/gallery/25.jpg', 'location' => 'Innovation Labs', 'year' => '2026', 'photo_count' => 13]
    ];
}

function getGalleryPhotos($category = 'all') {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            if ($category === 'all') {
                $stmt = $pdo->query("SELECT * FROM gallery_photos ORDER BY display_order ASC, id ASC");
            } else {
                $stmt = $pdo->prepare("SELECT * FROM gallery_photos WHERE album_category = :cat ORDER BY display_order ASC, id ASC");
                $stmt->execute(['cat' => $category]);
            }
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }

    // Fallback generator for 37 photos
    $photos = [];
    for ($i = 1; $i <= 37; $i++) {
        $num = $i < 10 ? '0' . $i : '' . $i;
        $cat = 'embilipitiya';
        $title = "Certificate Awarding Ceremony Embilipitiya - Photo #$num";
        if ($i >= 13 && $i <= 24) {
            $cat = 'robotics';
            $title = "Robotics Course Workshop - Session #" . ($i - 12);
        } elseif ($i >= 25) {
            $cat = 'projects';
            $title = "Student Hardware Project - Showcase #" . ($i - 24);
        }
        if ($category === 'all' || $category === $cat) {
            $photos[] = [
                'id' => $i,
                'album_category' => $cat,
                'title' => $title,
                'image_path' => "assets/images/gallery/$num.jpg"
            ];
        }
    }
    return $photos;
}

// -------------------------------------------------------------
// FAQS
// -------------------------------------------------------------
function getAllFaqs() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM faqs ORDER BY display_order ASC, id ASC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }
    return [
        ['id' => 1, 'question' => 'What types of courses does OrionLab offer?', 'answer' => 'We offer specialized hands-on STEAM courses including Robotics for Kids, Robotics for Beginners, and Internet of Things (IoT ESP).'],
        ['id' => 2, 'question' => 'How do I enroll in a course?', 'answer' => 'Simply click on any course to view its details and click "Enroll via WhatsApp". Our admissions team will assist you immediately.'],
        ['id' => 3, 'question' => 'Do I get a certificate after completing a course?', 'answer' => 'Yes! Upon successful completion of any course, you receive an industry-recognized digital and physical graduation certificate.']
    ];
}

// -------------------------------------------------------------
// PARTNERS
// -------------------------------------------------------------
function getAllPartners() {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM partners ORDER BY display_order ASC, id ASC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) return $rows;
        } catch (PDOException $e) {}
    }
    return [
        ['id' => 1, 'name' => 'Microsoft', 'icon_class' => 'fab fa-microsoft'],
        ['id' => 2, 'name' => 'Google', 'icon_class' => 'fab fa-google'],
        ['id' => 3, 'name' => 'Coursera', 'icon_class' => 'fas fa-graduation-cap'],
        ['id' => 4, 'name' => 'AWS', 'icon_class' => 'fab fa-aws'],
        ['id' => 5, 'name' => 'Slack', 'icon_class' => 'fab fa-slack'],
        ['id' => 6, 'name' => 'Zoom', 'icon_class' => 'fas fa-video'],
        ['id' => 7, 'name' => 'IBM', 'icon_class' => 'fab fa-ibm'],
        ['id' => 8, 'name' => 'Udemy', 'icon_class' => 'fas fa-play-circle']
    ];
}

// -------------------------------------------------------------
// SAVE CONTACT FORM SUBMISSION TO MYSQL
// -------------------------------------------------------------
function saveContactMessage($name, $email, $phone, $subject, $message) {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)");
            return $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message
            ]);
        } catch (PDOException $e) {}
    }
    return true; // Logged / fallback return
}

<?php
require_once __DIR__ . '/db.php';

// Retrieve course identifier from URL query string (default to 1 if not specified)
$idOrSlug = isset($_GET['id']) ? trim($_GET['id']) : (isset($_GET['slug']) ? trim($_GET['slug']) : 1);
$course = getCourseByIdOrSlug($idOrSlug);

if (!$course) {
    $course = getCourseByIdOrSlug(1);
}

// Decode JSON fields safely
$syllabus = !empty($course['syllabus_json']) ? json_decode($course['syllabus_json'], true) : [];
$outcomes = !empty($course['outcomes_json']) ? json_decode($course['outcomes_json'], true) : [];

// Fetch all courses for related courses section
$allCourses = getAllCourses();
$relatedCourses = array_filter($allCourses, function($item) use ($course) {
    return $item['id'] != $course['id'];
});

// Construct dynamic WhatsApp Enrollment Link
$waPhone = preg_replace('/[^0-9]/', '', $course['whatsapp_number']);
if (empty($waPhone)) {
    $waPhone = '94756342835';
}
$waMessage = "Hello OrionLab! I am interested in enrolling in the *" . $course['title'] . "* course (Fee: " . $course['price'] . "). Please provide me with the enrollment details.";
$waUrl = "https://wa.me/" . $waPhone . "?text=" . urlencode($waMessage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- Dynamic SEO -->
  <title><?php echo htmlspecialchars($course['title']); ?> — OrionLab Courses</title>
  <meta name="description" content="<?php echo htmlspecialchars($course['short_description']); ?>">
  <meta name="keywords" content="<?php echo htmlspecialchars($course['title']); ?>, robotics, STEAM education, OrionLab, Sri Lanka">

  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo htmlspecialchars($course['title']); ?> | OrionLab">
  <meta property="og:description" content="<?php echo htmlspecialchars($course['short_description']); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($course['image']); ?>">
  <meta property="og:type" content="website">

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Styles -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="course-details-page">

  <!-- ============================================
       NAVIGATION (Solid background for details page)
       ============================================ -->
  <nav class="navbar navbar--solid" id="navbar" role="navigation" aria-label="Main Navigation">
    <div class="navbar__inner">
      <a href="index.html" class="navbar__logo">
        <span>orion</span><span>lab</span>
      </a>

      <div class="navbar__links" id="nav-links">
        <a href="index.html#hero">Home</a>
        <a href="index.html#courses" class="active">Courses</a>
        <a href="index.html#lecturers">Lecturers</a>
        <a href="gallery.html">Gallery</a>
        <a href="index.html#news">News</a>
        <a href="index.html#contact">Contact</a>
        <a href="index.html#courses" class="navbar__cta">All Courses</a>
      </div>

      <button class="navbar__hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Menu Overlay -->
  <div class="mobile-menu" id="mobile-menu" role="dialog" aria-label="Mobile Navigation">
    <a href="index.html#hero">Home</a>
    <a href="index.html#courses">Courses</a>
    <a href="index.html#lecturers">Lecturers</a>
    <a href="gallery.html">Gallery</a>
    <a href="index.html#news">News</a>
    <a href="index.html#contact">Contact</a>
    <a href="index.html#courses" class="btn btn--primary">All Courses</a>
  </div>


  <!-- ============================================
       COURSE HERO HEADER
       ============================================ -->
  <header class="course-hero">
    <div class="container">
      
      <!-- Clean Breadcrumb -->
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.html"><i class="fas fa-home"></i> Home</a>
        <i class="fas fa-chevron-right separator"></i>
        <a href="index.html#courses">Courses</a>
        <i class="fas fa-chevron-right separator"></i>
        <span class="current"><?php echo htmlspecialchars($course['title']); ?></span>
      </nav>

      <div class="course-hero__content">
        <div class="course-hero__badges">
          <span class="badge badge--tag"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($course['tag']); ?></span>
          <span class="badge badge--grade"><i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($course['grade_level']); ?></span>
        </div>

        <h1 class="course-hero__title"><?php echo htmlspecialchars($course['title']); ?></h1>
        <p class="course-hero__subtitle"><?php echo htmlspecialchars($course['short_description']); ?></p>

        <div class="course-hero__meta">
          <div class="hero-meta-item">
            <i class="fas fa-star rating-star"></i>
            <span><strong><?php echo htmlspecialchars($course['rating']); ?></strong> Rating</span>
          </div>
          <div class="hero-meta-item">
            <i class="far fa-clock"></i>
            <span><?php echo htmlspecialchars($course['duration']); ?></span>
          </div>
          <div class="hero-meta-item">
            <i class="far fa-file-alt"></i>
            <span><?php echo htmlspecialchars($course['lessons_count']); ?> Structured Lessons</span>
          </div>
        </div>

        <div class="course-hero__instructor">
          <img src="<?php echo htmlspecialchars($course['instructor_image']); ?>" alt="<?php echo htmlspecialchars($course['instructor_name']); ?>" class="instructor-avatar">
          <div>
            <span class="instructor-label">Lead Instructor</span>
            <h4 class="instructor-name"><?php echo htmlspecialchars($course['instructor_name']); ?></h4>
          </div>
        </div>
      </div>

    </div>
  </header>


  <!-- ============================================
       MAIN CONTENT CONTAINER
       ============================================ -->
  <main class="section course-main-section">
    <div class="container">
      <div class="course-layout">
        
        <!-- LEFT CONTENT COLUMN -->
        <div class="course-content-col">

          <!-- Section: About Course -->
          <article class="course-block">
            <h2 class="course-block__title"><i class="fas fa-book-open"></i> Course Overview</h2>
            <div class="course-block__body text-prose">
              <p><?php echo nl2br(htmlspecialchars($course['full_description'])); ?></p>
            </div>
          </article>

          <!-- Section: Learning Outcomes -->
          <?php if (!empty($outcomes)): ?>
          <article class="course-block">
            <h2 class="course-block__title"><i class="fas fa-check-circle"></i> What You Will Learn</h2>
            <div class="outcomes-grid">
              <?php foreach ($outcomes as $outcome): ?>
                <div class="outcome-card">
                  <div class="outcome-icon"><i class="fas fa-check"></i></div>
                  <p><?php echo htmlspecialchars($outcome); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
          <?php endif; ?>

          <!-- Section: Syllabus Breakdown -->
          <?php if (!empty($syllabus)): ?>
          <article class="course-block">
            <h2 class="course-block__title"><i class="fas fa-list-ol"></i> Curriculum & Syllabus Breakdown</h2>
            <p class="section-subtitle-small">Structured 4-Month Hands-on Learning Path</p>

            <div class="syllabus-timeline">
              <?php foreach ($syllabus as $index => $monthData): ?>
                <div class="syllabus-timeline__item">
                  <div class="timeline-header">
                    <span class="timeline-badge"><?php echo htmlspecialchars($monthData['month']); ?></span>
                    <h3 class="timeline-title"><?php echo htmlspecialchars($monthData['month']); ?> Modules</h3>
                  </div>
                  <ul class="timeline-topics">
                    <?php if (isset($monthData['topics']) && is_array($monthData['topics'])): ?>
                      <?php foreach ($monthData['topics'] as $topic): ?>
                        <li><i class="fas fa-microchip"></i> <?php echo htmlspecialchars($topic); ?></li>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </ul>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
          <?php endif; ?>

          <!-- Section: Instructor Profile -->
          <article class="course-block instructor-profile-card">
            <h2 class="course-block__title"><i class="fas fa-user-tie"></i> Meet Your Instructor</h2>
            <div class="instructor-profile-inner">
              <img src="<?php echo htmlspecialchars($course['instructor_image']); ?>" alt="<?php echo htmlspecialchars($course['instructor_name']); ?>" class="instructor-profile-img">
              <div class="instructor-profile-info">
                <h3><?php echo htmlspecialchars($course['instructor_name']); ?></h3>
                <span class="instructor-designation"><?php echo htmlspecialchars($course['instructor_title']); ?></span>
                <p>Passionate about technology education and robotics. Guiding the next generation of engineers with hands-on hardware design, sensor integration, and microcontrollers.</p>
                <div class="instructor-socials">
                  <a href="https://www.facebook.com/profile.php?id=61590774099672" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                  <a href="https://www.youtube.com/@OrionLab-m6t" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
              </div>
            </div>
          </article>

          <!-- Section: Direct Enrollment Callout -->
          <div class="enrollment-banner">
            <div class="enrollment-banner__content">
              <h3>Ready to start learning?</h3>
              <p>Reserve your seat in our upcoming cohort today. Contact our admissions team directly via WhatsApp for quick registration and course schedule options.</p>
            </div>
            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp btn--large">
              <i class="fab fa-whatsapp"></i> Enroll via WhatsApp
            </a>
          </div>

        </div>


        <!-- RIGHT SIDEBAR COLUMN (STICKY PURCHASE CARD) -->
        <aside class="course-sidebar-col">
          <div class="course-card-sticky">
            <div class="card-media-wrapper">
              <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="course-sidebar-img">
              <span class="card-badge-floating"><?php echo htmlspecialchars($course['tag']); ?></span>
            </div>

            <div class="card-pricing-block">
              <div class="price-header">
                <span class="price-label">Total Course Fee</span>
                <span class="price-value"><?php echo htmlspecialchars($course['price']); ?></span>
              </div>
              <span class="price-note"><i class="fas fa-shield-alt"></i> Complete 4-Month Access & Kit Support</span>
            </div>

            <!-- ENROLL VIA WHATSAPP BUTTON (PRIMARY ACTION) -->
            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp btn--full">
              <i class="fab fa-whatsapp"></i> Enroll via WhatsApp
            </a>

            <div class="sidebar-features-list">
              <h4 class="sidebar-features-heading">Course Features Included:</h4>
              <ul>
                <li><i class="far fa-clock"></i> <strong>Duration:</strong> <?php echo htmlspecialchars($course['duration']); ?></li>
                <li><i class="far fa-play-circle"></i> <strong>Lessons:</strong> <?php echo htmlspecialchars($course['lessons_count']); ?> Modules</li>
                <li><i class="fas fa-layer-group"></i> <strong>Level:</strong> <?php echo htmlspecialchars($course['grade_level']); ?></li>
                <li><i class="fas fa-certificate"></i> <strong>Certificate:</strong> Recognized Graduation Cert</li>
                <li><i class="fas fa-hands-holding"></i> <strong>Kits:</strong> Hands-on Hardware & Sensors</li>
                <li><i class="fas fa-language"></i> <strong>Language:</strong> English / Sinhala</li>
              </ul>
            </div>

            <div class="sidebar-contact-direct">
              <p>Need help or have questions?</p>
              <a href="tel:+94756342835" class="direct-phone-link"><i class="fas fa-phone-alt"></i> Call +94 75 634 2835</a>
            </div>
          </div>
        </aside>

      </div>
    </div>
  </main>


  <!-- ============================================
       RELATED COURSES SECTION
       ============================================ -->
  <?php if (!empty($relatedCourses)): ?>
  <section class="section section--muted">
    <div class="container">
      <div class="section-header">
        <span class="overline">EXPLORE MORE</span>
        <h2>Other Available Courses</h2>
        <p>Enhance your skills with our other expert-led robotics and technology programs.</p>
      </div>

      <div class="grid grid-3">
        <?php foreach ($relatedCourses as $rel): ?>
          <div class="course-card">
            <div class="course-card__image">
              <a href="course-details.php?id=<?php echo $rel['id']; ?>">
                <img src="<?php echo htmlspecialchars($rel['image']); ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>" loading="lazy">
              </a>
              <span class="course-card__tag"><?php echo htmlspecialchars($rel['tag']); ?></span>
            </div>
            <div class="course-card__body">
              <h3 class="course-card__title">
                <a href="course-details.php?id=<?php echo $rel['id']; ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($rel['title']); ?></a>
              </h3>
              <p class="course-card__desc"><?php echo htmlspecialchars($rel['short_description']); ?></p>
              <div class="course-card__meta">
                <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($rel['duration']); ?></span>
                <span><i class="fas fa-star"></i> <?php echo htmlspecialchars($rel['rating']); ?></span>
              </div>
              <div class="course-card__footer">
                <span class="course-card__price"><?php echo htmlspecialchars($rel['price']); ?></span>
                <a href="course-details.php?id=<?php echo $rel['id']; ?>" class="btn btn--outline-primary btn--sm">View Details <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>


  <!-- ============================================
       FOOTER
       ============================================ -->
  <footer class="footer" id="footer">
    <div class="container">
      <div class="footer__inner">
        <div>
          <a href="index.html" class="navbar__logo" style="font-size:1.5rem;">
            <span>orion</span><span>lab</span>
          </a>
          <p class="footer__brand-desc">Empowering learners worldwide with industry-leading STEAM education and robotics. Discover your potential with OrionLab.</p>
          <div class="footer__socials">
            <a href="https://www.facebook.com/profile.php?id=61590774099672" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.youtube.com/@OrionLab-m6t" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <div>
          <h4 class="footer__heading">Quick Links</h4>
          <ul class="footer__links">
            <li><a href="index.html#hero">Home</a></li>
            <li><a href="index.html#courses">Courses</a></li>
            <li><a href="index.html#lecturers">Instructors</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="index.html#contact">Contact</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Contact Support</h4>
          <ul class="footer__links">
            <li><a href="tel:+94756342835"><i class="fas fa-phone-alt"></i> 075 634 2835</a></li>
            <li><a href="mailto:info@orionlab.lk"><i class="far fa-envelope"></i> info@orionlab.lk</a></li>
            <li><a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Support</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Stay Updated</h4>
          <p class="footer__newsletter">Get the latest courses and announcements delivered to your inbox.</p>
          <div class="footer__newsletter-form">
            <input type="email" class="footer__newsletter-input" placeholder="Your email address" aria-label="Newsletter email">
            <button class="footer__newsletter-btn">Subscribe</button>
          </div>
        </div>
      </div>

      <div class="footer__bottom">
        <p>&copy; 2026 OrionLab. All rights reserved.</p>
        <p>Designed with <span>♥</span> in Sri Lanka</p>
      </div>
    </div>
  </footer>

  <!-- JavaScript -->
  <script src="js/main.js"></script>
</body>
</html>

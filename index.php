<?php
require_once __DIR__ . '/db.php';

$settings  = getSiteSettings();
$courses   = getAllCourses();
$lecturers = getAllLecturers();
$news      = getAllNews();
$gallery   = getGalleryPhotos('all');
$faqs      = getAllFaqs();
$partners  = getAllPartners();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- SEO -->
  <title><?php echo htmlspecialchars($settings['site_name']); ?> — Expert-Led Online Courses & Robotics</title>
  <meta name="description" content="Discover online robotics, STEAM, and IoT courses taught by industry experts at OrionLab. Enroll today!">
  <meta name="keywords" content="online courses, robotics, IoT, STEAM education, OrionLab, Sri Lanka">

  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo htmlspecialchars($settings['site_name']); ?> — STEAM Platform">
  <meta property="og:description" content="Discover online robotics and IoT courses taught by industry experts.">
  <meta property="og:type" content="website">

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Styles -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ============================================
       NAVIGATION
       ============================================ -->
  <nav class="navbar" id="navbar" role="navigation" aria-label="Main Navigation">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span>orion</span><span>lab</span>
      </a>

      <div class="navbar__links" id="nav-links">
        <a href="#hero">Home</a>
        <a href="#courses">Courses</a>
        <a href="#lecturers">Lecturers</a>
        <a href="gallery.php">Gallery</a>
        <a href="#news">News</a>
        <a href="#faq">FAQ</a>
        <a href="#contact">Contact</a>
        <a href="#courses" class="navbar__cta">Get Started</a>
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
    <a href="#hero">Home</a>
    <a href="#courses">Courses</a>
    <a href="#lecturers">Lecturers</a>
    <a href="gallery.php">Gallery</a>
    <a href="#news">News</a>
    <a href="#faq">FAQ</a>
    <a href="#contact">Contact</a>
    <a href="#courses" class="btn btn--primary">Get Started</a>
  </div>


  <!-- ============================================
       SECTION 1: HERO
       ============================================ -->
  <section class="hero section" id="hero">
    <div class="container">
      <div class="hero__inner">
        <div class="hero__content">
          <span class="overline hero__overline reveal">ONLINE LEARNING PLATFORM</span>
          <h1 class="hero__title reveal reveal-delay-1">Unlock Your Potential with <span>Expert-Led</span> Courses</h1>
          <p class="hero__subtitle reveal reveal-delay-2">Join thousands of learners advancing their STEAM, robotics, and IoT skills with OrionLab's hands-on programs.</p>

          <div class="hero__actions reveal reveal-delay-3">
            <a href="#courses" class="btn btn--primary">Explore Courses <i class="fas fa-arrow-right"></i></a>
            <a href="gallery.php" class="btn btn--ghost"><i class="fas fa-images"></i> View Gallery</a>
          </div>

          <div class="hero__stats reveal reveal-delay-4">
            <div class="hero__stat">
              <span class="hero__stat-number" data-count="<?php echo htmlspecialchars($settings['stat_students']); ?>">0</span>
              <span class="hero__stat-label">Students</span>
            </div>
            <div class="hero__stat">
              <span class="hero__stat-number" data-count="<?php echo htmlspecialchars($settings['stat_courses']); ?>">0</span>
              <span class="hero__stat-label">Courses</span>
            </div>
            <div class="hero__stat">
              <span class="hero__stat-number" data-count="<?php echo htmlspecialchars($settings['stat_instructors']); ?>">0</span>
              <span class="hero__stat-label">Instructors</span>
            </div>
            <div class="hero__stat">
              <span class="hero__stat-number" data-count="<?php echo htmlspecialchars($settings['stat_satisfaction']); ?>">0</span>
              <span class="hero__stat-label">Satisfaction %</span>
            </div>
          </div>
        </div>

        <div class="hero__visual reveal reveal-delay-2">
          <img src="assets/images/hero-bg.png" alt="Students collaborating on robotics in modern laboratory" class="hero__image" loading="lazy">
          <div class="hero__shape hero__shape--1"></div>
          <div class="hero__shape hero__shape--2"></div>
          <div class="hero__shape hero__shape--3"></div>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 2: WHY WE'RE SPECIAL
       ============================================ -->
  <section class="section section--alt" id="why-special">
    <div class="container">
      <div class="why-special__inner">
        <div class="why-special__image-wrapper reveal">
          <img src="assets/images/s2.png" alt="OrionLab STEAM Platform Excellence" loading="lazy">
          <div class="why-special__image-badge">
            <strong>5+</strong>
            <span>Years of Excellence</span>
          </div>
        </div>

        <div class="why-special__content">
          <span class="overline reveal">WHY ORIONLAB</span>
          <h2 class="reveal reveal-delay-1">What Makes Us Different</h2>
          <p class="reveal reveal-delay-2">We combine world-class instruction with hands-on projects to deliver an education that prepares you for real-world challenges.</p>

          <div class="why-special__list">
            <div class="why-special__item reveal reveal-delay-2">
              <div class="why-special__icon">
                <i class="fas fa-chalkboard-teacher"></i>
              </div>
              <div>
                <h4>Industry Expert Instructors</h4>
                <p>Learn directly from robotics hardware design professionals and IoT engineers with real-world experience.</p>
              </div>
            </div>

            <div class="why-special__item reveal reveal-delay-3">
              <div class="why-special__icon">
                <i class="fas fa-laptop-code"></i>
              </div>
              <div>
                <h4>Hands-On Project Based</h4>
                <p>Build a portfolio of real hardware and software projects, with guided sensor integration and capstone bots.</p>
              </div>
            </div>

            <div class="why-special__item reveal reveal-delay-4">
              <div class="why-special__icon">
                <i class="fas fa-infinity"></i>
              </div>
              <div>
                <h4>Lifetime Access</h4>
                <p>Enroll once and enjoy access to course materials, kit implementations, and support updates.</p>
              </div>
            </div>

            <div class="why-special__item reveal reveal-delay-5">
              <div class="why-special__icon">
                <i class="fas fa-award"></i>
              </div>
              <div>
                <h4>Recognized Certificates</h4>
                <p>Earn industry-recognized digital and physical certificates upon completing your capstone project.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 3: POPULAR COURSES (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section" id="courses">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">LEARN NEW SKILLS</span>
        <h2>Popular Courses</h2>
        <p>Explore our most popular courses loaded directly from our dynamic database.</p>
      </div>

      <div class="grid grid-3">
        <?php foreach ($courses as $c): ?>
          <div class="course-card reveal">
            <div class="course-card__image">
              <a href="course-details.php?id=<?php echo $c['id']; ?>">
                <img src="<?php echo htmlspecialchars($c['image']); ?>" alt="<?php echo htmlspecialchars($c['title']); ?>" loading="lazy">
              </a>
              <span class="course-card__tag"><?php echo htmlspecialchars($c['tag']); ?></span>
            </div>
            <div class="course-card__body">
              <h3 class="course-card__title">
                <a href="course-details.php?id=<?php echo $c['id']; ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($c['title']); ?></a>
              </h3>
              <p class="course-card__desc"><?php echo htmlspecialchars($c['short_description']); ?></p>
              <div class="course-card__meta">
                <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($c['duration']); ?></span>
                <span><i class="far fa-file-alt"></i> <?php echo htmlspecialchars($c['lessons_count']); ?> Lessons</span>
                <span><i class="fas fa-star"></i> <?php echo htmlspecialchars($c['rating']); ?></span>
              </div>
              <div class="course-card__footer">
                <span class="course-card__price"><?php echo htmlspecialchars($c['price']); ?></span>
                <a href="course-details.php?id=<?php echo $c['id']; ?>" class="btn btn--outline-primary btn--sm">View Details <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 4: OUR LECTURERS (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section section--muted" id="lecturers">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">MEET THE EXPERTS</span>
        <h2>Our Lecturers</h2>
        <p>Learn from world-class professionals who bring years of industry experience directly to your learning journey.</p>
      </div>

      <div class="grid grid-2" style="max-width: 800px; margin: 0 auto;">
        <?php foreach ($lecturers as $lec): ?>
          <div class="lecturer-card reveal">
            <img src="<?php echo htmlspecialchars($lec['photo']); ?>" alt="<?php echo htmlspecialchars($lec['name']); ?>" class="lecturer-card__photo" loading="lazy">
            <h3 class="lecturer-card__name"><?php echo htmlspecialchars($lec['name']); ?></h3>
            <span class="lecturer-card__title"><?php echo htmlspecialchars($lec['title']); ?></span>
            <p class="lecturer-card__bio"><?php echo htmlspecialchars($lec['bio']); ?></p>
            <div class="lecturer-card__socials">
              <a href="<?php echo htmlspecialchars($lec['facebook_url']); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
              <a href="<?php echo htmlspecialchars($lec['youtube_url']); ?>" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 5: GALLERY SHOWCASE (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section section--alt" id="gallery">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">OUR COMMUNITY</span>
        <h2>Learning Community in Action</h2>
        <p>Take a glimpse into our vibrant learning environment, workshops, and community events.</p>
      </div>

      <div class="gallery__grid reveal">
        <?php 
        $showcasePhotos = array_slice($gallery, 0, 6);
        foreach ($showcasePhotos as $g): 
        ?>
          <div class="gallery__item" data-src="<?php echo htmlspecialchars($g['image_path']); ?>">
            <img src="<?php echo htmlspecialchars($g['image_path']); ?>" alt="<?php echo htmlspecialchars($g['title']); ?>" loading="lazy">
            <div class="gallery__overlay">
              <i class="fas fa-expand"></i>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Featured Video Showcase -->
      <div class="gallery__video-showcase reveal" style="margin-top: 3.5rem;">
        <div style="text-align: center; margin-bottom: 20px;">
          <span style="color: var(--accent); font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">FEATURED VIDEO SHOWCASE</span>
          <h3 style="font-size: 1.75rem; margin-top: 6px;">Watch OrionLab STEAM & Robotics in Action</h3>
        </div>
        <div class="video-card" style="position: relative; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-xl); aspect-ratio: 16 / 9; max-width: 900px; margin: 0 auto; background: #000;">
          <video src="assets/videos/orionlab-intro.mp4" poster="assets/videos/poster.jpg" controls preload="auto" playsinline style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-lg); display: block;"></video>
        </div>
      </div>

      <div class="gallery__more reveal" style="text-align: center; margin-top: 2.5rem;">
        <a href="gallery.php" class="btn btn--primary">View All Albums & Gallery <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="lightbox" id="lightbox" role="dialog" aria-label="Image preview">
    <button class="lightbox__close" id="lightbox-close" aria-label="Close lightbox"><i class="fas fa-times"></i></button>
    <img src="" alt="Gallery preview" class="lightbox__img" id="lightbox-img">
  </div>


  <!-- ============================================
       SECTION 6: LATEST NEWS (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section" id="news">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">STAY INFORMED</span>
        <h2>Latest News & Updates</h2>
        <p>Stay up to date with the latest trends, platform updates, and career insights from OrionLab.</p>
      </div>

      <div class="grid grid-3">
        <?php foreach ($news as $item): ?>
          <article class="news-card reveal">
            <div class="news-card__image">
              <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
            </div>
            <div class="news-card__body">
              <div class="news-card__meta">
                <span class="news-card__date"><?php echo date('M j, Y', strtotime($item['published_date'])); ?></span>
                <span class="news-card__category"><?php echo htmlspecialchars($item['category']); ?></span>
              </div>
              <h3 class="news-card__title"><?php echo htmlspecialchars($item['title']); ?></h3>
              <p class="news-card__excerpt"><?php echo htmlspecialchars($item['excerpt']); ?></p>
              <a href="#" class="news-card__link">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 7: OUR PARTNERS (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section section--muted" id="partners">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">COLLABORATIONS</span>
        <h2>Trusted by Industry Leaders</h2>
        <p>We collaborate with world-leading companies to bring you the most relevant and up-to-date learning experiences.</p>
      </div>

      <div class="partners__track-wrapper reveal">
        <div class="partners__track" id="partners-track">
          <?php for ($loop = 0; $loop < 2; $loop++): ?>
            <?php foreach ($partners as $p): ?>
              <div class="partners__logo"><i class="<?php echo htmlspecialchars($p['icon_class']); ?>"></i> <?php echo htmlspecialchars($p['name']); ?></div>
            <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 8: FAQ (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section section--alt" id="faq">
    <div class="container">
      <div class="section-header reveal">
        <span class="overline">GOT QUESTIONS?</span>
        <h2>Frequently Asked Questions</h2>
        <p>Find answers to common questions about our platform, courses, and enrollment process.</p>
      </div>

      <div class="faq__list">
        <?php foreach ($faqs as $faq): ?>
          <div class="faq__item reveal">
            <button class="faq__question" aria-expanded="false">
              <?php echo htmlspecialchars($faq['question']); ?>
              <span class="faq__icon"><i class="fas fa-plus"></i></span>
            </button>
            <div class="faq__answer">
              <p><?php echo htmlspecialchars($faq['answer']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ============================================
       SECTION 9: CONTACT & MYSQL FORM SUBMISSION
       ============================================ -->
  <section class="section" id="contact">
    <div class="container">
      <div class="contact__inner">
        <!-- Left Column - Info -->
        <div class="contact__info reveal">
          <span class="overline">REACH OUT</span>
          <h2>Get in Touch</h2>
          <p>Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

          <div class="contact__details">
            <div class="contact__detail">
              <div class="contact__detail-icon">
                <i class="far fa-envelope"></i>
              </div>
              <span><?php echo htmlspecialchars($settings['contact_email']); ?></span>
            </div>
            <div class="contact__detail">
              <div class="contact__detail-icon">
                <i class="fas fa-phone-alt"></i>
              </div>
              <span><?php echo htmlspecialchars($settings['contact_phone']); ?></span>
            </div>
            <div class="contact__detail">
              <div class="contact__detail-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <span><?php echo htmlspecialchars($settings['contact_address']); ?></span>
            </div>
          </div>

          <div class="contact__socials">
            <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Right Column - Form -->
        <div class="contact__form reveal reveal-delay-1">
          <form id="contact-form" action="api/contact.php" method="POST" novalidate>
            <div class="form__row">
              <div class="form__group">
                <label for="name">Full Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" class="form__input" placeholder="John Doe" required>
                <span class="form__error">Please enter your name</span>
              </div>
              <div class="form__group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" class="form__input" placeholder="john@example.com" required>
                <span class="form__error">Please enter a valid email</span>
              </div>
            </div>

            <div class="form__row">
              <div class="form__group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" class="form__input" placeholder="+94 77 000 0000">
              </div>
              <div class="form__group">
                <label for="subject">Subject <span class="required">*</span></label>
                <select id="subject" name="subject" class="form__select form__input" required>
                  <option value="" disabled selected>Select a topic</option>
                  <option value="general">General Inquiry</option>
                  <option value="course">Course Information</option>
                  <option value="partnership">Partnership</option>
                  <option value="support">Technical Support</option>
                </select>
                <span class="form__error">Please select a subject</span>
              </div>
            </div>

            <div class="form__group">
              <label for="message">Message <span class="required">*</span></label>
              <textarea id="message" name="message" class="form__textarea" placeholder="Tell us how we can help..." required></textarea>
              <span class="form__error">Please enter your message</span>
            </div>

            <button type="submit" class="btn btn--primary form__submit">
              Send Message <i class="fas fa-paper-plane"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Success Toast -->
  <div class="toast" id="toast">
    <i class="fas fa-check-circle"></i> Message sent & saved to database!
  </div>


  <!-- ============================================
       FOOTER
       ============================================ -->
  <footer class="footer" id="footer">
    <div class="container">
      <div class="footer__inner">
        <div>
          <a href="index.php" class="navbar__logo" style="font-size:1.5rem;">
            <span>orion</span><span>lab</span>
          </a>
          <p class="footer__brand-desc">Empowering learners worldwide with industry-leading online education. Discover your potential with OrionLab.</p>
          <div class="footer__socials">
            <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo htmlspecialchars($settings['youtube_url']); ?>" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <div>
          <h4 class="footer__heading">Quick Links</h4>
          <ul class="footer__links">
            <li><a href="#hero">Home</a></li>
            <li><a href="#why-special">About Us</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#lecturers">Instructors</a></li>
            <li><a href="gallery.php">Gallery</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Support</h4>
          <ul class="footer__links">
            <li><a href="#contact">Contact Us</a></li>
            <li><a href="#faq">FAQ</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Stay Updated</h4>
          <p class="footer__newsletter">Get the latest courses and offers delivered to your inbox.</p>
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

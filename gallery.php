<?php
require_once __DIR__ . '/db.php';

$settings = getSiteSettings();
$albums   = getGalleryAlbums();
$photos   = getGalleryPhotos('all');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Photo Gallery & Albums — <?php echo htmlspecialchars($settings['site_name']); ?></title>
  <meta name="description" content="Browse photo albums of Certificate Award Ceremonies, Embilipitiya events, and Robotic Courses workshops at OrionLab.">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Styles -->
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* Album Page Specific Custom Styles */
    .gallery-hero {
      padding: 120px 0 60px;
      background: linear-gradient(135deg, rgba(61, 90, 128, 0.05) 0%, rgba(238, 108, 77, 0.05) 100%);
      text-align: center;
      border-bottom: 1px solid var(--border);
    }

    .gallery-hero h1 {
      font-size: 2.75rem;
      margin-bottom: 16px;
    }

    .gallery-hero p {
      font-size: 1.1rem;
      color: var(--text-secondary);
      max-width: 650px;
      margin: 0 auto;
    }

    /* Album Categories Grid */
    .album-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 24px;
      margin-bottom: 48px;
    }

    .album-card {
      background: var(--surface-alt);
      border-radius: var(--radius-lg);
      border: 1px solid var(--border);
      overflow: hidden;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: var(--shadow-sm);
    }

    .album-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-xl);
      border-color: var(--primary);
    }

    .album-card__cover {
      height: 220px;
      position: relative;
      overflow: hidden;
    }

    .album-card__cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s var(--ease);
    }

    .album-card:hover .album-card__cover img {
      transform: scale(1.08);
    }

    .album-card__badge {
      position: absolute;
      top: 16px;
      right: 16px;
      background: rgba(0, 0, 0, 0.75);
      backdrop-filter: blur(8px);
      color: #fff;
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      font-size: 0.8rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .album-card__content {
      padding: 24px;
    }

    .album-card__title {
      font-size: 1.25rem;
      margin-bottom: 8px;
      color: var(--text-primary);
    }

    .album-card__meta {
      font-size: 0.875rem;
      color: var(--text-muted);
      display: flex;
      align-items: center;
      gap: 16px;
    }

    /* Filter Tabs */
    .filter-tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 40px;
    }

    .filter-tab {
      padding: 10px 24px;
      border-radius: var(--radius-pill);
      background: var(--surface-alt);
      border: 1px solid var(--border);
      color: var(--text-secondary);
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      transition: var(--transition);
    }

    .filter-tab:hover,
    .filter-tab.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
      box-shadow: var(--shadow-md);
    }

    /* Full Gallery Grid */
    .album-photo-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
    }

    .photo-card {
      position: relative;
      border-radius: var(--radius-md);
      overflow: hidden;
      aspect-ratio: 4 / 3;
      background: var(--surface-muted);
      cursor: pointer;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }

    .photo-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-lg);
    }

    .photo-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s var(--ease);
    }

    .photo-card:hover img {
      transform: scale(1.06);
    }

    .photo-card__overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 20px;
      opacity: 0;
      transition: opacity 0.3s var(--ease);
    }

    .photo-card:hover .photo-card__overlay {
      opacity: 1;
    }

    .photo-card__title {
      color: #fff;
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .photo-card__category {
      color: var(--accent-light);
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .photo-card__zoom-icon {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(4px);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.9rem;
    }

    /* Custom Lightbox Navigation */
    .lightbox__nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(4px);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      cursor: pointer;
      border: none;
      transition: var(--transition);
      z-index: 2010;
    }

    .lightbox__nav:hover {
      background: rgba(255,255,255,0.3);
    }

    .lightbox__nav--prev { left: 24px; }
    .lightbox__nav--next { right: 24px; }

    .lightbox__caption {
      position: absolute;
      bottom: 24px;
      color: #fff;
      font-size: 1rem;
      text-align: center;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(8px);
      padding: 10px 24px;
      border-radius: var(--radius-pill);
    }
  </style>
</head>
<body>

  <!-- ============================================
       NAVIGATION
       ============================================ -->
  <nav class="navbar scrolled" id="navbar" role="navigation" aria-label="Main Navigation">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span>orion</span><span>lab</span>
      </a>

      <div class="navbar__links" id="nav-links">
        <a href="index.php#hero">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#lecturers">Lecturers</a>
        <a href="gallery.php" class="active">Gallery</a>
        <a href="index.php#news">News</a>
        <a href="index.php#faq">FAQ</a>
        <a href="index.php#contact">Contact</a>
        <a href="index.php#courses" class="navbar__cta">Get Started</a>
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
    <a href="index.php#hero">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#lecturers">Lecturers</a>
    <a href="gallery.php">Gallery</a>
    <a href="index.php#news">News</a>
    <a href="index.php#faq">FAQ</a>
    <a href="index.php#contact">Contact</a>
    <a href="index.php#courses" class="btn btn--primary">Get Started</a>
  </div>


  <!-- ============================================
       HERO HEADER
       ============================================ -->
  <section class="gallery-hero">
    <div class="container">
      <span class="overline reveal">OUR MEMORIES & MILESTONES</span>
      <h1 class="reveal reveal-delay-1">Photo Gallery & Albums</h1>
      <p class="reveal reveal-delay-2">Explore moments from our Certificate Award Ceremonies, Embilipitiya events, interactive Robotics courses, and student capstone showcases.</p>
    </div>
  </section>


  <!-- ============================================
       MAIN GALLERY CONTENT (DYNAMIC MYSQL)
       ============================================ -->
  <section class="section" id="albums-section">
    <div class="container">

      <!-- ALBUM SUMMARY CARDS -->
      <div class="section-header reveal" style="text-align: left; margin-bottom: 24px;">
        <span class="overline">FEATURED COLLECTIONS</span>
        <h2>Explore By Album</h2>
      </div>

      <div class="album-cards reveal">
        <?php foreach ($albums as $alb): ?>
          <div class="album-card" onclick="filterGallery('<?php echo htmlspecialchars($alb['category']); ?>')">
            <div class="album-card__cover">
              <img src="<?php echo htmlspecialchars($alb['cover_image']); ?>" alt="<?php echo htmlspecialchars($alb['title']); ?>" loading="lazy">
              <div class="album-card__badge"><i class="fas fa-images"></i> <?php echo htmlspecialchars($alb['photo_count']); ?> Photos</div>
            </div>
            <div class="album-card__content">
              <h3 class="album-card__title"><?php echo htmlspecialchars($alb['title']); ?></h3>
              <div class="album-card__meta">
                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($alb['location']); ?></span>
                <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($alb['year']); ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- FILTER TABS -->
      <div class="filter-tabs reveal">
        <button class="filter-tab active" onclick="filterGallery('all')">All Photos (<?php echo count($photos); ?>)</button>
        <button class="filter-tab" onclick="filterGallery('embilipitiya')">🏆 Embilipitiya Award Ceremony</button>
        <button class="filter-tab" onclick="filterGallery('robotics')">🤖 Robotic Courses</button>
        <button class="filter-tab" onclick="filterGallery('projects')">⚡ Capstone Projects</button>
      </div>

      <!-- PHOTO GALLERY GRID -->
      <div class="album-photo-grid reveal" id="photo-grid">
        <!-- Rendered dynamically via JS -->
      </div>

      <!-- Featured Native Landscape Video Player -->
      <div class="gallery__video-showcase reveal" style="margin-top: 4rem;">
        <div style="text-align: center; margin-bottom: 20px;">
          <span style="color: var(--accent); font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">FEATURED VIDEO SHOWCASE</span>
          <h3 style="font-size: 1.75rem; margin-top: 6px;">Watch OrionLab STEAM & Robotics in Action</h3>
        </div>
        <div class="video-card" style="position: relative; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-xl); aspect-ratio: 16 / 9; max-width: 900px; margin: 0 auto; background: #000;">
          <video src="assets/videos/orionlab-intro.mp4" poster="assets/videos/poster.jpg" controls preload="auto" playsinline style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-lg); display: block;"></video>
        </div>
      </div>

    </div>
  </section>


  <!-- LIGHTBOX MODAL -->
  <div class="lightbox" id="lightbox" role="dialog" aria-label="Image Preview">
    <button class="lightbox__close" id="lightbox-close" aria-label="Close Lightbox"><i class="fas fa-times"></i></button>
    <button class="lightbox__nav lightbox__nav--prev" id="lightbox-prev" aria-label="Previous Image"><i class="fas fa-chevron-left"></i></button>
    <img src="" alt="Gallery Preview" class="lightbox__img" id="lightbox-img">
    <button class="lightbox__nav lightbox__nav--next" id="lightbox-next" aria-label="Next Image"><i class="fas fa-chevron-right"></i></button>
    <div class="lightbox__caption" id="lightbox-caption">Photo 1 of <?php echo count($photos); ?></div>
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
            <li><a href="index.php#hero">Home</a></li>
            <li><a href="index.php#courses">Courses</a></li>
            <li><a href="gallery.php">Gallery & Albums</a></li>
            <li><a href="index.php#lecturers">Instructors</a></li>
            <li><a href="index.php#contact">Contact Us</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Support</h4>
          <ul class="footer__links">
            <li><a href="index.php#faq">FAQ</a></li>
            <li><a href="index.php#contact">Help Center</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer__heading">Contact Info</h4>
          <p class="footer__newsletter"><strong>Email:</strong> <?php echo htmlspecialchars($settings['contact_email']); ?></p>
          <p class="footer__newsletter"><strong>Phone:</strong> <?php echo htmlspecialchars($settings['contact_phone']); ?></p>
          <p class="footer__newsletter"><strong>Address:</strong> <?php echo htmlspecialchars($settings['contact_address']); ?></p>
        </div>
      </div>

      <div class="footer__bottom">
        <p>&copy; 2026 OrionLab. All rights reserved.</p>
        <p>Designed with <span>♥</span> in Sri Lanka</p>
      </div>
    </div>
  </footer>


  <!-- JS & Dynamic Gallery Logic -->
  <script src="js/main.js"></script>
  <script>
    // Dynamic MySQL Photo Dataset
    const galleryData = <?php echo json_encode(array_map(function($p) {
        return [
            'id' => (int)$p['id'],
            'src' => $p['image_path'],
            'album' => $p['album_category'],
            'title' => $p['title']
        ];
    }, $photos)); ?>;

    let currentFilteredList = [...galleryData];
    let currentIndex = 0;

    const photoGrid = document.getElementById('photo-grid');
    const lightboxModal = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');
    const closeBtn = document.getElementById('lightbox-close');

    function renderGallery(items) {
      photoGrid.innerHTML = '';
      items.forEach((item, index) => {
        const card = document.createElement('div');
        card.className = 'photo-card reveal revealed';
        card.onclick = () => openLightboxAt(index);

        card.innerHTML = `
          <img src="${item.src}" alt="${item.title}" loading="lazy">
          <div class="photo-card__zoom-icon"><i class="fas fa-search-plus"></i></div>
          <div class="photo-card__overlay">
            <div class="photo-card__category">${getCategoryLabel(item.album)}</div>
            <div class="photo-card__title">${item.title}</div>
          </div>
        `;
        photoGrid.appendChild(card);
      });
    }

    function getCategoryLabel(album) {
      switch(album) {
        case 'embilipitiya': return '🏆 Award Ceremony';
        case 'robotics': return '🤖 Robotic Courses';
        case 'projects': return '⚡ Capstone Project';
        default: return 'Gallery';
      }
    }

    function filterGallery(category) {
      document.querySelectorAll('.filter-tab').forEach(tab => tab.classList.remove('active'));
      const activeBtn = Array.from(document.querySelectorAll('.filter-tab')).find(btn => {
        if (category === 'all') return btn.innerText.includes('All Photos');
        if (category === 'embilipitiya') return btn.innerText.includes('Embilipitiya');
        if (category === 'robotics') return btn.innerText.includes('Robotic');
        if (category === 'projects') return btn.innerText.includes('Capstone');
        return false;
      });
      if (activeBtn) activeBtn.classList.add('active');

      if (category === 'all') {
        currentFilteredList = [...galleryData];
      } else {
        currentFilteredList = galleryData.filter(item => item.album === category);
      }

      renderGallery(currentFilteredList);
    }

    function openLightboxAt(index) {
      currentIndex = index;
      updateLightbox();
      lightboxModal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function updateLightbox() {
      const item = currentFilteredList[currentIndex];
      if (!item) return;
      lightboxImage.src = item.src;
      lightboxImage.alt = item.title;
      lightboxCaption.innerText = `${item.title} (${currentIndex + 1} of ${currentFilteredList.length})`;
    }

    function prevPhoto() {
      currentIndex = (currentIndex - 1 + currentFilteredList.length) % currentFilteredList.length;
      updateLightbox();
    }

    function nextPhoto() {
      currentIndex = (currentIndex + 1) % currentFilteredList.length;
      updateLightbox();
    }

    function closeLightboxModal() {
      lightboxModal.classList.remove('active');
      document.body.style.overflow = '';
    }

    prevBtn.onclick = (e) => { e.stopPropagation(); prevPhoto(); };
    nextBtn.onclick = (e) => { e.stopPropagation(); nextPhoto(); };
    closeBtn.onclick = closeLightboxModal;

    lightboxModal.onclick = (e) => {
      if (e.target === lightboxModal) closeLightboxModal();
    };

    document.addEventListener('keydown', (e) => {
      if (!lightboxModal.classList.contains('active')) return;
      if (e.key === 'Escape') closeLightboxModal();
      if (e.key === 'ArrowLeft') prevPhoto();
      if (e.key === 'ArrowRight') nextPhoto();
    });

    // Initial render
    renderGallery(galleryData);
  </script>
</body>
</html>

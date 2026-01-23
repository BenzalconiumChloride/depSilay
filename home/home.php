<?php
require_once 'global-library/database.php';

$stmt = $conn->prepare("
    SELECT
        n.tId,
        n.nHeader,
        n.nContent,
        n.thumbnail,
        n.eventDate,
        n.newsType,
        n.dateAdded,
        GROUP_CONCAT(
            ni.image_path 
            ORDER BY ni.display_order 
            SEPARATOR ','
        ) as additional_images
    FROM tblnews n
    LEFT JOIN tblnews_images ni ON n.tId = ni.news_id AND ni.isDeleted = 0
    WHERE n.isDeleted = 0 AND n.newsType = 'memo'
    GROUP BY n.tId
    ORDER BY 
        CASE 
            WHEN n.eventDate IS NOT NULL THEN STR_TO_DATE(n.eventDate, '%Y-%m-%d')
            ELSE STR_TO_DATE(n.dateAdded, '%Y-%m-%d %H:%i:%s')
        END DESC
");
$stmt->execute();
$allNews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<style>
    .carousel-img {
        height: clamp(100px, 120vw, 350px);
        width: 100%;
        object-fit: contain;
    }

    .font-color {
        color: white;
    }
</style>
<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>home/css/news.css">
<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>memoranda/css/memoranda.css">
<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>home/css/features.css">

<div class="particles"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- <div class="announcement-banner">
    <i class="bi bi-exclamation-triangle-fill"></i> <strong>LATEST:</strong> School Year 2024-2025 Enrollment is now open. Visit your nearest school or check our forms section for requirements.
</div> -->

<section id="home" class="hero-section" style="top: -30px;">
    <div class="hero-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>
    <div class="container text-center hero-content parallax-layer">
        <div class="row justify-content-center logo-row mb-5">
            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" class="gov-logo">
            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedSilay.png" class="gov-logo">
            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/transparencySeal.png" class="gov-logo">
        </div>

        <h1><i class="bi bi-mortarboard-fill"></i> Welcome to DepEd Division of Silay</h1>
        <p class="lead">Empowering Education, Building the Future</p>
        <a class="btn btn-deped btn-lg mt-4" href="#memo">
            <span>News & Updates</span>
            <i class="bi bi-arrow-right-circle-fill"></i>
        </a>
    </div>
</section>

<section class="parallax-features-wrapper" id="featuresSection">
    <div class="parallax-bg-layer" id="parallaxBg">
        <div class="parallax-shape parallax-shape-1" data-speed="0.3"></div>
        <div class="parallax-shape parallax-shape-2" data-speed="0.5"></div>
        <div class="parallax-shape parallax-shape-3" data-speed="0.4"></div>
        <div class="parallax-shape parallax-shape-4" data-speed="0.6"></div>
    </div>

    <div class="container features-content-layer" id="featuresContent">
        <div class="main-container">
            <div class="carousel-section">
                <div class="carousel-container">
                     <button class="nav-arrow up pulse-effect">
                        <i class="bi bi-arrow-up-circle" style="color: black;"></i>
                    </button>
                    <div class="carousel-track">
                        <div class="card" data-index="0" data-name="Luffy" data-role="Founder">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Luffy - Founder" style="object-fit: contain;">
                        </div>
                        <div class="card" data-index="1" data-name="Monkey D. Luffy" data-role="Creative Director">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Monkey D. Luffy - Creative Director" style="object-fit: contain;">
                        </div>
                        <div class="card" data-index="2" data-name="Luffy chan" data-role="Lead Developer">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Luffy chan - Lead Developer" style="object-fit: contain;">
                        </div>
                        <div class="card" data-index="3" data-name="Lucy" data-role="UX Designer">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Lucy - UX Designer" style="object-fit: contain;">
                        </div>
                        <div class="card" data-index="4" data-name="Luffy kun" data-role="Marketing Manager">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Luffy kun - Marketing Manager" style="object-fit: contain;">
                        </div>
                        <div class="card" data-index="5" data-name="Monkey chan" data-role="Product Manager">
                            <img src="<?php echo WEB_ROOT; ?>assets/images/upload/depedLogo.png" alt="Monkey chan - Product Manager" style="object-fit: contain;">
                        </div>
                    </div>
                      <button class="nav-arrow down pulse-effect">
                        <i class="bi bi-arrow-down-circle" style="color: black;"></i>
                    </button>
                </div>
            </div>

            <div class="controls-section">
                <div class="nav-controls">
                    <button class="nav-arrow up pulse-effect">
                        <i class="bi bi-arrow-up-circle" style="color: black;"></i>
                    </button>

                    <button class="nav-arrow down pulse-effect">
                        <i class="bi bi-arrow-down-circle" style="color: black;"></i>
                    </button>
                </div>

                <div class="member-info">
                    <h2 class="member-name">Luffy</h2>
                    <p class="member-role">Founder</p>
                </div>

                <div class="dots">
                    <div class="dot active" data-index="0"></div>
                    <div class="dot" data-index="1"></div>
                    <div class="dot" data-index="2"></div>
                    <div class="dot" data-index="3"></div>
                    <div class="dot" data-index="4"></div>
                    <div class="dot" data-index="5"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="memo-section" id="memo">
    <div class="header-banner">
        <div class="container align-items-center justify-content-center">
            <h1 class="text-center"><i class="fas fa-newspaper"></i> News & Updates</h1>
            <p class="text-center">Stay informed with the latest announcements and events from DepEd Division</p>
        </div>
    </div>

    <div class="container mt-4">
        <div class="search-box">
            <input type="text" class="form-control" id="searchInput" placeholder="Search news and updates...">
            <button type="button" onclick="searchNews()">
                <i class="bi bi-search"></i>
            </button>
        </div>

        <div class="row">
            <div class="col-lg-8">

                <?php if (!empty($allNews)): ?>
                    <?php foreach ($allNews as $index => $news):
                        // Build images array
                        $images = [];
                        if ($news['thumbnail']) {
                            $images[] = $news['thumbnail'];
                        }
                        if ($news['additional_images']) {
                            $additionalImages = explode(',', $news['additional_images']);
                            // Add only images that aren't already in the array
                            foreach ($additionalImages as $img) {
                                if (!in_array($img, $images)) {
                                    $images[] = $img;
                                }
                            }
                        }
                        $imageCount = count($images);
                        $imagesJson = htmlspecialchars(json_encode($images), ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="news-card"
                            data-title="<?= strtolower(htmlspecialchars($news['nHeader'])) ?>"
                            data-excerpt="<?= strtolower(htmlspecialchars(substr($news['nContent'], 0, 150))) ?>">

                            <div style="position: relative;">
                                <img src="<?= $news['thumbnail']
                                                ? WEB_ROOT . 'administrator-page/assets/uploads/news/' . $news['thumbnail']
                                                : WEB_ROOT . 'administrator-page/news-and-updates/images/depedSilay.png'; ?>"
                                    alt="<?= htmlspecialchars($news['nHeader']) ?>"
                                    style="object-fit:cover; cursor: pointer;"
                                    onclick='openGallery(<?= $imagesJson ?>, 0)'
                                    title="Click to view images">

                                <?php if ($index === 0): ?>
                                    <span class="news-badge badge-latest">LATEST</span>
                                <?php endif; ?>

                                <?php if ($imageCount > 1): ?>
                                    <span class="image-count-badge">
                                        <i class="fas fa-images"></i> <?= $imageCount ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>
                                        <?= date('F d, Y', strtotime($news['eventDate'] ?: $news['dateAdded'])) ?>
                                    </span>
                                </div>

                                <h3 class="news-title"><?= htmlspecialchars($news['nHeader']) ?></h3>

                                <p class="news-excerpt" id="excerpt-<?= $news['tId'] ?>">
                                    <?= htmlspecialchars(substr($news['nContent'], 0, 180)) ?>...
                                </p>

                                <div class="news-content" id="content-<?= $news['tId'] ?>">
                                    <p><?= nl2br(htmlspecialchars($news['nContent'])) ?></p>

                                    <?php if ($imageCount > 1): ?>
                                        <div style="margin-top: 20px;">
                                            <strong>Additional Images (<?= $imageCount ?>):</strong>
                                            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                                                <?php foreach ($images as $imgIndex => $imgPath): ?>
                                                    <img src="<?= WEB_ROOT . 'administrator-page/assets/uploads/news/' . $imgPath ?>"
                                                        style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border-radius: 5px;"
                                                        onclick='openGallery(<?= $imagesJson ?>, <?= $imgIndex ?>)'
                                                        title="Click to view">
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <a href="javascript:void(0);"
                                    class="read-more"
                                    id="toggle-<?= $news['tId'] ?>"
                                    onclick="toggleContent(<?= $news['tId'] ?>)">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">No memoranda available at this time.</p>
                <?php endif; ?>

            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget">
                    <h5><i class="fas fa-calendar-check"></i> Upcoming Events</h5>
                    <?php
                    $stmt = $conn->prepare(" 
                        SELECT 
                            eId, eventTitle, eventDate 
                        FROM upcomingevents 
                        WHERE isDeleted = 0 
                        ORDER BY 
                            CASE 
                                WHEN eventDate IS NOT NULL THEN STR_TO_DATE(eventDate, '%Y-%m-%d') 
                                ELSE STR_TO_DATE(dateAdded, '%Y-%m-%d %H:%i:%s') 
                            END DESC 
                    ");
                    $stmt->execute();
                    while ($allNews = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                        <div class="upcoming-event">
                            <div class="event-date"><?= date('F d, Y', strtotime($allNews['eventDate'] ?: $allNews['dateAdded'])) ?></div>
                            <div class="event-title"><?= htmlspecialchars($allNews['eventTitle']) ?></div>
                        </div>
                    <?php
                    }
                    ?>
                </div>

                <div class="sidebar-widget">
                    <h5><i class="fas fa-link"></i> Quick Links</h5>
                    <a href="#" class="quick-link">
                        <i class="fas fa-file-alt"></i>
                        <span>Memorandums</span>
                    </a>
                    <a href="#" class="quick-link">
                        <i class="fas fa-download"></i>
                        <span>Downloads</span>
                    </a>
                    <a href="#" class="quick-link">
                        <i class="fas fa-phone"></i>
                        <span>Contact Us</span>
                    </a>
                </div>

                <div class="sidebar-widget">
                    <h5><i class="fas fa-archive"></i> Archives</h5>
                    <select class="form-select">
                        <option>January 2026</option>
                        <option>December 2025</option>
                        <option>November 2025</option>
                        <option>October 2025</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Image Gallery Modal -->
<div id="imageModal">
    <div class="modal-content-wrapper">
        <span class="close-btn" onclick="closeModal()">&times;</span>

        <a class="modal-nav modal-prev" onclick="changeImage(-1)">&#10094;</a>
        <a class="modal-nav modal-next" onclick="changeImage(1)">&#10095;</a>

        <img id="modalImage" alt="Full size image">

        <div class="image-counter" id="imageCounter"></div>

        <div class="thumbnail-gallery" id="thumbnailGallery"></div>
    </div>
</div>
<script src="<?php echo WEB_ROOT;?>home/js/features.js"></script>
<script>
    let currentImages = [];
    let currentImageIndex = 0;
    const baseUrl = '<?= WEB_ROOT ?>administrator-page/assets/uploads/news/';

    function searchNews() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const allCards = document.querySelectorAll('.news-card');

        allCards.forEach(card => {
            const title = card.dataset.title;
            const excerpt = card.dataset.excerpt;

            if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            searchNews();
        }
    });

    function toggleContent(newsId) {
        const content = document.getElementById('content-' + newsId);
        const excerpt = document.getElementById('excerpt-' + newsId);
        const toggleBtn = document.getElementById('toggle-' + newsId);

        if (content.classList.contains('expanded')) {
            content.classList.remove('expanded');
            excerpt.classList.remove('hidden');
            toggleBtn.innerHTML = 'Read More <i class="fas fa-arrow-right"></i>';
        } else {
            content.classList.add('expanded');
            excerpt.classList.add('hidden');
            toggleBtn.innerHTML = 'Read Less <i class="fas fa-arrow-up"></i>';
        }
    }

    function openGallery(images, startIndex = 0) {
        currentImages = images;
        currentImageIndex = startIndex;

        document.getElementById('imageModal').style.display = 'block';
        updateGalleryDisplay();
        createThumbnails();
    }

    function updateGalleryDisplay() {
        const modalImage = document.getElementById('modalImage');
        const counter = document.getElementById('imageCounter');

        modalImage.src = baseUrl + currentImages[currentImageIndex];
        counter.textContent = `${currentImageIndex + 1} / ${currentImages.length}`;

        // Update thumbnail active state
        document.querySelectorAll('.thumbnail-item').forEach((thumb, index) => {
            if (index === currentImageIndex) {
                thumb.classList.add('active');
            } else {
                thumb.classList.remove('active');
            }
        });
    }

    function createThumbnails() {
        const gallery = document.getElementById('thumbnailGallery');
        gallery.innerHTML = '';

        if (currentImages.length > 1) {
            currentImages.forEach((img, index) => {
                const thumb = document.createElement('img');
                thumb.src = baseUrl + img;
                thumb.className = 'thumbnail-item';
                if (index === currentImageIndex) {
                    thumb.classList.add('active');
                }
                thumb.onclick = () => {
                    currentImageIndex = index;
                    updateGalleryDisplay();
                };
                gallery.appendChild(thumb);
            });
        }
    }

    function changeImage(direction) {
        currentImageIndex += direction;

        // Loop around
        if (currentImageIndex >= currentImages.length) {
            currentImageIndex = 0;
        } else if (currentImageIndex < 0) {
            currentImageIndex = currentImages.length - 1;
        }

        updateGalleryDisplay();
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
        currentImages = [];
        currentImageIndex = 0;
    }

    // Close modal when clicking outside the image
    document.getElementById('imageModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('imageModal').style.display === 'block') {
            if (e.key === 'Escape') {
                closeModal();
            } else if (e.key === 'ArrowRight') {
                changeImage(1);
            } else if (e.key === 'ArrowLeft') {
                changeImage(-1);
            }
        }
    });
</script>
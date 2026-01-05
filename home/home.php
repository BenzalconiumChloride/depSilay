<style>
.logo-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}

.gov-logo {
    width: clamp(80px, 20vw, 150px);
    height: auto;
    object-fit: contain;
}
</style>

<div class="particles"></div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- <div class="announcement-banner">
    <i class="bi bi-exclamation-triangle-fill"></i> <strong>LATEST:</strong> School Year 2024-2025 Enrollment is now open. Visit your nearest school or check our forms section for requirements.
</div> -->

<section id="home" class="hero-section">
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
        <button class="btn btn-deped btn-lg mt-4">
            <span>Learn More About Us</span>
            <i class="bi bi-arrow-right-circle-fill"></i>
        </button>
    </div>
</section>

<section class="content-section" id="content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card reveal">
                    <div class="card-header">
                        <i class="bi bi-newspaper"></i> Latest News & Updates
                    </div>
                    <div class="card-body">
                        <div class="news-item">
                            <h5><i class="bi bi-calendar-check-fill text-primary"></i> School Year Opening Ceremonies</h5>
                            <p class="text-muted"><i class="bi bi-clock-fill"></i> December 20, 2025</p>
                            <p>The Division Office successfully conducted the opening ceremonies for School Year 2024-2025. All schools in the division participated with enthusiastic teachers and students.</p>
                            <button class="btn btn-sm btn-deped">
                                Read More <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                        <hr>
                        <div class="news-item">
                            <h5><i class="bi bi-award-fill text-warning"></i> Recognition of Outstanding Teachers</h5>
                            <p class="text-muted"><i class="bi bi-clock-fill"></i> December 18, 2025</p>
                            <p>We are proud to recognize our exemplary teachers who have shown exceptional dedication to education excellence this year.</p>
                            <button class="btn btn-sm btn-deped">
                                Read More <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                        <hr>
                        <div class="news-item">
                            <h5><i class="bi bi-laptop-fill text-success"></i> Digital Learning Resources Available</h5>
                            <p class="text-muted"><i class="bi bi-clock-fill"></i> December 15, 2025</p>
                            <p>New digital learning materials and resources are now available through our Library Hub. Access them anytime for enhanced learning experience.</p>
                            <button class="btn btn-sm btn-deped">
                                Read More <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card mt-4 reveal">
                    <div class="card-header">
                        <i class="bi bi-megaphone-fill"></i> Important Announcements
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3 animated-item" style="animation-delay: 0.1s;">
                                <i class="bi bi-check-circle-fill text-success"></i> <strong>Enrollment Period Extended</strong> - New deadline: January 15, 2026
                            </li>
                            <li class="mb-3 animated-item" style="animation-delay: 0.2s;">
                                <i class="bi bi-check-circle-fill text-success"></i> <strong>Teacher Training Workshop</strong> - Schedule posted in Calendar section
                            </li>
                            <li class="mb-3 animated-item" style="animation-delay: 0.3s;">
                                <i class="bi bi-check-circle-fill text-success"></i> <strong>Health Protocols Update</strong> - New guidelines now available
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="quick-links reveal">
                    <h5 class="mb-4"><i class="bi bi-link-45deg"></i> Quick Links</h5>
                    <a href="#forms"><i class="bi bi-download"></i> Download Forms</a>
                    <a href="#calendar"><i class="bi bi-calendar3"></i> View Calendar</a>
                    <a href="#map"><i class="bi bi-pin-map-fill"></i> Find a School</a>
                    <a href="#memoranda"><i class="bi bi-file-text-fill"></i> Division Memoranda</a>
                    <a href="#helpdesk"><i class="bi bi-headset"></i> Contact Support</a>
                </div>

                <div class="card mt-4 reveal">
                    <div class="card-header">
                        <i class="bi bi-telephone-fill"></i> Contact Information
                    </div>
                    <div class="card-body">
                        <p><i class="bi bi-geo-alt-fill text-danger"></i> <strong>Address:</strong><br>
                        Division Office Building, Education Ave.<br>
                        City, Province 1234</p>
                        <p><i class="bi bi-phone-fill text-primary"></i> <strong>Phone:</strong><br>
                        (02) 1234-5678</p>
                        <p><i class="bi bi-envelope-fill text-success"></i> <strong>Email:</strong><br>
                        division@deped.gov.ph</p>
                    </div>
                </div>

                <div class="card mt-4 reveal">
                    <div class="card-header">
                        <i class="bi bi-clock-fill"></i> Office Hours
                    </div>
                    <div class="card-body">
                        <p><strong>Monday - Friday</strong><br>
                        8:00 AM - 12:00 NN<br>
                        1:00 PM - 5:00 PM</p>
                        <p class="text-muted mb-0"><small>Closed on weekends and holidays</small></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
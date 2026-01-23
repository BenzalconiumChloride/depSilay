<link rel="stylesheet" href="<?php echo WEB_ROOT;?>news/css/news.css">

<section class="content-section" id="content">
    <div class="header-banner">
        <div class="container">
            <h1><i class="fas fa-newspaper"></i> News & Updates</h1>
            <p>Stay informed with the latest announcements and events from DepEd Division</p>
        </div>
    </div>

    <div class="container mt-4">
        <div class="search-box">
            <input type="text" class="form-control" id="searchInput" placeholder="Search news and updates...">
            <button type="button" onclick="searchNews()">
                <i class="fas fa-search"></i>
            </button>
        </div>

        <ul class="nav nav-tabs" id="newsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                    <i class="fas fa-list"></i> All News
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="announcements-tab" data-bs-toggle="tab" data-bs-target="#announcements" type="button" role="tab">
                    <i class="fas fa-bullhorn"></i> Announcements
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#events" type="button" role="tab">
                    <i class="fas fa-calendar-alt"></i> Events
                </button>
            </li>
        </ul>

        <div class="row">
            <div class="col-lg-8">
                <div class="tab-content" id="newsTabContent">
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        <!-- Latest News 1 -->
                        <div class="news-card" data-title="division memorandum on academic calendar adjustments" data-excerpt="the division office announces important adjustments to the academic calendar for the current school year">
                            <div style="position: relative;">
                                <img src="<?php echo WEB_ROOT;?>administrator-page/news-and-updates/images/depedSilay.png" alt="Division Memorandum" style="object-fit:contain;">
                                <span class="news-badge badge-latest">LATEST</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 10, 2026</span>
                                </div>
                                <h3 class="news-title">Division Memorandum on Academic Calendar Adjustments</h3>
                                <p class="news-excerpt">The Division Office announces important adjustments to the academic calendar for the current school year. All school heads are advised to review the updated schedule.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Announcement 1 -->
                        <div class="news-card" data-title="enrollment guidelines for sy 2026-2027" data-excerpt="new enrollment guidelines have been released for the upcoming school year">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/f4b942/003f7f?text=Enrollment+Guidelines" alt="Enrollment Guidelines">
                                <span class="news-badge badge-announcement">ANNOUNCEMENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 8, 2026</span>
                                </div>
                                <h3 class="news-title">Enrollment Guidelines for SY 2026-2027</h3>
                                <p class="news-excerpt">New enrollment guidelines have been released for the upcoming school year. Parents and guardians are encouraged to prepare necessary documents early.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Event 1 -->
                        <div class="news-card" data-title="division schools press conference 2026" data-excerpt="the annual schools press conference will be held on january 25-27">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/28a745/ffffff?text=Press+Conference" alt="Press Conference">
                                <span class="news-badge badge-event">EVENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 5, 2026</span>
                                </div>
                                <h3 class="news-title">Division Schools Press Conference 2026</h3>
                                <p class="news-excerpt">The annual Schools Press Conference will be held on January 25-27, 2026. Student journalists from across the division will compete in various categories.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Latest News 2 -->
                        <div class="news-card" data-title="teacher training on digital learning platforms" data-excerpt="a comprehensive training program on utilizing digital learning platforms">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/003f7f/ffffff?text=Teacher+Training" alt="Teacher Training">
                                <span class="news-badge badge-latest">LATEST</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 12, 2026</span>
                                </div>
                                <h3 class="news-title">Teacher Training on Digital Learning Platforms</h3>
                                <p class="news-excerpt">A comprehensive training program on utilizing digital learning platforms will be conducted for all public school teachers in the division.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Event 2 -->
                        <div class="news-card" data-title="division science fair registration open" data-excerpt="registration for the division science fair 2026 is now open">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/28a745/ffffff?text=Science+Fair" alt="Science Fair">
                                <span class="news-badge badge-event">EVENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 7, 2026</span>
                                </div>
                                <h3 class="news-title">Division Science Fair Registration Open</h3>
                                <p class="news-excerpt">Registration for the Division Science Fair 2026 is now open. Schools are encouraged to submit their entries before the deadline.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Announcement 2 -->
                        <div class="news-card" data-title="updated health and safety protocols" data-excerpt="the division office has released updated health and safety protocols">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/c8102e/ffffff?text=Health+Protocols" alt="Health Protocols">
                                <span class="news-badge badge-announcement">ANNOUNCEMENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 6, 2026</span>
                                </div>
                                <h3 class="news-title">Updated Health and Safety Protocols</h3>
                                <p class="news-excerpt">The Division Office has released updated health and safety protocols for all schools. Strict implementation is required to ensure the safety of learners and personnel.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="announcements" role="tabpanel">
                        <!-- Announcement 1 -->
                        <div class="news-card" data-title="enrollment guidelines for sy 2026-2027" data-excerpt="new enrollment guidelines have been released for the upcoming school year">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/f4b942/003f7f?text=Enrollment+Guidelines" alt="Enrollment Guidelines">
                                <span class="news-badge badge-announcement">ANNOUNCEMENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 8, 2026</span>
                                </div>
                                <h3 class="news-title">Enrollment Guidelines for SY 2026-2027</h3>
                                <p class="news-excerpt">New enrollment guidelines have been released for the upcoming school year. Parents and guardians are encouraged to prepare necessary documents early.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Announcement 2 -->
                        <div class="news-card" data-title="updated health and safety protocols" data-excerpt="the division office has released updated health and safety protocols">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/c8102e/ffffff?text=Health+Protocols" alt="Health Protocols">
                                <span class="news-badge badge-announcement">ANNOUNCEMENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 6, 2026</span>
                                </div>
                                <h3 class="news-title">Updated Health and Safety Protocols</h3>
                                <p class="news-excerpt">The Division Office has released updated health and safety protocols for all schools. Strict implementation is required to ensure the safety of learners and personnel.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Announcement 3 -->
                        <div class="news-card" data-title="division memorandum on academic calendar adjustments" data-excerpt="the division office announces important adjustments to the academic calendar for the current school year">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/003f7f/ffffff?text=Division+Memorandum" alt="Division Memorandum">
                                <span class="news-badge badge-announcement">ANNOUNCEMENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 10, 2026</span>
                                </div>
                                <h3 class="news-title">Division Memorandum on Academic Calendar Adjustments</h3>
                                <p class="news-excerpt">The Division Office announces important adjustments to the academic calendar for the current school year. All school heads are advised to review the updated schedule.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="events" role="tabpanel">
                        <!-- Event 1 -->
                        <div class="news-card" data-title="division schools press conference 2026" data-excerpt="the annual schools press conference will be held on january 25-27">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/28a745/ffffff?text=Press+Conference" alt="Press Conference">
                                <span class="news-badge badge-event">EVENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 5, 2026</span>
                                </div>
                                <h3 class="news-title">Division Schools Press Conference 2026</h3>
                                <p class="news-excerpt">The annual Schools Press Conference will be held on January 25-27, 2026. Student journalists from across the division will compete in various categories.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Event 2 -->
                        <div class="news-card" data-title="division science fair registration open" data-excerpt="registration for the division science fair 2026 is now open">
                            <div style="position: relative;">
                                <img src="https://via.placeholder.com/400x200/28a745/ffffff?text=Science+Fair" alt="Science Fair">
                                <span class="news-badge badge-event">EVENT</span>
                            </div>
                            <div class="p-4">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <span>January 7, 2026</span>
                                </div>
                                <h3 class="news-title">Division Science Fair Registration Open</h3>
                                <p class="news-excerpt">Registration for the Division Science Fair 2026 is now open. Schools are encouraged to submit their entries before the deadline.</p>
                                <a href="#" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-widget">
                    <h5><i class="fas fa-calendar-check"></i> Upcoming Events</h5>
                    <div class="upcoming-event">
                        <div class="event-date">Jan 15, 2026</div>
                        <div class="event-title">Division Planning Session</div>
                    </div>
                    <div class="upcoming-event">
                        <div class="event-date">Jan 20, 2026</div>
                        <div class="event-title">Monthly Learning Action Cell</div>
                    </div>
                    <div class="upcoming-event">
                        <div class="event-date">Jan 25-27, 2026</div>
                        <div class="event-title">Schools Press Conference</div>
                    </div>
                    <div class="upcoming-event">
                        <div class="event-date">Feb 05, 2026</div>
                        <div class="event-title">Division Science Fair</div>
                    </div>
                </div>

                <div class="sidebar-widget">
                    <h5><i class="fas fa-link"></i> Quick Links</h5>
                    <a href="#" class="quick-link">
                        <i class="fas fa-home"></i>
                        <span>Division Home</span>
                    </a>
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

    <footer>
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 Department of Education - Division Office. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
    </script>
</section>
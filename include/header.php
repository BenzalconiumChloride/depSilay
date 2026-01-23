<nav class="navbar navbar-expand-xl">
    <div class="container">

        <a class="navbar-brand" href="https://www.gov.ph/">
            <span class="brand-text">GOVPH</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo WEB_ROOT; ?>">Home</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        About Us
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#structure">Organizational Structure</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>citizen-charter/">Citizen's Charter</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>mission-vision/">Vision & Mission</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>history/">History</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>school-locator-map/">School Locator</a></li>
                    </ul>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Issuances
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>announcement/">Announcements</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>calendar-of-activities/">Calendar Of Activities</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>rqa/">RQA</a></li>
                        <li><a class="dropdown-item" href="<?php echo WEB_ROOT; ?>memoranda/">Division Memoranda</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        SGOD
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Human Resource Training and Development(HRTD)</a></li>
                        <li><a class="dropdown-item" href="#">Planning and Research</a></li>
                        <li><a class="dropdown-item" href="#">DRRM</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#procurement">Procurement</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Prime HRM
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#hr-services">HR Services</a></li>
                        <li><a class="dropdown-item" href="#employee">Employee Records</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo WEB_ROOT; ?>contactus/">Contact Us</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2"
                    href="https://lrmds.deped.gov.ph/create/" title="LRMDS">
                        
                        <img src="<?php echo WEB_ROOT; ?>assets/images/lrmdsLogo.png"
                            alt="LRMDS Logo"
                            width="30"
                            height="auto">

                        <span class="d-inline d-xl-none fw-semibold">
                            LRMDS
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay"></div>
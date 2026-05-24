<!-- Announcement Bar at the Top -->
<div class="top-bar" id="announcement-bar">
    ⚡ SAME DAY DELIVERY • Free shipping on orders above ₹999 across popular cities!
</div>

<!-- Main Header Area -->
<header class="main-header" id="main-site-header">
    <div class="floriwish-container">
        <div class="header-row">
            
            <!-- Logo with Flower SVG and Serif Font -->
            <a href="/" class="logo-container" id="brand-logo-link">
                <svg class="logo-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                    <path d="M32 4C35 16 20 22 20 28C20 34 26 38 32 38C38 38 44 34 44 28C44 22 29 16 32 4Z" fill="var(--color-primary-accent)"/>
                    <path d="M32 4C29 16 44 22 44 28C44 34 38 38 32 38C26 38 20 34 20 28C20 22 35 16 32 4Z" fill="var(--color-primary)" opacity="0.85"/>
                    <circle cx="32" cy="28" r="4" fill="#ffffff"/>
                </svg>
                <span>floriwish</span>
            </a>

            <!-- Deliver To Location Picker (Triggers Modal) -->
            <div class="location-picker" id="city-selector-trigger">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                <div>
                    <span>Deliver To</span>
                    <strong id="current-city">Mumbai</strong>
                </div>
            </div>

            <!-- Search Bar Container -->
            <div class="search-wrapper" id="header-search-container">
                <div class="search-input-container">
                    <input type="text" class="search-input" id="search-query" placeholder="Search for cakes, flowers, gifts...">
                    <div class="search-actions">
                        <!-- Voice/Scan placeholder icon button -->
                        <button class="search-icon-btn" title="Voice Search" id="btn-voice-search">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3zm5.3-3c0 3-2.54 5.1-5.3 5.1S6.7 14 6.7 11H5c0 3.41 2.72 6.23 6 6.72V21h2v-3.28c3.28-.48 6-3.3 6-6.72h-1.7z"/>
                            </svg>
                        </button>
                        <!-- Search magnifier button -->
                        <button class="search-icon-btn" title="Submit Search" id="btn-submit-search">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Utilities Badge Bar -->
            <div class="header-utilities" id="header-utilities-bar">
                <!-- Sell With Us badge link -->
                <a href="#" class="sell-with-us" id="sell-badge-link">
                    Sell with Us
                    <span class="sell-badge">Register</span>
                </a>

                <!-- User Profile Badge -->
                <div class="profile-widget" id="user-profile-widget">
                    <div class="avatar-circle">N</div>
                    <span>Neon</span>
                </div>

                <!-- Cart Bag with Badge -->
                <a href="#" class="cart-widget" id="cart-basket-widget">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="cart-badge">2</span>
                </a>

                <!-- More Options -->
                <button class="more-widget" title="More Options" id="btn-more-options">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 12a2 2 0 11-4 0 2 2 0 014 0zm8 0a2 2 0 11-4 0 2 2 0 014 0zm8 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>
</header>

<!-- Sub-navigation category links -->
<nav class="nav-menu-bar" id="navigation-sub-menu">
    <div class="floriwish-container">
        <ul class="nav-links">
            <li class="nav-item">
                <a href="#" class="nav-link">Flowers 
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 9l-7 7-7-7"/></svg>
                </a>
            </li>
            <li class="nav-item"><a href="#" class="nav-link">Cakes</a></li>
            <li class="nav-item"><a href="#" class="nav-link">Balloon Decor</a></li>
            <li class="nav-item">
                <a href="#" class="nav-link">Wedding
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 9l-7 7-7-7"/></svg>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">Personalized
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 9l-7 7-7-7"/></svg>
                </a>
            </li>
            <li class="nav-item"><a href="#" class="nav-link">Premium</a></li>
        </ul>
    </div>
</nav>

<!-- City Selection Dropdown/Modal -->
<div class="city-modal-overlay" id="city-selector-modal">
    <div class="city-modal">
        <div class="city-modal-header">
            <h3 class="city-modal-title">Select Delivery City</h3>
            <button class="city-modal-close" title="Close modal" id="btn-close-city-modal">✕</button>
        </div>
        <div class="city-grid">
            <button class="city-btn active" data-city="Mumbai" id="city-mumbai">Mumbai</button>
            <button class="city-btn" data-city="Delhi" id="city-delhi">Delhi</button>
            <button class="city-btn" data-city="Bangalore" id="city-bangalore">Bangalore</button>
            <button class="city-btn" data-city="Pune" id="city-pune">Pune</button>
            <button class="city-btn" data-city="Kolkata" id="city-kolkata">Kolkata</button>
            <button class="city-btn" data-city="Hyderabad" id="city-hyderabad">Hyderabad</button>
            <button class="city-btn" data-city="Chennai" id="city-chennai">Chennai</button>
            <button class="city-btn" data-city="Gurgaon" id="city-gurgaon">Gurgaon</button>
            <button class="city-btn" data-city="Noida" id="city-noida">Noida</button>
        </div>
    </div>
</div>

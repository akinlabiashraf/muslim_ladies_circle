<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_titles = [
    'index.php' => 'Home - Muslim Ladies Circle & Crescent Schools',
    'about.php' => 'About Us - Muslim Ladies Circle',
    'crescent-schools.php' => 'Crescent Schools - Academic & Islamic Excellence',
    'programs.php' => 'Our Programs & Impact - Muslim Ladies Circle',
    'usrah.php' => 'Weekly Usrah & Spiritual Halaqah - Muslim Ladies Circle',
    'gallery.php' => 'Media & Gallery - Muslim Ladies Circle',
    'blog.php' => 'Blogs & News - Muslim Ladies Circle',
    'blog-details.php' => 'Muslimah Fair 2026 - Muslim Ladies Circle',
    'vendors.php' => 'Muslimah Fair 2026 Vendors Directory - Muslim Ladies Circle',
    'donate.php' => 'Support Our Cause - Donate Now',
    'contact.php' => 'Contact Us - Muslim Ladies Circle'
];
$page_title = isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'Muslim Ladies Circle';
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Muslim Ladies Circle (MLC) - A registered NGO in Lagos, Nigeria founded in 1978. Dedicated to weekly Usrah, Ramadan feed support, orphanage outreaches, and the management of Crescent Schools.">

    <!-- Site Title -->
    <title><?php echo $page_title; ?></title>

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/mlc/logo mlc.png">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/venobox.min.css">
    <link rel="stylesheet" href="assets/css/odometer.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/carouselTicker.css">
    <link rel="stylesheet" href="assets/css/animation.css">
    <link rel="stylesheet" href="assets/css/twentytwenty.min.css">
    <link rel="stylesheet" href="assets/css/swiper.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/custom.css?v=2.8">
    <link rel="stylesheet" href="assets/css/muslimah-fair.css?v=1.0">
</head>

<body>

    <!-- preloader -->
    <div class="preloader overflow-hidden">
        <div class="site-name"><span>MLC</span></div>
        <div class="preloader-gutters">
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
            <div class="bar"><div class="inner-bar"></div></div>
        </div>
    </div>
    <script>
        // Bulletproof Preloader Failsafe:
        // Automatically dismisses preloader after max 2 seconds even if GSAP, jQuery, or images hang/fail.
        (function() {
            function removePreloader() {
                var p = document.querySelector('.preloader');
                if (p && p.style.display !== 'none') {
                    p.style.transition = 'opacity 0.5s ease';
                    p.style.opacity = '0';
                    setTimeout(function() {
                        if (p) p.style.display = 'none';
                    }, 500);
                }
            }
            window.addEventListener('load', function() {
                setTimeout(removePreloader, 600);
            });
            setTimeout(removePreloader, 2000);
        })();
    </script>
    <!-- /.preloader -->

    <!-- header-area-start -->
    <header class="header sticky-active">
        <div class="primary-header">
            <div class="container">
                <div class="primary-header-inner">
                    <div class="header-left-wrap">
                        <div class="header-logo d-lg-block">
                            <a href="index.php">
                                <img src="assets/img/mlc/logo mlc.png" alt="MLC Logo" style="max-height: 70px; width: auto; object-fit: contain;">
                            </a>
                        </div>
                        <div class="header-menu-wrap">
                            <div class="mobile-menu-items">
                                <ul>
                                    <li class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                                        <a href="index.php">Home</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">
                                        <a href="about.php">About MLC</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'crescent-schools.php') ? 'active' : ''; ?>">
                                        <a href="crescent-schools.php">Crescent Schools</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'programs.php') ? 'active' : ''; ?>">
                                        <a href="programs.php">Programs & Impact</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'usrah.php') ? 'active' : ''; ?>">
                                        <a href="usrah.php">Weekly Usrah</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">
                                        <a href="gallery.php">Gallery</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>">
                                        <a href="blog.php">Blogs</a>
                                    </li>
                                    <li class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">
                                        <a href="contact.php">Contact</a>
                                    </li>
                                    <li>
                                        <a href="https://docs.google.com/forms/d/e/1FAIpQLScCmQzVoZdFDGAsdjJmrf6ZuURkYnDmz4nH5982ti9iBzdegg/viewform" target="_blank" rel="noopener noreferrer" style="color: var(--mlc-lime-green); font-weight: 600;"><i class="fa-solid fa-user-plus" style="font-size: 13px; margin-right: 4px;"></i> Join Us</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- /.header-menu-wrap -->
                    </div>
                    <div class="header-right-wrap">
                        <a href="tel:+2348100486627" class="header-contact">
                            <span class="icon"><i class="fa-regular fa-phone"></i></span>
                            <span class="content">
                                <span class="call-text" style="color: #fff;">Call/WhatsApp</span>
                                <span class="call-number" style="color: #fff; font-size: 16px;">+234 810 048 6627</span>
                            </span>
                        </a>
                        <div class="header-btn-wrap">
                            <a href="donate.php" class="btn-cta-crimson header-btn">Donate Now <span class="icon"><i class="fa-regular fa-heart"></i></span></a>
                        </div>
                        <div class="sidebar-icon">
                            <button class="sidebar-trigger open">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 2C11 0.89543 11.8954 0 13 0H14C15.1046 0 16 0.895431 16 2V3C16 4.10457 15.1046 5 14 5H13C11.8954 5 11 4.10457 11 3V2Z" fill="white"/>
                                    <path d="M0 2C0 0.89543 0.895431 0 2 0H3C4.10457 0 5 0.895431 5 2V3C5 4.10457 4.10457 5 3 5H2C0.89543 5 0 4.10457 0 3V2Z" fill="white"/>
                                    <path d="M0 13C0 11.8954 0.895431 11 2 11H3C4.10457 11 5 11.8954 5 13V14C5 15.1046 4.10457 16 3 16H2C0.89543 16 0 15.1046 0 14V13Z" fill="white"/>
                                    <path d="M11 13C11 11.8954 11.8954 11 13 11H14C15.1046 11 16 11.8954 16 13V14C16 15.1046 15.1046 16 14 16H13C11.8954 16 11 15.1046 11 14V13Z" fill="white"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.primary-header-inner -->
            </div>
        </div>
    </header>
    <!-- /.Main Header -->

    <!-- Sidebar Area -->
    <div id="sidebar-area" class="sidebar-area">
        <button class="sidebar-trigger close">
            <svg class="sidebar-close" xmlns="http://www.w3.org/2000/svg" width="16px" height="12.7px" viewBox="0 0 16 12.7">
                <g>
                    <rect x="0" y="5.4" transform="matrix(0.7071 -0.7071 0.7071 0.7071 -2.1569 7.5208)" width="16" height="2" fill="white"></rect>
                    <rect x="0" y="5.4" transform="matrix(0.7071 0.7071 -0.7071 0.7071 6.8431 -3.7929)" width="16" height="2" fill="white"></rect>
                </g>
            </svg>
        </button>
        <div class="side-menu-content">
            <div class="side-menu-logo">
                <a class="dark-img" href="index.php"><img src="assets/img/mlc/logo mlc.png" alt="MLC Logo" style="max-height: 80px;"></a>
            </div>
            <div class="side-menu-wrap"></div>
            <div class="side-menu-about">
                <h4 class="title">Muslim Ladies Circle (MLC)</h4>
                <p>An NGO established in 1978 in Lagos, Nigeria. Founded with the mission to promote Islamic learning (Usrah), education, quality healthcare, and socio-economic progress.</p>
                <div class="mt-20 mb-25">
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLScCmQzVoZdFDGAsdjJmrf6ZuURkYnDmz4nH5982ti9iBzdegg/viewform" target="_blank" rel="noopener noreferrer" class="btn-cta-crimson w-100 text-center" style="font-size: 14px; padding: 10px 18px; display: inline-flex; justify-content: center;">
                        Join Muslim Ladies Circle <span class="icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                </div>
            </div>
            <div class="side-menu-contact">
                <ul class="side-menu-list">
                    <li>
                        <i class="fa-regular fa-location-dot" style="margin-right: 10px; color: var(--mlc-lime-green);"></i>
                        Crescent Schools, 1004 Estate, Victoria Island, Lagos, Nigeria
                    </li>
                    <li>
                        <i class="fa-regular fa-phone" style="margin-right: 10px; color: var(--mlc-lime-green);"></i>
                        <a href="tel:+2348100486627">+234 810 048 6627</a>
                    </li>
                    <li>
                        <i class="fa-regular fa-envelope" style="margin-right: 10px; color: var(--mlc-lime-green);"></i>
                        <a href="mailto:muslimladiescircle@gmail.com">muslimladiescircle@gmail.com</a>
                    </li>
                </ul>
            </div>
            <ul class="side-menu-social" style="margin-top: 30px;">
                <li class="facebook"><a href="https://facebook.com" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                <li class="instagram"><a href="https://www.instagram.com/p/DfjeWWLqZSS/?exln=Zno5MmY4bmkybW40" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a></li>
                <li class="whatsapp"><a href="https://wa.me/2348100486627" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a></li>
            </ul>
        </div>
    </div>
    <!--/.sidebar-area-->
    <div id="sidebar-overlay"></div>

    <div class="mobile-side-menu">
        <div class="side-menu-content">
            <div class="side-menu-head">
                <a href="index.php"><img src="assets/img/mlc/logo mlc.png" alt="MLC Logo" style="max-height: 50px;"></a>
                <button class="mobile-side-menu-close"><i class="fa-regular fa-xmark"></i></button>
            </div>
            <div class="side-menu-wrap"></div>
            <div class="mt-20 mb-20">
                <a href="https://docs.google.com/forms/d/e/1FAIpQLScCmQzVoZdFDGAsdjJmrf6ZuURkYnDmz4nH5982ti9iBzdegg/viewform" target="_blank" rel="noopener noreferrer" class="btn-cta-crimson w-100 text-center" style="font-size: 14px; padding: 10px 18px; display: inline-flex; justify-content: center;">
                    Join Muslim Ladies Circle <span class="icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                </a>
            </div>
            <div class="side-menu-contact">
                <div class="side-menu-header">
                    <h3>Contact Us</h3>
                </div>
                <ul class="side-menu-list">
                    <li>
                        <i class="fas fa-map-marker-alt" style="color: var(--mlc-lime-green);"></i>
                        <p>1004 Estate, Victoria Island, Lagos</p>
                    </li>
                    <li>
                        <i class="fas fa-phone" style="color: var(--mlc-lime-green);"></i>
                        <a href="tel:+2348100486627">+234 810 048 6627</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope-open-text" style="color: var(--mlc-lime-green);"></i>
                        <a href="mailto:muslimladiescircle@gmail.com">muslimladiescircle@gmail.com</a>
                    </li>
                </ul>
            </div>
            <ul class="side-menu-social">
                <li class="facebook"><a href="https://facebook.com" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                <li class="instagram"><a href="https://www.instagram.com/p/DfjeWWLqZSS/?exln=Zno5MmY4bmkybW40" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a></li>
                <li class="whatsapp"><a href="https://wa.me/2348100486627" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a></li>
            </ul>
        </div>
    </div>
    <!-- /.mobile-side-menu -->
    <div class="mobile-side-menu-overlay"></div>

    <div id="antra-smooth-wrapper">
        <div id="antra-smooth-content">

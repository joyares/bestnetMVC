<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?php echo isset($metaDescription) ? htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') : 'Default description if variable is empty'; ?>">
        <meta name="keywords" content="best internet provider in Bangladesh, fastest broadband Dhaka, unlimited WiFi Bangladesh, BestNet packages, cheap internet Chittagong, best internet bogura, best internet Shibganj, wifi Shibganj">
        <meta name="author" content="Oareasa Mostafa Joy">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta property="og:title" content="BestNet – Fastest Internet in Shibganj, Bogura | ISP Bangladesh">
        <meta property="og:type" content="business.business">
        <meta property="og:site_name" content="BestNet">
        <meta property="og:url" content="https://bestnet.com.bd">
        <meta property="og:image" content="https://bestnet.com.bd/assets/images/social_preview.png">
        <meta property="og:description" content="BestNet offers the fastest & most reliable broadband in Shibganj, Bogura. Enjoy unlimited high-speed internet for home, business, and gaming. 24/7 support. Check packages now!">

        <title><?php echo htmlspecialchars($pageTitle); ?></title>
        <?php $route = trim($_GET['url'] ?? '', '/'); ?>
        <link rel="canonical" href="https://bestnet.com.bd/<?php echo in_array($route, ['packages', 'ftp', 'about', 'contact'], true) ? $route : ''; ?>">
        <link rel="shortcut icon" type="image/x-icon" href="assets/images/fab/favicon.ico">

		<!-- packages -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="assets/css/icofont.min.css">
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <link rel="stylesheet" href="assets/css/odometer.min.css">
        <link rel="stylesheet" href="assets/css/flaticon.css">
        <link rel="stylesheet" href="assets/css/nice-select.css">
        <link rel="stylesheet" href="assets/css/cross2.min.css">
        <link rel="stylesheet" href="assets/css/meanmenu.css">
        <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
        <link rel="stylesheet" href="assets/css/star-rating.css">
        <link rel="stylesheet" href="assets/css/select2.min.css">
        <link rel="stylesheet" href="assets/css/ui-range-slider.css">
        <link rel="stylesheet" href="assets/css/datepicker.css">
        <link rel="stylesheet" href="assets/css/admin.css">
        <!-- <link rel="stylesheet" h/css/style.css"> -->
        <link rel="stylesheet" href="assets/scss/main.css">

        <!-- Favicons -->
        <link rel="apple-touch-icon" sizes="180x180" href="https://bestnet.com.bd/assets/images/fab/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="https://bestnet.com.bd/assets/images/fab/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="https://bestnet.com.bd/assets/images/fab/favicon-16x16.png">
        <!-- <link rel="manifest" href="https://bestnet.com.bd/assets/images/fab/site.webmanifest"> -->
        <link rel="mask-icon" href="https://bestnet.com.bd/assets/images/fab/safari-pinned-tab.svg" color="#5bbad5">
        <link rel="shortcut icon" href="https://bestnet.com.bd/assets/images/fab/favicon.ico">
        <link rel="icon" href="https://bestnet.com.bd/assets/images/fab/favicon.ico" sizes="any">

        <!-- Meta -->
        <meta name="msapplication-TileColor" content="#f85b5b">
        <meta name="msapplication-config" content="https://bestnet.com.bd/browserconfig.xml">
        <meta name="theme-color" content="#ffffff">

        <?php
            $is_homepage = ($_SERVER['REQUEST_URI'] == '/' || basename($_SERVER['PHP_SELF']) == 'index.php');
            if ($is_homepage):
        ?>

        <link rel="preload" as="image" 
      href="<?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-1-1600.webp" 
      imagesrcset="
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-1-400.webp 400w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-1-800.webp 800w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-1-1200.webp 1200w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-1-1600.webp 1600w" 
      imagesizes="100vw">
        <link rel="preload" as="image" 
      href="<?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-2-1600.webp" 
      imagesrcset="
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-2-400.webp 400w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-2-800.webp 800w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-2-1200.webp 1200w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-2-1600.webp 1600w" 
      imagesizes="100vw">
        <link rel="preload" as="image" 
      href="<?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-3-1600.webp" 
      imagesrcset="
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-3-400.webp 400w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-3-800.webp 800w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-3-1200.webp 1200w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-3-1600.webp 1600w" 
      imagesizes="100vw">
      <link rel="preload" as="image" 
      href="<?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-4-1600.webp" 
      imagesrcset="
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-4-400.webp 400w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-4-800.webp 800w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-4-1200.webp 1200w,
          <?php echo URLROOT; ?>/assets/images/hero/bestnet-slider-4-1600.webp 1600w" 
      imagesizes="100vw">
        <?php
            endif;
        ?>
    </head>
    
    <body>

        <!-- preloader -->
            <div class="preloader">
                    <span class="loader"></span>
            </div>
        <!-- preloader-end -->

        <!-- mobile-menu-start -->
            <div class="bestnet-sidebar-1-area sidebar_1_active blue-bg">

                <div class="bestnet-sidebar-1-logo-wrap mb-50">
                    <div class="row">
                        <div class="col-xl-6 col-8">
                            <div class="bestnet-sidebar-1-logo">
                                <a href="index.php">                                    <picture>
                                            <!-- SVG (Best for quality & performance) -->
                                            <source srcset="assets/images/logo/bestnet_logo_light.svg" type="image/svg+xml">

                                            <!-- Fallback PNG (For older browsers) -->
                                            <source
                                                srcset="assets/images/logo/bestnet_logo_light-1x.png 1x,
                                                        assets/images/logo/bestnet_logo_light-2x.png 2x"
                                                type="image/png">

                                            <!-- Final fallback -->
                                            <img src="assets/images/logo/bestnet_logo_light-1x.png"
                                                alt="BestNet - Fastest Internet in Bangladesh"
                                                width="125"
                                                height="46"
                                                loading="eager">
                                            </picture></a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-4">
                            <div class="bestnet-sidebar-1-close-btn text-end">
                                <button class="sidebar_1_close"><i class="fal fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- check It -->
                <div class="bestnet-sidebar-1-mobile-menu-wrap mb-50">
                    <div class="mobile_menu fix">
                    </div>
                </div>
               
                <div class="bestnet-header-2-top-lefts mt-50 d-md-none">
                    <div class="bestnet-header-2-top-item">
                        <div class="icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <p>(+88) 01619 888 111</p>
                    </div>
                    <div class="bestnet-header-2-top-item">
                        <div class="icon" data-wow-delay=".2s">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <p>info@bestnet.com.bd</p>
                    </div>
                    <div class="bestnet-header-2-top-item">
                        <div class="icon" data-wow-delay=".3s">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <p>Muktijoddha Complex, Shibganj, Bogura</p>
                    </div>
                </div>
            </div>
        <!-- mobile-menu-end -->

        <!-- header-area-start -->
            <!-- include 'includes/menu.php';  --> 
            <header class="bestnet-header-area bestnet-header-2" >
                <!-- header-top -->
                    <div class="has-border-top d-none d-lg-block"></div>
                    <div class="bestnet-header-2-top blue-bg d-none d-lg-block">
                        <div class="container container-2">
                            <div class="row align-items-center">
                                <div class="col-xxl-7 col-xl-8 col-lg-10">
                                    <div class="bestnet-header-2-top-left">
                                        <div class="bestnet-header-2-top-item">
                                            <div class="icon wow fadeIn">
                                                <i class="fas fa-phone-alt"></i>
                                            </div>
                                            <p>01619 888 111</p>
                                        </div>
                                        <div class="bestnet-header-2-top-item">
                                            <div class="icon wow fadeIn" data-wow-delay=".2s">
                                                <i class="fas fa-envelope"></i>
                                            </div>
                                            <p>info@bestnet.com.bd</p>
                                        </div>
                                        <div class="bestnet-header-2-top-item">
                                            <div class="icon wow fadeIn" data-wow-delay=".3s">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <p>Muktijoddha Complex, Shibganj, Bogura</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-5 col-xl-4 col-lg-2">
                                    <div class="bestnet-header-2-top-right">
                                        <div class="bestnet-header-2-top-socail wow pulse">
                                            <!-- <a href="#"><i class="fab fa-twitter"></i></a> -->
                                            <!-- <a href="#"><i class="fab fa-whatsapp"></i></a> -->
                                            <a href="https://facebook.com/bestnet247" target="_blank" rel="noopener noreferrer" aria-label="Visit our Facebook page"><i class="fab fa-facebook-f" aria-hidden="true"></i><span class="visually-hidden">Facebook</span></a>
                                            <a href="https://maps.app.goo.gl/sfweHnzjAfC94jC38" target="_blank" rel="noopener noreferrer" aria-label="Our location on Google Maps"class="map-link"><i class="fab fa-periscope" aria-hidden="true"></i><span class="visually-hidden">Google Maps</span></a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- header-bottom -->
                    <div class="bestnet-header-2-bottom light-blue-bg header-sticky">
                        <div class="container container-2">
                            <div class="row align-items-center ">
                                <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6">
                                    <div class="bestnet-header-2-bottom-logo">
                                        <a href="index.php">
                                            <picture>
                                            <!-- SVG (Best for quality & performance) -->
                                            <source srcset="assets/images/logo/bestnet_logo_dark.svg" type="image/svg+xml">

                                            <!-- Fallback PNG (For older browsers) -->
                                            <source
                                                srcset="assets/images/logo/bestnet_logo_dark-1x.png 1x,
                                                        assets/images/logo/bestnet_logo_dark-2x.png 2x"
                                                type="image/png">

                                            <!-- Final fallback -->
                                            <img src="assets/images/logo/bestnet_logo_dark-1x.png"
                                                alt="BestNet - Fastest Internet in Bangladesh"
                                                width="125"
                                                height="46"
                                                loading="eager">
                                            </picture>
                                        </a>
                                    </div>
                                </div>

                                <!-- header navigation -->
                                <!-- <div class="col-xxl-7 col-xl-6 col-lg-7 d-none d-lg-block">
                                    <div class="bestnet-header-2-bottom-nav pl-235">
                                        <nav class="mobile_menu_1">
                                            <ul>
                                                <li class="has-dropdown-menu">
                                                    <a href="index.php">home</a>
                                                </li>
                                                <li>
                                                    <a href="packages.php">Packages</a>
                                                </li>
                                                <li>
                                                    <a href="ftp.php">FTP</a>
                                                </li>
                                                <li class="has-dropdown-menu">
                                                    <a href="about.php">About</a>
                                                    <ul class="sub-menu">
                                                        <li><a href="about.php">About Us</a></li>
                                                        <li><a href="contact.php">Contact Us</a></li>
                
                                                    </ul>
                                                </li>

                                                <li>
                                                    <a href="https://portal.bestnet.com.bd/login.php" target="_blank">Self Care</a>
                                                </li>
                                                <li>
                                                    <a href="https://portal.bestnet.com.bd/quickpay/index.php" target="_blank">Quick Pay</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div> -->


                                <!-- test -->

                                <div class="col-xxl-7 col-xl-6 col-lg-7 d-none d-lg-block">
                                    <div class="bestnet-header-2-bottom-nav pl-235">
                                        <?php include 'menu.php'; ?>
                                    </div>
                                </div>

                                <!-- test end -->

                                <div class="col-xxl-3 col-xl-4 col-lg-3 col-md-8 col-sm-6 col-6 ">
                                    <div class="bestnet-header-2-right-wrapper d-flex justify-content-end align-items-center">
                                        <div class="bestnet-header-2-action d-none d-sm-flex justify-content-end align-items-center">

                                            <div class="bestnet-header-2-bottom-btn">
                                                <a class="bestnet-btn-1 wow pulse" href="/contact">Contact Now <i class="fal fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="bestnet-header-1-bottom-mobile-menu-btn mobile_menu_1_toggle d-lg-none ml-15">
                                            <div class="icon">
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </header>
        <!-- header-area-end -->



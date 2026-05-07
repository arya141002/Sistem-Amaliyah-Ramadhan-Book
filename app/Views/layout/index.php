<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>Ramadhan Notes - Chalidana Islamic School</title>
    
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= BASEURLKU ?>CIS_Logo_no_shadow.png" type="image/png">
        
    <!--====== Magnific Popup CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/magnific-popup.css">
        
    <!--====== Slick CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/slick.css">

    <!--====== Font Awesome CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/font-awesome.min.css">

    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/LineIcons.css">

    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/animate.css">

    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/bootstrap.min.css">

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/default.css">

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/style.css">

</head>

<body>
    <!--[if IE]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->
   
   
    <!-- ====== PRELOADER PART START ======-->

    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== PRELOADER PART ENDS ======-->
    
    <!--====== HEADER PART START ====== -->
    
    <header class="header-area">
        <div class="navbar-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="index.html">
                                <img src="<?= BASEURLKU ?>CIS_Branding_Logo_white_text.png" alt="Logo" style="width: 150px; height: auto; stroke-width: 50px;">
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <?php
                                        $currentUrl = service('uri')->getPath();
                                    ?>
                                    <li class="nav-item <?= ($currentUrl == '' || $currentUrl == '/') ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>">Home</a>
                                    </li>
                                    <li class="nav-item <?= ($currentUrl == 'ramadhan-activity') ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>ramadhan-activity">Ramadhan Activity</a>
                                    </li>
                                    <li class="nav-item <?= (strpos($currentUrl, 'about') !== false) ? 'active' : '' ?>">
                                        <a class="page-scroll" href="#about">Daily Prayer</a>
                                    </li>
                                    <li class="nav-item <?= (strpos($currentUrl, 'portfolio') !== false) ? 'active' : '' ?>">
                                        <a class="page-scroll" href="#portfolio">Prayer Times & Imsakiyah</a>
                                    </li>
                                </ul>
                            </div> <!-- navbar collapse -->
                        </nav> <!-- navbar -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- navbar area -->
        <div id="home" class="header-hero bg_cover d-lg-flex align-items-center" style="background-image: url(bg01.png);">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="header-hero-content">
                            <h1 class="hero-title wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s" style="font-size: 3.5em; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); margin-top: -25px;">                                Ramadhan School
                            </h1>
                            <p class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s" style="font-size: 1.5em; margin-top: -5px; margin-bottom: 15px; font-weight: 300; letter-spacing: 1px; text-shadow: 1px 1px 2px rgba(0,0,0,0.3); color: #ffffff;">
                                A Journey of Spiritual and Moral Growth
                            </p>
                            <h1 class="hero-title wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                                <?= (service('request')->getLocale() == 'en') ? 'Hello Chalidanians' : 'Halo Chalidanians'; ?>
                            </h1>
                            <p class="text wow fadeInUp" style="margin-top: -30px;" data-wow-duration="1s" data-wow-delay="0.5s">
                                <?= (service('request')->getLocale() == 'en') 
                                ? 'May this blessed month bring peace, blessings, and joy to us all.' 
                                : 'Semoga bulan penuh berkah ini membawa kedamaian, keberkahan, dan kebahagiaan bagi kita semua.'; ?>
                            </p>
                            <div class="header-play wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.8s">
                                <a class="play-btn" href="<?= BASEURLKU;?>ramadhan-activity">
                                    <?= (service('request')->getLocale() == 'en') ? 'See Ramadan Activities' : 'Lihat Kegiatan Ramadhan'; ?>
                                </a>
                            </div>
                        </div> <!-- header hero content -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
            <div class="header-hero-image d-flex align-items-center wow fadeInRightBig" data-wow-duration="1s" data-wow-delay="1.1s" style="margin-top: -20px">
                <div class="image">
                    <img src="<?= BASEURLKU ?>rama.png" alt="Hero Image">
                </div>
            </div> <!-- header hero image -->

            <div class="header-shape">
                <img src="<?= BASEURLKU ?>assets/images/shape/header-shape.png" alt="shape">
            </div>
        </div> 
    </header>

    <?= view($view) ?>

    <footer id="footer" class="footer-area bg_cover" style="background-image: url(assets/images/footer-bg.jpg)">
        <div class="footer-shape">
            <img src="assets/images/shape/footer-shape.png" alt="footer shape">
        </div> <!-- footer shape -->
        <div class="container">
            <div class="footer-copyright text-center">
                <p class="text">© <?= date('Y') ?> <a href="https://chalidanaislamicschool.sch.id/" rel="nofollow">Chalidana Islamic School</a> All Rights Reserved.</p>
            </div>
        </div> <!-- container -->
    </footer>
    
    <!--====== FOOTER PART ENDS ======-->
    
    <!--====== BACK TOP TOP PART START ======-->

    <a href="#" class="back-to-top"><i class="lni-chevron-up"></i></a>

    <!--====== Jquery js ======-->
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    
    <!--====== Bootstrap js ======-->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    
    
    <!--====== Counter Up js ======-->
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    
    <!--====== WOW js ======-->
    <script src="assets/js/wow.min.js"></script>
    
    <!--====== Scrolling Nav js ======-->
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/scrolling-nav.js"></script>
    
    <!--====== Scroll It js ======-->
    <script src="assets/js/scrollIt.min.js"></script>
    
    
    <!--====== Main js ======-->
    <script src="assets/js/main.js"></script>
    
</body>

</html>
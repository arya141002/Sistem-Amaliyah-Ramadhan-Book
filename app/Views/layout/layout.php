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
    
    <!--====== Bootstrap Icons ======-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/default.css">

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASEURLKU ?>assets/css/custom.css">

</head>

<body>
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
    
    <header class="header-area" style="background-color: #1a237e;">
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
                                <ul id="nav" class="navbar-nav m-auto">
                                    <?php
                                        $currentUrl = service('uri')->getPath();
                                        // echo $currentUrl;
                                    ?>
                                    <li class="nav-item <?= ($currentUrl == '' || $currentUrl == '/') ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>">Home</a>
                                    </li>
                                    <li class="nav-item <?= ($currentUrl == '/ramadhan-activity') ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>ramadhan-activity">Ramadhan Activity</a>
                                    </li>
                                    <li class="nav-item <?= (strpos($currentUrl, 'about') !== false) ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>#about">Daily Prayer</a>
                                    </li>
                                    <li class="nav-item <?= (strpos($currentUrl, 'portfolio') !== false) ? 'active' : '' ?>">
                                        <a class="page-scroll" href="<?= BASEURLKU;?>#portfolio">Prayer Times & Imsakiyah</a>
                                    </li>
                                </ul>
                            </div> <!-- navbar collapse -->
                        </nav> <!-- navbar -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- navbar area -->
    </header>

    <?= view($view) ?>

     <a href="#" class="back-to-top"><i class="lni-chevron-up"></i></a>

    <!--====== Jquery js ======-->
    <script src="<?= BASEURLKU ?>assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?= BASEURLKU ?>assets/js/vendor/modernizr-3.7.1.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="<?= BASEURLKU ?>assets/js/popper.min.js"></script>
    <script src="<?= BASEURLKU ?>assets/js/bootstrap.min.js"></script>


    <!--====== Counter Up js ======-->
    <script src="<?= BASEURLKU ?>assets/js/waypoints.min.js"></script>
    <script src="<?= BASEURLKU ?>assets/js/jquery.counterup.min.js"></script>

    <!--====== WOW js ======-->
    <script src="<?= BASEURLKU ?>assets/js/wow.min.js"></script>

    <!--====== Scrolling Nav js ======-->
    <script src="<?= BASEURLKU ?>assets/js/jquery.easing.min.js"></script>
    <script src="<?= BASEURLKU ?>assets/js/scrolling-nav.js"></script>

    <!--====== Scroll It js ======-->
    <script src="<?= BASEURLKU ?>assets/js/scrollIt.min.js"></script>


    <!--====== Main js ======-->
    <script src="<?= BASEURLKU ?>assets/js/main.js"></script>

</body>

</html>
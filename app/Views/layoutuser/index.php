<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $this->renderSection('title') ?> | Amaliah Ramadhan Chalidana Islamic School</title>

    <!-- HTML5 Shim and Respond.js IE10 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 10]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta name="keywords" content="bootstrap, bootstrap admin template, admin theme, admin dashboard, dashboard template, admin template, responsive" />
    <meta name="author" content="Codedthemes" />
    <!-- Favicon icon -->
    <link rel="icon" href="<?= BASEURLKU ?>CIS_Logo_no_shadow.png" type="image/x-icon">
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
    <!-- waves.css -->
    <link rel="stylesheet" href="<?= BASEURLKU ?>material/pages/waves/css/waves.min.css" type="text/css" media="all">
    <!-- Required Fremwork -->
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/css/bootstrap/css/bootstrap.min.css">
    <!-- waves.css -->
    <link rel="stylesheet" href="<?= BASEURLKU ?>material/pages/waves/css/waves.min.css" type="text/css" media="all">
    <!-- themify icon -->
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/icon/themify-icons/themify-icons.css">
    <!-- font-awesome-n -->
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/css/font-awesome-n.min.css">
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/css/font-awesome.min.css">
    <!-- scrollbar.css -->
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/css/jquery.mCustomScrollbar.css">
    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="<?= BASEURLKU ?>material/css/style.css">
    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/jquery/jquery.min.js "></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/bootstrap/js/bootstrap.min.js "></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
    <!-- Pre-loader start -->
    <div class="theme-loader">
        <div class="loader-track">
            <div class="preloader-wrapper">
                <div class="spinner-layer spinner-blue">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>

                <div class="spinner-layer spinner-yellow">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>

                <div class="spinner-layer spinner-green">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            <nav class="navbar header-navbar pcoded-header">
                <div class="navbar-wrapper">
                    <div class="navbar-logo">
                        <a class="mobile-menu waves-effect waves-light" id="mobile-collapse" href="#!">
                            <i class="ti-menu"></i>
                        </a>
                        <div class="mobile-search waves-effect waves-light">
                            <div class="header-search">
                                <div class="main-search morphsearch-search">
                                    <div class="input-group">
                                        <span class="input-group-prepend search-close"><i class="ti-close input-group-text"></i></span>
                                        <input type="text" class="form-control" placeholder="Enter Keyword">
                                        <span class="input-group-append search-btn"><i class="ti-search input-group-text"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="index.html">
                            <img class="img-fluid" src="<?= BASEURLKU ?>CIS_Branding_Logo_white_text.png" alt="Theme-Logo" style="width: 150px"/>
                        </a>
                        <a class="mobile-options waves-effect waves-light">
                            <i class="ti-more"></i>
                        </a>
                    </div>
                    <div class="navbar-container container-fluid">
                        <ul class="nav-left">
                            <li>
                                <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a></div>
                            </li>
                            <li>
                                <a href="#!" onclick="javascript:toggleFullScreen()" class="waves-effect waves-light">
                                    <i class="ti-fullscreen"></i>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-right">
                            <li class="user-profile header-notification">
                                <a href="#!" class="waves-effect waves-light">
                                     <i class="ti-settings"></i>
                                </a>
                                <ul class="show-notification profile-notification">
                                    <li class="waves-effect waves-light">
                                        <a href="<?= BASEURLKU; ?>admin/profile">
                                            <i class="ti-user"></i> Profile
                                        </a>
                                    </li>
                                    <li class="waves-effect waves-light">
                                        <a href="<?= BASEURLKU; ?>logout">
                                            <i class="ti-layout-sidebar-left"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <div class="">
                                <div class="main-menu-header">
                                 <img class="img-80 img-radius"
                                    src="<?= BASEURLKU . 'uploads/' . ((session()->get('foto') && file_exists(FCPATH . 'uploads/' . session()->get('foto')))
                                        ? session()->get('foto')
                                        : 'user.png') ?>"
                                    alt="User-Profile-Image"
                                    style="width:80px; height:80px; object-fit:cover; border-radius:50%;">
                                    <div class="user-details">
                                        <span id="more-details"><?= session()->get('nama') ?><i class="fa fa-caret-down"></i></span>
                                    </div>
                                </div>
                                <div class="main-menu-content">
                                    <ul>
                                        <li class="more-details">
                                            <a href="user-profile.html"><i class="ti-user"></i>View Profile</a>
                                            <a href="#!"><i class="ti-settings"></i>Settings</a>
                                            <a href="auth-normal-sign-in.html"><i class="ti-layout-sidebar-left"></i>Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <?php $uri = service('uri'); ?>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="<?= ($uri->getPath() == '/admin/dashboard') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU?>admin/dashboard" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                        <span class="pcoded-mtext">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                            <div class="pcoded-navigation-label">Master Data</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="<?= ($uri->getPath() == '/admin/branch') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/branch" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-mortar-board"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Branch</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/guru') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/guru" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="ti-id-badge"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Guru</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/siswa') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/siswa" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-users"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Siswa</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/kelas') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/kelas" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="ti-bar-chart"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Kelas</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/role') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/role" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-cogs"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Role</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/admin') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/admin" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-user-secret"></i><b>AD</b></span>
                                        <span class="pcoded-mtext">Admin</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/admin/school-admin') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/school-admin" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-university"></i><b>SAD</b></span>
                                        <span class="pcoded-mtext">School Admin</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                            <div class="pcoded-navigation-label">Agenda</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="<?= ($uri->getPath() == '/admin/kalender-ramadhan') ? 'active' : '' ?>">
                                    <a href="<?= BASEURLKU ?>admin/kalender-ramadhan" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-calendar"></i><b>BC</b></span>
                                        <span class="pcoded-mtext">Kalender Ramadhan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="<?= base_url('admin/laporan') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-chart-bar"></i><b>LK</b></span>
                                        <span class="pcoded-mtext">Laporan Kegiatan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="<?= ($uri->getPath() == '/amaliah-form-builder') ? 'active' : '' ?>">
                                    <a href="<?= base_url('amaliah-form-builder') ?>" class="waves-effect waves-dark">
                                        <span class="pcoded-micon"><i class="fa fa-edit"></i><b>AF</b></span>
                                        <span class="pcoded-mtext">Form Amaliah</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                    <div class="pcoded-content">
                        <!-- Page-header start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10"><?= $title ?></h5>
                                            <p class="m-b-0" id="datetime">Loading...</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="index.html"> <i class="fa fa-home"></i> </a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#!"><?= $title ?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Page-header end -->
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <?= $this->renderSection('content') ?>
                                <div id="styleSelector"> </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/jquery-ui/jquery-ui.min.js "></script>
    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/popper.js/popper.min.js"></script>
    <!-- waves js -->
    <script src="<?= BASEURLKU ?>material/pages/waves/js/waves.min.js"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- slimscroll js -->
    <script src="<?= BASEURLKU ?>material/js/jquery.mCustomScrollbar.concat.min.js "></script>

    <!-- menu js -->
    <script src="<?= BASEURLKU ?>material/js/pcoded.min.js"></script>
    <script src="<?= BASEURLKU ?>material/js/vertical/vertical-layout.min.js "></script>

    <script type="text/javascript" src="<?= BASEURLKU ?>material/js/script.js "></script>
    <script>
        function updateDateTime() {
        const now = new Date();

        // Nama hari
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const dayName = days[now.getDay()];

        // Nama bulan
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const monthName = months[now.getMonth()]; // getMonth() 0-11

        // Tanggal lengkap
        const date = now.getDate().toString().padStart(2, '0');
        const year = now.getFullYear();

        // Jam
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');

        const formatted = `${dayName}, ${date} ${monthName} ${year} ${hours}:${minutes}:${seconds}`;

        document.getElementById('datetime').textContent = formatted;
    }

    // Update setiap detik
    setInterval(updateDateTime, 1000);
    updateDateTime();
    </script>
</body>

</html>

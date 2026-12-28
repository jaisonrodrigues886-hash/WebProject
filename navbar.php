<?php
include './config.php';
$admin = new Admin();

if (isset($_SESSION["u_id"])) {
    $uid = $_SESSION['u_id'];
    $st = $admin->ret("SELECT * FROM `user` where `u_id` ='$uid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">


<!-- Mirrored from demo.egenslab.com/html/bosyra/preview/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 27 Mar 2026 10:49:30 GMT -->
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/jquery-ui.css" rel="stylesheet">
    <!-- Bootstrap Icon CSS -->
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS -->
    <link href="assets/css/animate.min.css" rel="stylesheet">
    <!-- FancyBox CSS -->
    <link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <!-- Nice Select -->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!-- Swiper slider CSS -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!-- Date Range -->
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="assets/css/daterangepicker.css">
    <!-- Slick slider CSS -->
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/slick-theme.css">
    <!-- BoxIcon  CSS -->
    <link href="assets/css/boxicons.min.css" rel="stylesheet">
    <!--  Style CSS  -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Title -->
    <title>BookMyDj</title>
    <link rel="icon" href="assets/fav-icon.svg" type="image/gif" sizes="20x20">
</head>

<body class="tt-magic-cursor bg-color">

    <div id="magic-cursor">
        <div id="ball"></div>
    </div>

    <!-- Back To Top -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
        <svg class="arrow" width="22" height="25" viewBox="0 0 24 23" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M0.556131 11.4439L11.8139 0.186067L13.9214 2.29352L13.9422 20.6852L9.70638 20.7061L9.76793 8.22168L3.6064 14.4941L0.556131 11.4439Z" />
            <path d="M23.1276 11.4999L16.0288 4.40105L15.9991 10.4203L20.1031 14.5243L23.1276 11.4999Z" />
        </svg>
    </div>

    <!-- header Book Now Wrap Area Section Start-->
    <div class="header-offer-topbar-wrap home1-header">
        
        <header class="style-1 three">
            <div class="container-fluid d-flex flex-nowrap align-items-center justify-content-between">
                <div class="logo-and-menu-area">
                    <a href="index.php" class="header-logo">
                        <img src="assets/img/logo.png" alt="" style="height:80px">
                    </a>
                    <div class="main-menu">
                        <div class="mobile-logo-area d-xl-none d-flex align-items-center justify-content-between">
                            <a href="index.php" class="mobile-logo-wrap">
                                <img src="assets/img/logo.png" alt="" >
                            </a>
                            <div class="menu-close-btn">
                                <i class="bi bi-x"></i>
                            </div>
                        </div>
                        <ul class="menu-list">
                            <li class="menu-item-has-children">
                                <a href="index.php" class="drop-down">
                                    Home
                                </a>
                               
                            </li>
                           <li class="menu-item-has-children">
                                <a href="about.php" class="drop-down">
                                    About
                                </a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="events.php" class="drop-down">
                                    Events
                                </a>
                            </li>
                          <?php if(isset($_SESSION['u_id'])){ ?>
                            <li class="menu-item-has-children">
                                <a href="#" class="drop-down">
                                    My Activities
                                    <i class="bi bi-caret-down-fill"></i>
                                </a>
                                <i class="bi bi-plus dropdown-icon"></i>
                                <ul class="sub-menu">
                                    <li><a href="bookings.php">Bookings</a></li>
                                    <li><a href="prod-book.php">Product bookings</a></li>
                                    <li><a href="feedback.php">Feedbacks</a></li>
                                </ul>
                            </li>
                            <?php } ?>
                            <li class="menu-item-has-children">
                                <a href="contact.php" class="drop-down">
                                    Contact
                                </a>
                            </li>
                           
                        </ul>
                        <div class="hotline-area two d-xl-none">
                            
                            
                        </div>
                       
                    </div>
                </div>
                <div class="nav-right">
                    <div class="hotline-area d-xl-flex d-none">
                       
                    </div>
                    <div class="contact-area">
                        <?php if(isset($_SESSION['u_id'])) { ?>
                        <a href="controller/logout.php"
                            class="primary-btn1 two bg-color-btn btn-hover d-xl-flex d-none">
                            Logout 
                            <span></span>
                        </a>
                        <?php } else { ?>
                        <a href="login.php"
                            class="primary-btn1 two bg-color-btn btn-hover d-xl-flex d-none">
                            Login 
                            <span></span>
                        </a>
                        <?php } ?>
                    </div>
                    
                </div>
            </div>
        </header>
    </div>
    <!-- header Book Now Wrap Area Section End-->
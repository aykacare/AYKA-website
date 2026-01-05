<!DOCTYPE html>
<html lang="zxx">

<head>


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Y4TLSBLNYC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-Y4TLSBLNYC');
    </script>


    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-MHXMM7BJ');</script>
    <!-- End Google Tag Manager -->







    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '3328042534011710');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=3328042534011710&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->


    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken">
    <!-- Page Title -->
    <title>AYKA Care</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="./assets/images/favicon.png">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="./assets/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="./assets/css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="./assets/css/all.min.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="./assets/css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="./assets/css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <!-- <link rel="stylesheet" href="./assets/css/mousecursor.css"> -->
    <!-- Main Custom Css -->
    <link href="./assets/css/custom.css?v=2.9" rel="stylesheet" media="screen">
</head>
<style>
    #main {
        margin-top: 5rem;

        .cards-info {
            max-width: 380px;
            width: 95%;
            box-shadow: 0 10px 10px darken(#f7f8fc, 15%);

            @media (max-width: 807px) {
                max-width: unset;
            }

            .prices {
                background-color: darken(#f7f8fc, 10%);

                h1 {
                    font-size: 2.875rem;
                }

                a,
                a:visited {
                    background-color: #10182f;
                    max-width: 160px;
                    width: 100%;
                }
            }
        }
    }
</style>

<body>
    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="./assets/images/loader.png" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->
    <?php
    // Handle status messages - store in session to persist
    if (isset($_GET['status'])) {
        $_SESSION['payment_status'] = $_GET['status'];
        $_SESSION['payment_status_time'] = time();
    }

    // Show alert if status exists in session or GET (show for 10 seconds)
    $status = null;
    if (isset($_SESSION['payment_status'])) {
        $statusTime = $_SESSION['payment_status_time'] ?? 0;
        // Show for 10 seconds
        if ((time() - $statusTime) < 10) {
            $status = $_SESSION['payment_status'];
        } else {
            unset($_SESSION['payment_status']);
            unset($_SESSION['payment_status_time']);
        }
    } else if (isset($_GET['status'])) {
        $status = $_GET['status'];
    }

    if ($status): ?>
        <div class="alert alert-<?php echo $status === 'success' ? 'success' : 'warning'; ?> text-center payment-alert"
            style="position: fixed; top: 60px; left: 0; right: 0; z-index: 10000; padding: 15px; margin: 0; border-radius: 0; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
            <?php if ($status === 'success'): ?>
                ✅ Payment Successful!
            <?php elseif ($status === 'cancel'): ?>
                ⚠️ Payment Cancelled.
            <?php elseif ($status === 'error'): ?>
                ⚠️ Payment Failed. Please try again.
            <?php endif; ?>
            <button type="button" class="close-alert" onclick="this.parentElement.remove(); updateBodyPadding();"
                style="float: right; background: none; border: none; font-size: 24px; cursor: pointer; margin-left: 15px; line-height: 1; opacity: 0.7;">&times;</button>
        </div>
        <style>
            .payment-alert {
                animation: slideDown 0.3s ease-out;
            }

            @keyframes slideDown {
                from {
                    transform: translateY(-100%);
                    opacity: 0;
                }

                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .close-alert:hover {
                opacity: 1 !important;
            }

            /* Add padding to body when alert is shown to push content down */
            body.has-payment-alert {
                padding-top: 120px !important;
            }
        </style>
        <script>         // Add class to body             function updateBodyPadding() { var alert = document.querySelector('.payment-alert'); if (!alert) { document.body.classList.remove('has-payment-alert'); } }
            // Auto-dismiss after 8 seconds         setTimeout(function () {             var alert = document.querySelector('.payment-alert');             if (alert) {                 alert.style.transition = 'opacity 0.5s, transform 0.5s';                 alert.style.opacity = '0';                 alert.style.transform = 'translateY(-100%)';                 setTimeout(function () {                     alert.remove();                     updateBodyPadding();                 }, 500);             }         }, 8000);
        </script>
    <?php endif; ?>

    <!-- Topbar Section Start -->



    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MHXMM7BJ" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->



    <!-- Topbar Section Start -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-9">
                    <!-- Topbar Contact Information Start -->
                    <div class="topbar-contact-info">
                        <ul>
                            <li><a href="#"><i class="fa-solid fa-envelope"></i> <span>Email:</span>
                                    hello@aykacare.in</a></li>
                        </ul>
                    </div>
                    <!-- Topbar Contact Information End -->
                </div>

                <div class="col-lg-6 col-md-3">
                    <!-- Topbar Social Details Start -->
                    <div class="topbar-social-details">
                        <!-- Header Social Icons Start -->
                        <div class="topbar-social-icons">
                            <ul>
                                <li><a href="https://www.instagram.com/ayka.care/"><i
                                            class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li><a href="https://www.facebook.com/ayka.care"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                </li>
                                <li><a href="https://www.youtube.com/@ayka_care"><i
                                            class="fab fa-youtube fa-lg"></i></a>
                                </li>
                                <li><a href="https://www.linkedin.com/company/iayka-care/"><i
                                            class="fab fa-linkedin fa-lg"></i></a>
                                </li>
                                
                            </ul>
                        </div>
                        <!-- Header Social Icons End -->

                        <!-- Topbar Contact Details Start -->
                        <div class="topbar-contact-info topbar-contact-details">
                            <ul>
                                <li><a href="tel:919220782066"><span>Contact:</span> +91 92207 82066</a></li>
                            </ul>
                        </div>
                        <!-- Topbar Contact Details End -->
                    </div>
                    <!-- Topbar Social Details End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar Section End -->

    <!-- Header Start -->
    <header class="main-header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand" href="./">
                        <img src="./assets/images/logo.svg" style="height: 61px;" alt="Logo">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="./">Home</a>

                                </li>
                                <li class="nav-item"><a class="nav-link" href="./about-us.php">About Us</a></li>
                                <li class="nav-item"><a class="nav-link" href="index.php#services">Specialists</a></li>
                                <li class="nav-item submenu"><a class="nav-link" href="">Membership Plans</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="./individual-plan.php">Individual
                                                Plan</a></li>
                                        <li class="nav-item"><a class="nav-link" href="./family-plan.php">Family Plan
                                                Lite/Elite</a></li>
                                        <!-- <li class="nav-item"><a class="nav-link" href="">Family Plan Elite</a></li>  -->
                                        <li class="nav-item"><a class="nav-link" href="./membership-plan.php">Senior
                                                Care Plan</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item"><a class="nav-link" href="./contact-us.php">Contact Us</a></li>
                                <li class="nav-item"><a class="nav-link" href="index.php#how-we-work">How IT Work</a>
                                </li>

                            </ul>
                        </div>

                        <!-- Header Button Start-->
                        <div class="header-btn">
                            <a href="https://expert.aykacare.in/?fluent-form=4" class="btn-default">Book Appointment</a>
                        </div>
                        <!-- Header Button End-->
                    </div>
                    <!-- Main Menu End -->
                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->
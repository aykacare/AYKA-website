<!DOCTYPE html>
<html lang="zxx">

<head>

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


<?PHP 
// error_reporting(E_ALL);
// ini_set("display_errors",1);

?>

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
    <link href="./assets/css/custom.css?v=2.8" rel="stylesheet" media="screen">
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

    .container {
        max-width: 100%;
    }

    .navbar-expand-lg .container{
        max-width:1320px;
    }

    /* Founder Image 3D Rotation Animation */
    .founder-image img {
        animation: rotatePhone 10s linear infinite;
        transform-style: preserve-3d;
    }

    @keyframes rotatePhone {
        from {
            transform: perspective(1000px) rotateY(0deg);
        }

        to {
            transform: perspective(1000px) rotateY(-360deg);
        }
    }
</style>

<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MHXMM7BJ" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="./assets/images/loader.png" alt=""></div>
        </div>
    </div>

    <!-- Topbar Section Start -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-9">
                    <!-- Topbar Contact Information Start -->
                    <div class="topbar-contact-info">
                        <ul>
                            <!--<li><a href="#"><i class="fa-solid fa-clock"></i> <span>Working Hour:</span> 08:00am to-->
                            <!--        09:00pm</a></li>-->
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
                                            class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="https://www.facebook.com/ayka.care"><i
                                            class="fa-brands fa-facebook-f"></i></a></li>
                               <li> <a href="https://www.youtube.com/@ayka_care"><i class="fab fa-youtube fa-lg"></i></a></li>
                               <li> <a href="https://www.linkedin.com/company/iayka-care/"><i class="fab fa-linkedin fa-lg"></i></a></li>


                            </ul>
                        </div>
                        <!-- Header Social Icons End -->

                        <!-- Topbar Contact Details Start -->
                        <div class="topbar-contact-info topbar-contact-details">
                            <ul>
                                <li><a href="tele"><span>Contact:</span> +91 92207 82066</a></li>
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
                                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                                <li class="nav-item"><a class="nav-link"
                                        href="https://aykacare.in/#services">Specialists</a></li>
                                <li class="nav-item submenu"><a class="nav-link" href="">Membership Plans</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="">Individual Plan</a></li>
                                        <li class="nav-item"><a class="nav-link" href="">Family Plan Lite</a></li>
                                        <!-- <li class="nav-item"><a class="nav-link" href="">Family Plan Elite</a></li> -->
                                        <li class="nav-item"><a class="nav-link" href="">Senior Care Plan</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item"><a class="nav-link" href="./contact-us.php">Contact Us</a></li>
                                <li class="nav-item highlighted-menu"><a class="nav-link"
                                        href="https://aykacare.in/downloadmyapp.php">book appointment</a></li>
                            </ul>
                        </div>

                        <!-- Header Button Start-->
                        <div class="header-btn">
                            <a href="https://aykacare.in/downloadmyapp.php" class="btn-default">book appointment</a>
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

    

    <div class="about-section" style="width:100%">
        <div class="container">
            <h2>About Us</h2>
            <p>
                At <strong>AYKA Care</strong>, is a digital healthcare and telemedicine platform in India focused on
                making quality medical services accessible, reliable, and easy to use for everyone. We connect patients
                with verified doctors, healthcare professionals, and medical service providers through a secure,
                technology-driven ecosystem.

                Our platform enables online doctor consultations, specialist access, digital health management, and
                coordinated healthcare services, helping patients receive the right medical care at the right time.

                AYKA Care is built to support both patients and healthcare professionals by simplifying consultations,
                improving visibility for doctors, and creating a seamless experience across online and offline
                healthcare touchpoints.

            </p>

            <h3>Our Vision</h3>
            <p>
                To build a trusted digital healthcare ecosystem in India that ensures accessible, efficient, and
                high-quality medical services through technology, innovation, and collaboration.

                We envision a future where every patient can easily consult the right doctor online and every healthcare
                professional can grow through digital empowerment.

            </p>

            <h3>Our Mission</h3>
            <style>
                .mission-list li::before {
                    display: none !important;
                    content: none !important;
                }
            </style>
            <ul class="mission-list" style="list-style: none; padding-left: 0;">
                <li style="padding-left: 0 !important;"><strong>Empowering Healthcare Professionals:</strong>

                    We provide doctors and medical professionals with digital tools, visibility, and operational support
                    to help them manage consultations, engage patients, and grow their practice efficiently.
                </li>
                <li style="padding-left: 0 !important;"><strong>Enhancing Patient Care:</strong> We make it easier for
                    patients to find verified doctors,
                    book online consultations, access specialists, and manage their healthcare journey with confidence
                    and transparency.
                </li>
                <li style="padding-left: 0 !important;"><strong>Innovation in Digital Healthcare:</strong> We
                    continuously improve our platform using modern
                    healthcare technology to simplify appointment booking, online consultations, follow-ups, and medical
                    coordination.
                </li>
                <li style="padding-left: 0 !important;"><strong>Trust, Safety, and Reliability:</strong> We focus on
                    building a trusted network of verified
                    healthcare professionals while maintaining high standards of data security, privacy, and medical
                    reliability.</li>

            </ul>

            <!-- Founder's Message Section Start -->
            <div class="founder-message" style="padding: 60px 0; background-color: #ffffff;">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-4 col-md-5 mb-4 mb-md-0">
                            <div class="founder-image wow fadeInLeft" style="text-align: center;">
                                <img src="./assets/images/mobile-view.webp" alt="Founder"
                                    style="max-width: 300px; width: 100%; height: auto; border-radius: 20px;">
                            </div>
                        </div>

                        <div class="col-lg-8 col-md-7">
                            <div class="section-title" style="text-align: left; margin-bottom: 30px;">
                                <h3 class="wow fadeInUp" style="color: #4d793c;">Founder's Message</h3>
                            </div>
                            <div class="wow fadeInUp" data-wow-delay="0.2s" style="text-align: left;">
                                <p style="margin-bottom: 20px; line-height: 1.8;">At AYKA Care, we believe quality
                                    healthcare should be accessible, available, and
                                    affordable
                                    for every individual.</p>
                                <p style="margin-bottom: 20px; line-height: 1.8;">AYKA Care was founded with a clear
                                    purpose: to simplify healthcare access in India by
                                    connecting patients with trusted doctors, clinics, hospitals, and healthcare
                                    professionals
                                    through a unified digital healthcare platform. Despite medical advancements, many
                                    patients
                                    still face difficulties in finding the right specialist, booking timely
                                    appointments, and
                                    managing healthcare services efficiently. At the same time, doctors and clinics
                                    often
                                    struggle with patient outreach, digital visibility, and practice management.</p>
                                <p style="margin-bottom: 20px; line-height: 1.8;">AYKA Care addresses these challenges
                                    by offering an integrated healthcare technology
                                    platform
                                    that supports online doctor consultations, offline OPD bookings, specialist
                                    discovery, and
                                    patient care coordination. Our platform is designed to make healthcare services
                                    easily
                                    available while ensuring affordability without compromising medical quality.</p>
                                <p style="margin-bottom: 20px; line-height: 1.8;">For patients, AYKA Care provides
                                    seamless access to verified medical professionals,
                                    convenient appointment scheduling, and continuity of care across multiple
                                    specialties. For
                                    doctors, clinics, and healthcare partners, we offer digital healthcare solutions
                                    that
                                    enhance visibility, patient acquisition, and operational efficiency, enabling them
                                    to focus
                                    on delivering better clinical outcomes.</p>
                                <p style="margin-bottom: 20px; line-height: 1.8;">Our mission is to build a
                                    patient-centric healthcare ecosystem that promotes trust,
                                    transparency, and long-term value. Every feature and service at AYKA Care is guided
                                    by real
                                    healthcare needs, ethical practices, and a commitment to improving healthcare
                                    delivery
                                    across urban and semi-urban India.</p>
                                <p style="margin-bottom: 20px; line-height: 1.8;">As we continue to grow, our focus
                                    remains on strengthening healthcare access,
                                    expanding our
                                    medical network, and delivering reliable healthcare solutions that people can depend
                                    on.</p>
                                <p style="margin-bottom: 30px; line-height: 1.8;">Thank you for being part of the AYKA
                                    Care journey.</p>
                                <div
                                    style="text-align: left; margin-top: 40px; padding-top: 20px; border-top: 2px solid #b8c23a;">
                                    <p style="margin-bottom: 5px; font-size: 18px; font-weight: 700; color: #4d793c;">
                                        Charchit Sharmaa</p>
                                    <p style="margin-bottom: 0; font-size: 14px; color: #666;">Founder & CEO (AYKA Care)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Founder's Message Section End -->

        </div>
    </div>




    <style>
        .footer {
            background: #f9f9f9;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
        }

        .footer a {
            color: #000;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .footer img {
            object-fit: contain;
        }

        .newyoutube {
            color: #000000;
        }
    </style>

    <!-- Footer Start -->
    <footer class="footer bg-light pt-5 pb-4">
        <div class="container text-center">
            <div class="row justify-content-center">

                <!-- Logo + Copyright + Social -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <img src="./assets/images/logo.svg" alt="AYKA Care" class="mb-3" style="height:50px;">
                    <p class="mb-2">© 2025 AYKA Clyvora Private Limited <br> All rights reserved</p>

                    <!-- Social Icons -->
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#"><i class="fab fa-youtube newyoutube fa-lg"></i></a>
                    </div>

                    <!-- App Store Buttons -->
                    <div class="d-flex justify-content-center gap-2">
                        <a href="#"><img src="assets/images/google-play.png" alt="Google Play" style="height:40px;"></a>
                        <a href="#"><img src="assets/images/apple-store.png" alt="App Store" style="height:40px;"></a>
                    </div>
                </div>

                <!-- AYKA Care Links -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">AYKA Care</h5>
                    <ul class="list-unstyled">
                        <li><a href="./about-us.php">About us</a></li>
                        <li><a href="#">Homecare</a></li>
                        <li><a href="./index.php#services">Specialist</a></li>
                        <li><a href="https://expert.aykacare.in/">Join AYKA Care</a></li>
                        <li><a href="./contact-us.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Support Links -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://policy.aykacare.in/" target="_blank">Terms and Conditions</a></li>
                        <li><a href="https://policy.aykacare.in/disclaimer/" target="_blank">Disclaimer</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- Payment Icons -->
            <div class="d-flex justify-content-center gap-3 mt-4">
                <img src="./assets/images/master.png" alt="Master" style="height:20px;">
                <img src="./assets/images/razorpay.png" alt="Razorpay" style="height:20px;">
                <img src="./assets/images/upi.png" alt="Upi" style="height:20px;">
                <img src="./assets/images/visa.jpg" alt="visa" style="height:20px;">
                <img src="./assets/images/secure.jpg" alt="secure" style="height:20px;">
            </div>
        </div>
    </footer>

    <!-- Jquery Library File -->
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="./assets/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="./assets/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <!-- Isotop js file -->
    <script src="./assets/js/isotope.min.js"></script>
    <!-- Magnific js file -->
    <script src="./assets/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="./assets/js/SmoothScroll.js"></script>

    <!-- Main Custom js file -->
    <script src="./assets/js/function.js"></script>
</body>

</html>
<?php
require_once __DIR__ . '/includes/data.php';
$siteServices = get_services(true, 3, true);
$siteCounters = get_counters();
$siteAbout = get_about() ?: [];
$siteProjects = get_projects(true, null, 3, true);
$projectCategories = get_project_categories();
?>
<!doctype html>
<html class="no-js" lang="tr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>İnşaat Yapı Malzeme</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css?v=20260814a">
    <link rel="stylesheet" href="assets/css/responsive.css?v=20260813">
    <script>/* preloader-failsafe */setTimeout(function(){var p=document.getElementById('preloader-active');if(p){p.style.display='none';}},3000);</script>
</head>

<body>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/loder-logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->
    <header>
        <?php include 'main_menu.php'; ?>
    </header>
    <main>

        <!-- slider Area Start-->
        <div class="slider-area ">
            <div class="slider-active">
                <div class="single-slider  hero-overly slider-height d-flex align-items-center"
                    data-background="assets/img/hero/h1_hero.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-11">
                                <div class="hero__caption">
                                    <div class="hero-text1">
                                        <span data-animation="fadeInUp" data-delay=".3s">Yapısal Çelik
                                            Konstrüksiyon</span>
                                    </div>
                                    <h1 data-animation="fadeInUp" data-delay=".5s">ESAŞ</h1>
                                    <div class="stock-text" data-animation="fadeInUp" data-delay=".8s">
                                        <h2>GRUP</h2>
                                        <h2>GRUP</h2>
                                    </div>
                                    <div class="hero-text2 mt-110" data-animation="fadeInUp" data-delay=".9s">
                                        <span><a href="services.php">İnşaat ve Dekorasyon</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-slider  hero-overly slider-height d-flex align-items-center"
                    data-background="assets/img/hero/h1_hero.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-11">
                                <div class="hero__caption">
                                    <div class="hero-text1">
                                        <span data-animation="fadeInUp" data-delay=".3s">kaliteli yapı malzemeleri ve
                                            inşaat çözümleri</span>
                                    </div>
                                    <h1 data-animation="fadeInUp" data-delay=".5s">ileri düzey</h1>
                                    <div class="stock-text" data-animation="fadeInUp" data-delay=".8s">
                                        <h2>İnşaat</h2>
                                        <h2>İnşaat</h2>
                                    </div>
                                    <div class="hero-text2 mt-110" data-animation="fadeInUp" data-delay=".9s">
                                        <span><a href="services.php">Hizmetlerimiz</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->

        <!-- Hizmetlerimiz Start -->
        <div class="services-area1 section-padding30">
            <div class="container">
                <!-- section tittle -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-tittle mb-55">
                            <div class="front-text">
                                <h2 class="">Hizmetlerimiz</h2>
                            </div>
                            <span class="back-text">Hizmetler</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php foreach ($siteServices as $service): ?>
                        <?php
                        $svcLink = 'services_details.php?id=' . (int) row_get($service, 'ServicesID');
                        $svcTitle = row_get($service, 'Title', '');
                        $svcImage = row_get($service, 'ImagePath', 'assets/img/service/servicess1.png');
                        $svcIcon = row_get($service, 'IconPath', 'assets/img/icon/services_icon1.png');
                        ?>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="single-service-cap mb-30">
                                <div class="service-img">
                                    <img src="<?php echo e($svcImage); ?>" alt="<?php echo e($svcTitle); ?>">
                                </div>
                                <div class="service-cap">
                                    <h4><a href="<?php echo e($svcLink); ?>"><?php echo e($svcTitle); ?></a></h4>
                                    <a href="<?php echo e($svcLink); ?>" class="more-btn">Devamını Oku <i
                                            class="ti-plus"></i></a>
                                </div>
                                <div class="service-icon">
                                    <img src="<?php echo e($svcIcon); ?>" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- Hizmetlerimiz Area End -->

        <!-- Geri Sayım Start -->
        <div class="count-area">
            <div class="container">
                <div class="count-wrapper count-bg" data-background="assets/img/gallery/section-bg3.jpg">
                    <div class="row justify-content-center">
                        <?php foreach ($siteCounters as $counter): ?>
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="count-clients">
                                    <div class="single-counter">
                                        <div class="count-number">
                                            <span
                                                class="counter"><?php echo e(row_get($counter, 'ValueText', '0')); ?></span>
                                        </div>
                                        <div class="count-text">
                                            <p><?php echo e(row_get($counter, 'LabelTop', '')); ?></p>
                                            <h5><?php echo e(row_get($counter, 'LabelBottom', '')); ?></h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Geri Sayım  End -->

        <!-- Biz Kimiz Start -->
        <section class="support-company-area fix pt-10">
            <div class="support-wrapper align-items-end">
                <div class="left-content">
                    <!-- section tittle -->
                    <div class="section-tittle section-tittle2 mb-55">
                        <div class="front-text">
                            <h2 class=""><?php echo e(row_get($siteAbout, 'Title', 'Biz kimiz')); ?></h2>
                        </div>
                        <span class="back-text"><?php echo e(row_get($siteAbout, 'BackText', 'Hakkımızda')); ?></span>
                    </div>
                    <div class="support-caption">
                        <p class="pera-top"><?php echo e(row_get($siteAbout, 'ShortDescription', '')); ?></p>
                        <p><?php echo e(row_get($siteAbout, 'LongDescription', '')); ?></p>
                        <a href="<?php echo e(row_get($siteAbout, 'ButtonLink', 'about.php') ?: 'about.php'); ?>"
                            class="btn red-btn2"><?php echo e(row_get($siteAbout, 'ButtonText', 'devamını oku')); ?></a>
                    </div>
                </div>
                <div class="right-content">
                    <!-- img -->
                    <div class="right-img">
                        <img src="<?php echo e(row_get($siteAbout, 'ImagePath', 'assets/img/gallery/safe_in.png')); ?>"
                            alt="">
                    </div>
                    <div class="support-img-cap text-center">
                        <span><?php echo e(row_get($siteAbout, 'YearValue', '')); ?></span>
                        <p><?php echo e(row_get($siteAbout, 'YearLabel', '')); ?></p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Biz Kimiz End -->

        <!-- Projelerimiz Area Start -->
        <section class="project-area  section-padding30">
            <div class="container">
                <div class="project-heading mb-35">
                    <div class="row align-items-end">
                        <div class="col-lg-6">
                            <!-- Section Tittle -->
                            <div class="section-tittle section-tittle3">
                                <div class="front-text">
                                    <h2 class="">Projelerimiz</h2>
                                </div>
                                <span class="back-text">Galeri</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <?php include 'includes/project_gallery.php'; ?>
                        </div>
        </section>
        <!-- Projelerimiz Area End -->

        <!-- Bizimle İletişime Geç Start -->
        <section class="contact-with-area" data-background="assets/img/gallery/section-bg2.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-9 offset-xl-1 offset-lg-1">
                        <div class="contact-us-caption">
                            <div class="team-info mb-30 pt-45">
                                <!-- Section Tittle -->
                                <div class="section-tittle section-tittle4">
                                    <div class="front-text">
                                        <h2 class="">Bizimle iletişime geçin</h2>
                                    </div>
                                    <span class="back-text">Sohbet edelim</span>
                                </div>
                                <p>Yılların deneyimiyle inşaat projelerinize en uygun malzemeleri sunuyoruz. Geniş ürün
                                    yelpazemiz ve uzman ekibimizle ihtiyaçlarınıza özel çözümler üretiyoruz.</p>
                                <a href="#" class="white-btn">devamını oku</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Bizimle İletişime Geç End-->


        <!-- Ekibimiz Start -->
        <!-- <div class="team-area section-padding30">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-tittle section-tittle5 mb-50">
                            <div class="front-text">
                                <h2 class="">Ekibimiz</h2>
                            </div>
                            <span class="back-text">uzmanlar</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/team/team1.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>UX Tasarımcı</span>
                                <h3>Ethan Welch</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/team/team2.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>UX Tasarımcı</span>
                                <h3>Ethan Welch</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="assets/img/team/team3.png" alt="">
                            </div>
                            <div class="team-caption">
                                <span>UX Tasarımcı</span>
                                <h3>Ethan Welch</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- Ekibimiz End -->

        <!-- Referanslar Start -->
        <!-- <div class="testimonial-area t-bg testimonial-padding">
            <div class="container ">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-tittle section-tittle6 mb-50">
                            <div class="front-text">
                                <h2 class="">Referanslar</h2>
                            </div>
                            <span class="back-text">Geri bildirim</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-10 col-lg-11 col-md-10 offset-xl-1">
                        <div class="h1-testimonial-active">
                            <div class="single-testimonial">
                                <div class="testimonial-caption ">
                                    <div class="testimonial-top-cap">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="86px" height="63px">
                                            <path fill-rule="evenodd" stroke-width="1px" stroke="rgb(255, 95, 19)"
                                                fill-opacity="0" fill="rgb(0, 0, 0)"
                                                d="M82.623,59.861 L48.661,59.861 L48.661,25.988 L59.982,3.406 L76.963,3.406 L65.642,25.988 L82.623,25.988 L82.623,59.861 ZM3.377,25.988 L14.698,3.406 L31.679,3.406 L20.358,25.988 L37.340,25.988 L37.340,59.861 L3.377,59.861 L3.377,25.988 Z" />
                                        </svg>
                                        <p>Firmamızla çalışmak, kalite ve güveni bir arada sunar. Projelerimizde
                                            zamanında teslimat ve şeffaf iletişim ilkelerimizle müşterilerimizin
                                            güvenini kazanıyoruz.</p>
                                    </div>
                                    <div class="testimonial-founder d-flex align-items-center">
                                        <div class="founder-text">
                                            <span>Jessya Inn</span>
                                            <p>Kurucu Ortak</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testimonial-caption ">
                                    <div class="testimonial-top-cap">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="86px" height="63px">
                                            <path fill-rule="evenodd" stroke-width="1px" stroke="rgb(255, 95, 19)"
                                                fill-opacity="0" fill="rgb(0, 0, 0)"
                                                d="M82.623,59.861 L48.661,59.861 L48.661,25.988 L59.982,3.406 L76.963,3.406 L65.642,25.988 L82.623,25.988 L82.623,59.861 ZM3.377,25.988 L14.698,3.406 L31.679,3.406 L20.358,25.988 L37.340,25.988 L37.340,59.861 L3.377,59.861 L3.377,25.988 Z" />
                                        </svg>
                                        <p>Firmamızla çalışmak, kalite ve güveni bir arada sunar. Projelerimizde
                                            zamanında teslimat ve şeffaf iletişim ilkelerimizle müşterilerimizin
                                            güvenini kazanıyoruz.</p>
                                    </div>
                                    <div class="testimonial-founder d-flex align-items-center">
                                        <div class="founder-text">
                                            <span>Jessya Inn</span>
                                            <p>Kurucu Ortak</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- Referanslar End -->

    </main>
    <?php include 'footer.php'; ?>


    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <!-- Date Picker -->
    <script src="./assets/js/gijgo.min.js"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>

    <!-- counter , waypoint -->
    <script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
    <script src="./assets/js/jquery.counterup.min.js"></script>

    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js?v=20260814a"></script>

</body>

</html>
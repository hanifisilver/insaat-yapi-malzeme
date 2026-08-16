<?php
require_once __DIR__ . '/includes/data.php';

$serviceId = (int) ($_GET['id'] ?? 0);
$service = $serviceId > 0 ? get_service($serviceId) : null;

if (!$service || (int) row_get($service, 'IsActive', 1) !== 1) {
    $fallback = get_services(true, 1, true);
    $service = $fallback[0] ?? null;
}

if (!$service) {
    header('Location: services.php');
    exit;
}

$title = row_get($service, 'Title', 'Hizmet Detayı');
$detailImage = row_get($service, 'DetailImagePath')
    ?: row_get($service, 'ImagePath', 'assets/img/gallery/services_details.png');
$description = row_get($service, 'Description', '');
$introExtra = row_get($service, 'IntroTextExtra', '');
$helpTitle = row_get($service, 'HelpTitle', 'Size nasıl yardımcı olabiliriz?');
$helpText = row_get($service, 'HelpText', '');
$helpTextExtra = row_get($service, 'HelpTextExtra', '');
?>
<!doctype html>
<html class="no-js" lang="tr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title><?php echo e($title); ?> | İnşaat Yapı Malzeme</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="manifest" href="site.webmanifest">
		<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

		<!-- CSS here -->
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
            <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
            <link rel="stylesheet" href="assets/css/gijgo.css">
            <link rel="stylesheet" href="assets/css/slicknav.css">
            <link rel="stylesheet" href="assets/css/animate.min.css">
            <link rel="stylesheet" href="assets/css/magnific-popup.css">
            <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
            <link rel="stylesheet" href="assets/css/themify-icons.css">
            <link rel="stylesheet" href="assets/css/slick.css">
            <link rel="stylesheet" href="assets/css/nice-select.css">
            <link rel="stylesheet" href="assets/css/style.css?v=20260814a">
            <link rel="stylesheet" href="assets/css/responsive.css?v=20260813">
   </head>

   <body>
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
    <header>
        <?php include 'main_menu.php'; ?>
    </header>
    <main>
        <div class="slider-area ">
            <div class="single-slider hero-overly slider-height2 d-flex align-items-center" data-background="assets/img/hero/about.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 col-xl-8">
                            <div class="hero-cap hero-cap2 pt-120">
                                <h2><?php echo e($title); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="services-details-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="single-services section-padding2">
                            <div class="details-img mb-40">
                                <img src="<?php echo e($detailImage); ?>" alt="<?php echo e($title); ?>">
                            </div>
                            <div class="details-caption">
                                <?php if ($description !== ''): ?>
                                    <p><?php echo nl2br(e($description)); ?></p>
                                <?php endif; ?>

                                <?php if ($introExtra !== ''): ?>
                                    <p class="mb-50"><?php echo nl2br(e($introExtra)); ?></p>
                                <?php endif; ?>

                                <?php if ($helpTitle !== ''): ?>
                                    <h3><?php echo e($helpTitle); ?></h3>
                                <?php endif; ?>

                                <?php if ($helpText !== ''): ?>
                                    <p><?php echo nl2br(e($helpText)); ?></p>
                                <?php endif; ?>

                                <?php if ($helpTextExtra !== ''): ?>
                                    <p><?php echo nl2br(e($helpTextExtra)); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>


        <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
		<script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
        <script src="./assets/js/popper.min.js"></script>
        <script src="./assets/js/bootstrap.min.js"></script>
        <script src="./assets/js/jquery.slicknav.min.js"></script>
        <script src="./assets/js/owl.carousel.min.js"></script>
        <script src="./assets/js/slick.min.js"></script>
        <script src="./assets/js/gijgo.min.js"></script>
        <script src="./assets/js/wow.min.js"></script>
		<script src="./assets/js/animated.headline.js"></script>
        <script src="./assets/js/jquery.magnific-popup.js"></script>
        <script src="./assets/js/jquery.scrollUp.min.js"></script>
        <script src="./assets/js/jquery.nice-select.min.js"></script>
		<script src="./assets/js/jquery.sticky.js"></script>
        <script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
        <script src="./assets/js/jquery.counterup.min.js"></script>
        <script src="./assets/js/contact.js"></script>
        <script src="./assets/js/jquery.form.js"></script>
        <script src="./assets/js/jquery.validate.min.js"></script>
        <script src="./assets/js/mail-script.js"></script>
        <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
        <script src="./assets/js/plugins.js"></script>
        <script src="./assets/js/main.js?v=20260814a"></script>
    </body>
</html>

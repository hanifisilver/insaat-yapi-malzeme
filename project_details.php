<?php
require_once __DIR__ . '/includes/data.php';

$projectId = (int) ($_GET['id'] ?? 0);
$project = $projectId > 0 ? get_project($projectId) : null;

if (!$project || (int) row_get($project, 'IsActive', 1) !== 1) {
    // id yoksa veya pasifse ilk aktif projeyi göster
    $fallback = get_projects(true, null, 1, true);
    $project = $fallback[0] ?? null;
}

if (!$project) {
    header('Location: project.php');
    exit;
}

$title = row_get($project, 'Title', 'Proje Detayı');
$detailImage = row_get($project, 'DetailImagePath')
    ?: row_get($project, 'ImagePath', 'assets/img/gallery/project_details.jpg');
$introText = row_get($project, 'IntroText', '');
$introTextExtra = row_get($project, 'IntroTextExtra', '');
$goalTitle = row_get($project, 'GoalTitle', 'Ana hedefimiz');
$goalText = row_get($project, 'GoalText', '');
$challengesTitle = row_get($project, 'ChallengesTitle', 'Zorluklarımıza bir göz atın');
$challengesText = row_get($project, 'ChallengesText', '');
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
            <div class="single-slider hero-overly slider-height2 d-flex align-items-center" data-background="assets/img/hero/about.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap pt-100">
                                <h2><?php echo e($title); ?></h2>
                                <nav aria-label="breadcrumb ">
                                    <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Ana Sayfa</a></li>
                                    <li class="breadcrumb-item"><a href="project.php">Projeler</a></li>
                                    <li class="breadcrumb-item"><a href="#"><?php echo e($title); ?></a></li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->
        <!-- Services Details Start -->
        <div class="services-details-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="single-services section-padding2">
                            <div class="details-img mb-40">
                                <img src="<?php echo e($detailImage); ?>" alt="<?php echo e($title); ?>">
                            </div>
                            <div class="details-caption">
                                <?php if ($introText !== ''): ?>
                                    <p><?php echo nl2br(e($introText)); ?></p>
                                <?php endif; ?>

                                <?php if ($introTextExtra !== ''): ?>
                                    <p class="mb-50"><?php echo nl2br(e($introTextExtra)); ?></p>
                                <?php endif; ?>

                                <?php if ($goalTitle !== '' || $goalText !== ''): ?>
                                    <?php if ($goalTitle !== ''): ?>
                                        <h3><?php echo e($goalTitle); ?></h3>
                                    <?php endif; ?>
                                    <?php if ($goalText !== ''): ?>
                                        <p class="mb-50"><?php echo nl2br(e($goalText)); ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if ($challengesTitle !== '' || $challengesText !== ''): ?>
                                    <?php if ($challengesTitle !== ''): ?>
                                        <h3><?php echo e($challengesTitle); ?></h3>
                                    <?php endif; ?>
                                    <?php if ($challengesText !== ''): ?>
                                        <p><?php echo nl2br(e($challengesText)); ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services Details End -->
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

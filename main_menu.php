<?php
if (!function_exists('get_company_info')) {
    require_once __DIR__ . '/includes/data.php';
}

$companyInfo = get_company_info() ?: [];
$socialLinks = get_social_media();
$menuServices = array_slice(get_services(true, null, true), 0, 6);
?>
<div class="header-area header-transparent">
    <div class="main-header ">
        <div class="header-top d-none d-lg-block">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="header-info-left">
                            <ul>
                                <li><?php echo e(row_get($companyInfo, 'Phone', '')); ?></li>
                                <li><?php echo e(row_get($companyInfo, 'Email', '')); ?></li>
                                <li><?php echo e(row_get($companyInfo, 'Hours', '')); ?></li>
                            </ul>
                        </div>
                        <div class="header-info-right">
                            <ul class="header-social">
                                <?php
                                $shownPlatforms = [];
                                foreach ($socialLinks as $social):
                                    $platform = strtolower((string) row_get($social, 'Platform', ''));
                                    $url = trim((string) row_get($social, 'Url', ''));
                                    if ($platform === '' || $url === '' || isset($shownPlatforms[$platform])) {
                                        continue;
                                    }
                                    $shownPlatforms[$platform] = true;
                                    $icon = social_icon_class($platform, row_get($social, 'IconClass'));
                                ?>
                                    <li>
                                        <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($platform); ?>">
                                            <i class="<?php echo e($icon); ?>"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom  header-sticky">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                        <div class="logo">
                            <!-- logo-1 -->
                            <a href="index.php" class="big-logo" aria-label="Ana Sayfa"><img src="assets/img/logo/EsasGrupLogo.png" alt="Esaş Grup"></a>
                            <!-- logo-2 -->
                            <a href="index.php" class="small-logo" aria-label="Ana Sayfa"><img src="assets/img/logo/EsasGrupLogoLoader.png" alt="Esaş Grup"></a>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <!-- Main-menu -->
                        <div class="main-menu f-right d-none d-lg-block">
                            <nav>
                                <ul id="navigation">
                                    <li><a href="index.php">Ana Sayfa</a></li>
                                    <li><a href="about.php">Hakkımızda</a></li>
                                    <li><a href="project.php">Projeler</a></li>
                                    <li><a href="services.php">Hizmetler</a>
                                        <?php if ($menuServices): ?>
                                            <ul class="submenu">
                                                <?php foreach ($menuServices as $service): ?>
                                                    <?php
                                                    $svcTitle = row_get($service, 'Title', '');
                                                    $svcLink = 'services_details.php?id=' . (int) row_get($service, 'ServicesID');
                                                    ?>
                                                    <li><a href="<?php echo e($svcLink); ?>"><?php echo e($svcTitle); ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                                    <li><a href="contact.php">İletişim</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <div class="header-right-btn f-right d-none d-lg-block header-right-btns">
                            <a href="contact.php" class="btn">Hemen İletişime Geç</a>
                        </div>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

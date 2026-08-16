<?php
/**
 * Ortak site footer (main_menu.php gibi include edilir)
 */
if (!function_exists('get_company_info')) {
    require_once __DIR__ . '/includes/data.php';
}

if (!isset($companyInfo) || !is_array($companyInfo) || !$companyInfo) {
    $companyInfo = get_company_info() ?: [];
}

$footerCompanyTitle = row_get($companyInfo, 'Title', 'Esaş Grup');
$footerAddress = row_get(
    $companyInfo,
    'Address',
    'Fatih Mh. Prof. Dr. Aziz Sancar Cd. Blue Lake Sitesi C-D Blok No:23/4 Küçükçekmece - İSTANBUL'
);
$footerPhones = company_phones($companyInfo);
$footerEmail = row_get($companyInfo, 'Email', '');
$footerNote = row_get(
    $companyInfo,
    'Note',
    'İnşaat ve yapı malzemeleri alanında güvenilir çözümler sunuyoruz. Kaliteli ürünler ve profesyonel hizmet anlayışımızla yanınızdayız.'
);
?>
<footer>
    <!-- Footer Start-->
    <div class="footer-main">
        <div class="footer-area footer-padding">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-lg-4 col-md-4 col-sm-8">
                        <div class="single-footer-caption mb-30">
                            <div class="footer-logo">
                                <a href="index.php">
                                    <img src="assets/img/logo/logo2_footer.png" alt="<?php echo e($footerCompanyTitle); ?>">
                                </a>
                            </div>
                            <div class="footer-tittle">
                                <div class="footer-pera">
                                    <p class="info1"><?php echo e($footerNote); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-5">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>Hızlı Bağlantılar</h4>
                                <ul>
                                    <li><a href="about.php">Hakkımızda</a></li>
                                    <li><a href="services.php">Hizmetler</a></li>
                                    <li><a href="project.php">Projeler</a></li>
                                    <li><a href="contact.php">Bize Ulaşın</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-7">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>İletişim</h4>
                                <div class="footer-pera">
                                    <p class="info1"><?php echo e($footerAddress); ?></p>
                                </div>
                                <ul>
                                    <?php foreach ($footerPhones as $footerPhone): ?>
                                        <li>
                                            <a href="tel:<?php echo e(company_phone_href($footerPhone)); ?>">
                                                Tel: <?php echo e($footerPhone); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <?php if ($footerEmail !== ''): ?>
                                        <li>
                                            <a href="mailto:<?php echo e($footerEmail); ?>">
                                                <?php echo e($footerEmail); ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-8">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-form">
                                <div id="mc_embed_signup">
                                    <form target="_blank"
                                          action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01"
                                          method="get"
                                          class="subscribe_form relative mail_part"
                                          novalidate="true">
                                        <input type="email"
                                               name="EMAIL"
                                               id="newsletter-form-email"
                                               placeholder=" E-posta Adresi "
                                               class="placeholder hide-on-focus"
                                               onfocus="this.placeholder = ''"
                                               onblur="this.placeholder = ' E-posta Adresi '">
                                        <div class="form-icon">
                                            <button type="submit"
                                                    name="submit"
                                                    id="newsletter-submit"
                                                    class="email_icon newsletter-submit button-contactForm">
                                                KAYDOL
                                            </button>
                                        </div>
                                        <div class="mt-10 info"></div>
                                    </form>
                                </div>
                            </div>
                            <div class="map-footer">
                                <img src="assets/img/gallery/map-footer.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-xl-12">
                        <div class="footer-copy-right">
                            <p>
                                Copyright &copy;
                                <script>document.write(new Date().getFullYear());</script>
                                Tüm hakları saklıdır | Bu şablon
                                <i class="fa fa-heart" aria-hidden="true"></i>
                                ile
                                <a href="https://colorlib.com" target="_blank">Colorlib</a>
                                tarafından yapılmıştır
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End-->
</footer>

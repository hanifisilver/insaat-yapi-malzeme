<?php
require_once __DIR__ . '/includes/data.php';
$companyInfo = get_company_info() ?: [];

$mapAddress = row_get(
    $companyInfo,
    'Address',
    'Fatih Mh. Prof. Dr. Aziz Sancar Cd. Blue Lake Sitesi C-D Blok No:23/4 Küçükçekmece - İSTANBUL'
);
$mapQuery = rawurlencode($mapAddress);
// Blue Lake Sitesi, Küçükçekmece
$mapLat = '40.993233';
$mapLng = '28.768450';
$mapEmbed = 'https://www.google.com/maps?q=' . $mapLat . ',' . $mapLng . '&z=12&hl=tr&output=embed';
$mapLink = 'https://www.google.com/maps/search/?api=1&query=' . $mapQuery;
?>
<!doctype html>
<html class="no-js" lang="tr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>İletişim | İnşaat Yapı Malzeme</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/gijgo.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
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
    <!-- slider Area Start-->
    <div class="slider-area ">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="assets/img/hero/about.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap pt-100">
                            <h2>İletişim</h2>
                            <nav aria-label="breadcrumb ">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Ana Sayfa</a></li>
                                    <li class="breadcrumb-item"><a href="#">İletişim</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->
    <!-- ================ contact section start ================= -->
    <section class="contact-section">
        <div class="container">
            <div class="mb-5 pb-4">
                <div id="map" style="height: 480px; position: relative; overflow: hidden; border-radius: 8px;">
                    <iframe title="Blue Lake Sitesi Konumu" src="<?php echo e($mapEmbed); ?>" width="100%" height="480"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <p style="margin-top:12px;font-size:14px;color:#666;">
                    <a href="<?php echo e($mapLink); ?>" target="_blank" rel="noopener"
                        style="color:#ff5f13;text-decoration:underline;">
                        Google Haritalar’da aç · Yol tarifi al
                    </a>
                </p>
            </div>


            <div class="row">
                <div class="col-12">
                    <h2 class="contact-title"><?php echo e(row_get($companyInfo, 'Title', 'İletişime Geçin')); ?></h2>
                </div>
                <div class="col-lg-8">
                    <form class="form-contact contact_form" action="contact_process.php" method="post" id="contactForm" novalidate>
                        <div id="contactFormAlert" class="contact-form-alert" role="alert" style="display:none;"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea class="form-control w-100" name="message" id="message" cols="30" rows="9"
                                        placeholder="Mesajınızı yazın" required></textarea>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="name" id="name" type="text"
                                        placeholder="Adınızı girin" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="email" id="email" type="email"
                                        placeholder="E-posta" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="phone" id="phone" type="tel"
                                        placeholder="Telefon numaranız" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="subject" id="subject" type="text"
                                        placeholder="Konu" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="button button-contactForm boxed-btn">Gönder</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-home"></i></span>
                        <div class="media-body">
                            <h3><?php echo e(row_get($companyInfo, 'City', 'Küçükçekmece - İstanbul')); ?></h3>
                            <p><?php echo e(row_get($companyInfo, 'Address', $mapAddress)); ?></p>
                        </div>
                    </div>
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                        <div class="media-body">
                            <?php $contactPhones = company_phones($companyInfo); ?>
                            <?php if ($contactPhones): ?>
                                <?php foreach ($contactPhones as $i => $contactPhone): ?>
                                    <h3 style="<?php echo $i > 0 ? 'margin-top:8px;' : ''; ?>">
                                        <a href="tel:<?php echo e(company_phone_href($contactPhone)); ?>" style="color:inherit;">
                                            <?php echo e($contactPhone); ?>
                                        </a>
                                    </h3>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <h3>—</h3>
                            <?php endif; ?>
                            <p><?php echo e(row_get($companyInfo, 'Hours', '')); ?></p>
                        </div>
                    </div>
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-email"></i></span>
                        <div class="media-body">
                            <h3><?php echo e(row_get($companyInfo, 'Email', '')); ?></h3>
                            <p><?php echo e(row_get($companyInfo, 'Note', '')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================ contact section end ================= -->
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

    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- contact form: inline (harici cache/jQuery sorunlarını aşar) -->
    <script>
    (function () {
      function showAlert(type, text) {
        var form = document.getElementById("contactForm");
        if (!form) return;
        var box = document.getElementById("contactFormAlert");
        if (!box) {
          box = document.createElement("div");
          box.id = "contactFormAlert";
          box.setAttribute("role", "alert");
          form.insertBefore(box, form.firstChild);
        }
        box.className = "contact-form-alert " + (type === "success" ? "is-success" : "is-error");
        box.style.display = "block";
        box.textContent = text;
      }

      function getVal(id) {
        var el = document.getElementById(id);
        return el ? String(el.value || "").trim() : "";
      }

      document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("contactForm");
        if (!form || form.getAttribute("data-bound") === "1") return;
        form.setAttribute("data-bound", "1");

        form.addEventListener("submit", function (e) {
          e.preventDefault();
          e.stopPropagation();

          var name = getVal("name");
          var email = getVal("email");
          var phone = getVal("phone");
          var subject = getVal("subject");
          var message = getVal("message");
          var digits = phone.replace(/\D+/g, "");

          if (name.length < 2) return showAlert("error", "Lütfen adınızı girin.");
          if (!email || email.indexOf("@") < 1) return showAlert("error", "Geçerli bir e-posta girin.");
          if (digits.length < 10) return showAlert("error", "Geçerli bir telefon numarası girin.");
          if (subject.length < 2) return showAlert("error", "Lütfen bir konu girin.");
          if (message.length < 10) return showAlert("error", "Mesajınız çok kısa.");

          var btn = form.querySelector('button[type="submit"]');
          var original = btn ? btn.textContent : "Gönder";
          if (btn) {
            btn.disabled = true;
            btn.textContent = "Gönderiliyor...";
          }

          fetch(form.action || "contact_process.php", {
            method: "POST",
            body: new FormData(form),
            credentials: "same-origin",
            headers: { "Accept": "application/json" }
          })
            .then(function (res) { return res.text().then(function (t) { return { ok: res.ok, text: t }; }); })
            .then(function (r) {
              var data = null;
              try { data = JSON.parse(r.text); } catch (err) {}
              if (data && data.success) {
                showAlert("success", "Mesajınız başarıyla gönderildi. En kısa sürede dönüş yapacağız.");
                form.reset();
              } else {
                showAlert("error", (data && data.error) ? data.error : "Mesaj gönderilemedi.");
              }
            })
            .catch(function () {
              showAlert("error", "Bağlantı hatası. Lütfen tekrar deneyin.");
            })
            .then(function () {
              if (btn) {
                btn.disabled = false;
                btn.textContent = original;
              }
            });
        });
      });
    })();
    </script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js?v=20260814a"></script>

</body>

</html>
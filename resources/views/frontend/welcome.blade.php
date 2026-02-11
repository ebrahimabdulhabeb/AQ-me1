<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>منيو مطعمنا</title>
  <meta name="description" content>
  <meta name="keywords" content>

  <!-- Favicons -->
  <!-- <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Roboto+Slab:wght@100;200;300;400;500;600;700;800;900&family=Source+Serif+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;700&display=swap" rel="stylesheet">
  <!-- Vendor CSS Files -->
  <!-- <link href="assets/vendor/bootstrap/css/bootstrap.rtl.min.css" rel="stylesheet"> -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('frontend/assets/css/main.css') }}" rel="stylesheet">

  <style>
    /* ==== @font-face لخط Rubik المعدّل (اسم مميز لتجنب التعارض) ==== */
    @font-face {
      font-family: "RubikRiyal";
      src: url("{{ asset('frontend/assets/fonts/Rubik-Regular.otf') }}") format("opentype");
      font-weight: 400;
      font-style: normal;
      font-display: swap;
    }

    @font-face {
      font-family: "RubikRiyal";
      src: url("{{ asset('frontend/assets/fonts/Rubik-ExtraBold.otf') }}") format("opentype");
      font-weight: 800;
      font-style: normal;
      font-display: swap;
    }

    @font-face {
      font-family: "RubikRiyal";
      src: url("{{ asset('frontend/assets/fonts/Rubik-Black.otf') }}") format("opentype");
      font-weight: 900;
      font-style: normal;
      font-display: swap;
    }

    /* كلاس خاص للعناصر اللي تبغى يظهر فيها رمز الريال من الخط المعدّل */
    .riyal-font {
      font-family: "RubikRiyal", "Rubik", sans-serif;
      font-weight: 400;
      font-size: 20px;

    }

    /* طريقة بديلة: نجعل العنصر يضيف الرمز عبر pseudo-element
   - جرب واحد من السطرين content: "\E900" أو content: "\20C1"
   - استخدم الذي يظهر عندك في الخط (private-use أو unicode official) */
    .riyal-symbol::before {
      font-family: "RubikRiyal";
      /* إجبار استخدام الخط المعدّل */
      content: "\E900";
      /* <--- جرّب \E900 أولاً، إن لم يظهر جرّب \20C1 */
      speak: none;
    }
  </style>
</head>

<body class="index-page">



  <main class="main">

    <!-- Menu Section -->
<section id="menu" class="menu section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <span class="description-title">القائمة</span>
    <h2>قائمة الطعام</h2>
    <p>تشكيلة مختارة بعناية من أطباقنا المميزة المعدّة بأفضل المكونات</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      <div class="menu-filters isotope-filters mb-5" data-aos="fade-up" data-aos-delay="200">
        <ul>
          <li data-filter="*" class="filter-active">جميع الأطباق</li>
          <li data-filter=".filter-starters">المقبلات</li>
          <li data-filter=".filter-main">الأطباق الرئيسية</li>
          <li data-filter=".filter-dessert">الحلويات</li>
          <li data-filter=".filter-drinks">المشروبات</li>
        </ul>
      </div>

      <div class="menu-grid isotope-container row gy-5" data-aos="fade-up" data-aos-delay="300">

        <!-- Starter 1 -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-starters">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/samboosa.jpg') }}" alt="مقبلات" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-vegetarian"></span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">^150</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>سمبوسة عدنية بالخضار</h4>
              <p>سمبوسة محشوة بخليط خضار وتوابل محمّصة، تقدم مقرمشة مع صلصة سحاوق خفيفة.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot active"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Starter 2 (seafood badge kept) -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-starters">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/روبيان.jpg') }}" alt="مقبلات" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-seafood">مأكولات بحرية</span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">^7500</div>
              </div>
            </div>

            <div class="menu-card-content">
              <h4>روبيان مقلي بالبهار العدني</h4>
              <p>روبيان طازج متبل بالخلطة العدنية ومقلي حتى التحميص، يقدم مع سلطة طازجة وليمون.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot active"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Main 1 (featured) -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-main">
          <div class="menu-card featured">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/زربيان_دجاج.jpg') }}" alt="طبق رئيسي" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-chef">الاكثر طلب</span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">4500^</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>زربيان بالدجاج على الطريقة اليمنية</h4>
              <p>أرز متبل بخلطة بهارات خاصّة مع دجاج مطهي بعناية، يقدم مع البطاطس والزبيب لتوازن النكهة.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot active"></span>
                <span class="spice-dot active"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Dessert 1 -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-dessert">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/عريكة.jpg') }}" alt="حلوى" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-signature">مميز</span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">2500^</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>عريكة بالعسل والسمن</h4>
              <p>طبق تقليدي يمني من الدقيق مع السمن البلدي والعسل، قوام غني ونكهة منزلية دافئة.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Dessert 2 -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-dessert">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/1280x963-1_-4BuooYpKStQIbz.jpg-700.webp') }}" alt="حلوى" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-vegan"></span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">6000^</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>بنت الصحن اليمنية</h4>
              <p>حلوى تقليدية بطبقات رقيقة مدهونة بالعسل والسمن، تقدم دافئة وتناسب المشاركات العائلية.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Drink 1 -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-drinks">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/المشروبات-الساخنة-شاي-عدني-800x560.jpg') }}" alt="مشروب" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-alcoholic"></span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">500^</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>شاي عدني بالحليب والبهارات</h4>
              <p>شاي محلى بالحليب مع لمسة هيل وبهارات يمنية لطعم دافئ ومعتاد في المقاهي المحلية.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Drink 2 -->
        <div class="col-xl-4 col-lg-6 isotope-item filter-drinks">
          <div class="menu-card">
            <div class="menu-card-image">
              <img src="{{ asset('frontend/assets/img/restaurant/ليم.jpg') }}" alt="مشروب" class="img-fluid">
              <div class="dietary-badges">
                <span class="badge-fresh">طازج</span>
              </div>
              <div class="price-overlay">
                <div class="riyal-font">800^</div>
              </div>
            </div>
            <div class="menu-card-content">
              <h4>عصير ليمون بالنعناع</h4>
              <p>عصير طازج مثالي لتلطيف الجو، محضر من ليمون طازج ونعناع ومُحلى حسب الرغبة.</p>
              <div class="spice-level">
                <!-- <span class="spice-dot"></span>
                <span class="spice-dot"></span>
                <span class="spice-dot"></span> -->
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

    <!-- <div class="menu-actions" data-aos="fade-up" data-aos-delay="400">
      <div class="row align-items-center">
        <div class="col-md-8">
          <div class="seasonal-notice">
            <i class="bi bi-info-circle"></i>
            <span>تتغير قائمتنا الموسمية كل ثلاثة أشهر وقد تختلف بعض
              الأصناف حسب توفر المكونات.</span>
          </div>
        </div>
        <div class="col-md-4 text-md-end">
          <a href="#" class="menu-download-btn">
            <i class="bi bi-download"></i>
            <span>تحميل القائمة كاملة PDF</span>
          </a>
        </div>
      </div>
    </div> -->

    <!-- <div class="chef-recommendations" data-aos="fade-up" data-aos-delay="500">
      <div class="section-header">
        <h3><i class="bi bi-star-fill"></i> ترشيحات الشيف لليوم</h3>
        <p>أطباق مختارة بعناية باستخدام أجود المكونات الموسمية</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="recommendation-card">
            <div class="recommendation-image">
              <img src="assets/img/restaurant/main-9.webp" alt="ترشيح الشيف" class="img-fluid">
              <div class="chef-badge">
                <i class="bi bi-award"></i>
                <span>اختيار الشيف</span>
              </div>
            </div>
            <div class="recommendation-content">
              <div class="recommendation-header">
                <h4>مندي لحم مطهو ببطء</h4>
                <div class="recommendation-price">^34.50</div>
              </div>
              <p>لحم طري متبل بخلطة يدوية ويُطهى ببطء ليحافظ على العصارة والنكهة.</p>
              <div class="recommendation-details">
                <div class="serving-info">
                  <i class="bi bi-clock"></i>
                  <span>25 دقيقة تحضير</span>
                </div>
                <div class="dietary-info">
                  <span class="mini-badge gluten-free">خالٍ من الجلوتين</span>
                  <span class="mini-badge dairy-free">خالٍ من الألبان</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="recommendation-card">
            <div class="recommendation-image">
              <img src="assets/img/restaurant/main-8.webp" alt="ترشيح الشيف" class="img-fluid">
              <div class="chef-badge">
                <i class="bi bi-award"></i>
                <span>اختيار الشيف</span>
              </div>
            </div>
            <div class="recommendation-content">
              <div class="recommendation-header">
                <h4>صيادية سمك على الطريقة الساحلية</h4>
                <div class="recommendation-price">^39.95</div>
              </div>
              <p>أرز مطبوخ بمرق سمك غني ويُقدَّم مع سمك طازج وتتبيلة ساحلية مميزة.</p>
              <div class="recommendation-details">
                <div class="serving-info">
                  <i class="bi bi-clock"></i>
                  <span>30 دقيقة تحضير</span>
                </div>
                <div class="dietary-info">
                  <span class="mini-badge seafood">مأكولات بحرية</span>
                  <span class="mini-badge premium">فاخر</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> -->

  </div>

</section>
<!-- /Menu Section -->

  <footer id="footer" class="footer dark-background">
        <div class="footer-bottom">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="copyright">
              <p>© <span>لشركة</span> <strong class="px-1 sitename">AQ - Menu</strong> <span>جميع الحقوق محفوظة</span></p>
            </div>
          </div>
          <div class="col-lg-6">
            <!-- <div class="footer-bottom-links">
              <a href="#">Privacy Policy</a>
              <a href="#">Terms of Service</a>
              <a href="#">Cookie Policy</a>
            </div> -->
            <div class="credits">
              <!-- All the links in the footer should remain intact. -->
              <!-- You can delete the links only if you've purchased the pro version. -->
              <!-- Licensing information: https://bootstrapmade.com/license/ -->
              <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
              Designed by <a href="">ابراهيم حبيب</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  </main>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

</body>

</html>

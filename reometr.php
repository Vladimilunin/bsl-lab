<?php
require_once("includes/lang_config.php");

$page_basename = basename($_SERVER['PHP_SELF']);
$page_key = str_replace('.php', '', $page_basename);
$meta_title_key = 'meta_title_' . $page_key;
$meta_desc_key = 'meta_desc_' . $page_key;

$base_url = "https://bsl-lab.ru/";
$current_page_path = $page_basename;
$canonical_url = $base_url . $current_page_path . '?lang=' . $current_lang;
?>
<!doctype html>
<html lang="<?= $current_lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= t($meta_title_key) ?></title>
  <meta name="description" content="<?= t($meta_desc_key) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>" />

  <!-- Open Graph -->
  <meta property="og:type" content="product">
  <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
  <meta property="og:title" content="<?= t($meta_title_key) ?>">
  <meta property="og:description" content="<?= t($meta_desc_key) ?>">
  <meta property="og:image" content="<?= $base_url ?>images/banner/reometr2.png">
  <meta property="og:site_name" content="BSL-LAB">

  <?php
  foreach ($available_langs as $lang_code_href) {
      echo '<link rel="alternate" hreflang="' . $lang_code_href . '" href="' . $base_url . $current_page_path . '?lang=' . $lang_code_href . '" />' . "\n  ";
  }
  echo '<link rel="alternate" hreflang="x-default" href="' . $base_url . $current_page_path . '?lang=' . $default_lang . '" />' . "\n";
  ?>

  <?php include("includes/favicon.php") ?>

  <!-- Structured Data (Schema.org) -->
  <?php include("includes/schema_org.php") ?>

  <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="plugins/animate-css/animate.css">
  <link rel="stylesheet" href="plugins/themify/css/themify-icons.css">
  <link rel="stylesheet" href="plugins/aos/aos.css">
  <link rel="stylesheet" href="plugins/venobox/venobox.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.0/swiper-bundle.min.css">
  <link rel="stylesheet" href="css/style.css?ver=4">
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-banner-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12 col-12 ">
                <div class="page-banner-content text-center">
                    <h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('reometer_banner_title') ?></h1>
                    <h2><?= t('reometer_banner_subtitle') ?></h2>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="reometr-image-block">
                    <img src="images/banner/reometr2.png" alt="<?= t('reometer_image_alt') ?>" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="reometr-description-block reometr-text-enhanced mt-4 mt-md-0">
                    <p class="lead mb-3"><?= t('reometer_desc_lead') ?></p>
                    <p class="mb-2"><strong><?= t('reometer_desc_methods_intro') ?></strong></p>
                    <ul class="list-unstyled check-list-inline mb-3">
                        <li><i class="ti-check text-color mr-2"></i><?= t('reometer_desc_iso') ?></li>
                        <li><i class="ti-check text-color mr-2"></i><?= t('reometer_desc_api39') ?></li>
                        <li><i class="ti-check text-color mr-2"></i><?= t('reometer_desc_api13b2') ?></li>
                    </ul>
                    <p class="mb-3"><strong><?= t('reometer_desc_grsi') ?></strong></p>
                    <p class="mb-3"><strong><?= t('reometer_desc_analogs_intro') ?></strong> <?= t('reometer_desc_analogs_list') ?></p>
                    <p class="mb-0"><?= t('reometer_desc_footer') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("includes/specifications.php") ?>

<section class="section blog-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-12">
                <div class="section-heading text-center">
                    <span class="section-subtitle"><?= t('reometer_tests_subtitle') ?></span>
                    <h2 class="text-lg mt-4"><?= t('reometer_tests_title') ?></h2>
                </div>
            </div>
            <div class="col-12">
                <div class="swiper testsSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="test-slide-image-wrapper">
                                <img src="images/tests/photo-test_bsl-r1_1.webp" alt="<?= t('reometer_tests_title') ?> 1" class="img-fluid test-slide-image">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="test-slide-image-wrapper">
                                <img src="images/tests/photo-test_bsl-r1_2.webp" alt="<?= t('reometer_tests_title') ?> 2" class="img-fluid test-slide-image">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="test-slide-image-wrapper">
                                <img src="images/tests/photo-test_bsl-r1_4.webp" alt="<?= t('reometer_tests_title') ?> 3" class="img-fluid test-slide-image">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="test-slide-image-wrapper">
                                <img src="images/tests/photo-test_bsl-r1_23.webp" alt="<?= t('reometer_tests_title') ?> 4" class="img-fluid test-slide-image">
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="test-slide-image-wrapper">
                                <img src="images/tests/photo-test_bsl-r1_5.webp" alt="<?= t('reometer_tests_title') ?> 5" class="img-fluid test-slide-image">
                            </div>
                        </div>
                    </div>
                    <!-- <div class="swiper-pagination testsSwiper-pagination"></div> -->
                    <!-- <div class="swiper-button-next testsSwiper-button-next"></div> -->
                    <!-- <div class="swiper-button-prev testsSwiper-button-prev"></div> -->
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-grey">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="section-heading text-center mb-5">
                    <span class="section-subtitle"><?= t('reometer_advantages_section_subtitle') ?></span>
                    <h2 class="text-lg mt-4"><?= t('reometer_advantages_section_title') ?></h2>
                </div>
                <ul class="list-unstyled check-list mb-4">
                    <li><i class="ti-check text-color mr-2"></i><?= t('reometer_advantage_1') ?></li>
                    <li><i class="ti-check text-color mr-2"></i><?= t('reometer_advantage_2') ?></li>
                    <li><i class="ti-check text-color mr-2"></i><?= t('reometer_advantage_3') ?></li>
                    <li><i class="ti-check text-color mr-2"></i><?= t('reometer_advantage_4') ?></li>
                    <li><i class="ti-check text-color mr-2"></i><?= t('reometer_advantage_5') ?></li>
                </ul>
                <p class="text-center"><?= t('reometer_advantages_conclusion') ?></p>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php") ?>

</body>
</html>
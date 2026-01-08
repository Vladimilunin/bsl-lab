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
      <meta property="og:type" content="website">
      <meta property="og:url" content="<?= htmlspecialchars($canonical_url) ?>">
      <meta property="og:title" content="<?= t($meta_title_key) ?>">
      <meta property="og:description" content="<?= t($meta_desc_key) ?>">
      <meta property="og:image" content="<?= $base_url ?>images/banner/image_for-video.webp">
      <meta property="og:site_name" content="BSL-LAB">
    
      <?php
      foreach ($available_langs as $lang_code_href) {        echo '<link rel="alternate" hreflang="' . $lang_code_href . '" href="' . $base_url . $current_page_path . '?lang=' . $lang_code_href . '" />' . "\n  ";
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
                    <h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('about_banner_title') ?></h1>
                    <p><?= t('about_banner_subtitle') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section video-section-about">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="video-section mt-3 mb-5" data-aos="fade-up">
                    <img src="images/banner/image_for-video.webp" alt="<?= t('about_video_alt') ?>" class="img-fluid w-100 rounded">
                    <a href="https://www.youtube.com/watch?v=54eBhRzITT4" class="video-play promo-video videobox" data-vbtype="video">
                        <i class="ti-control-play text-black"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section services">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="section-heading text-center">
                    <span class="section-subtitle"><?= t('section_services_subtitle') ?></span>
                    <h2 class="mt-4 text-lg"><?= t('section_services_title') ?></h2> <!-- t() внутри H2 -->
                </div>
            </div>
        </div>
        <?php include("includes/services.php") ?>
    </div>
</section>

<?php include("includes/manufacture.php") ?>
<?php include("includes/reviews.php") ?>
<?php include("includes/footer.php") // footer.php содержит все основные JS и глобальные переменные ?>

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

</body>
</html>
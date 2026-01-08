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
  <meta property="og:image" content="<?= $base_url ?>images/logo.svg">
  <meta property="og:site_name" content="BSL-LAB">

  <?php
  foreach ($available_langs as $lang_code_href) {
      echo '<link rel="alternate" hreflang="' . $lang_code_href . '" href="' . $base_url . $current_page_path . '?lang=' . $lang_code_href . '" />' . "\n  ";
  }
  echo '<link rel="alternate" hreflang="x-default" href="' . $base_url . $current_page_path . '?lang=' . $default_lang . '" />' . "\n";
  ?>

  <?php include("includes/favicon.php") ?>
  <?php include("includes/schema_org.php") ?>

  <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="plugins/animate-css/animate.css">
  <link rel="stylesheet" href="plugins/themify/css/themify-icons.css">
  <link rel="stylesheet" href="plugins/aos/aos.css">
  <link rel="stylesheet" href="css/style.css?ver=5">
  
  <style>
      /* Стили для видео (адаптация под вертикальные видео 9:16) */
      .video-wrapper {
          display: flex;
          justify-content: center;
          background: #f8f9fa;
          padding: 10px; /* Уменьшил отступы до минимума */
          border-radius: 8px;
      }
      /* .video-container удален, так как используется inline-style в HTML */
      
      .video-card {
          transition: transform 0.3s ease;
          height: 100%;
          display: flex;
          flex-direction: column;
      }
      /* Отключаем hover эффект на мобильных, чтобы не было "залипания" и смещения */
      @media (min-width: 768px) {
          .video-card:hover {
              transform: translateY(-5px);
          }
      }
      .video-info {
          padding-top: 0;
          padding-bottom: 4px;
          flex-grow: 0;
      }

      /* Выравнивание видео на десктопе */
      @media (min-width: 768px) {
          .video-info {
              min-height: 170px;
              display: flex;
              flex-direction: column;
              justify-content: flex-end;
          }
      }

      /* Мобильная адаптация */
      @media (max-width: 767.98px) {
          .video-card {
              display: block;
              transform: none !important;
              margin-bottom: 30px;
              position: relative;
              z-index: 1;
          }
          
          .video-wrapper {
              padding: 0;
              background: transparent;
              border-radius: 0;
              box-shadow: none;
              display: flex;
              justify-content: center;
              margin-bottom: 10px;
          }

          .video-container iframe {
              width: 100%;
              height: 100%;
              border: 0;
              display: block;
              position: relative;
              z-index: 10;
          }

          .col-lg-3 {
              margin-bottom: 2rem !important;
          }

          .video-info {
              text-align: center;
              margin-bottom: 10px;
          }
      }
      
      /* Скрываем боковую панель соцсетей, чтобы не перекрывала видео */
      .social {
          display: none !important;
      }
  </style>
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-banner-area page-banner-area-compact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12 col-12 ">
                <div class="page-banner-content text-center">
                    <h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('videos_banner_title') ?></h1>
                    <p><?= t('videos_banner_subtitle') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section pt-3">
    <div class="container">
        <div class="row">
            
            <!-- Видео 1: Разборка -->
            <div class="col-lg-3 col-md-6 mb-4"> 
                <div class="video-card">
                    <div class="video-info pb-2 pt-0 text-left text-md-center"> 
                        <h5 class="mb-1"><?= t('video_2_title') ?></h5>
                        <p class="text-muted small mb-1"><?= t('video_2_desc') ?></p>
                    </div>
                    <div class="video-wrapper">
                        <div style="position: relative; padding-top: 177.78%; width: 100%">
                             <iframe src="https://kinescope.io/embed/s4LDqjmRFMgEUSA7V5UZLv" allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock;" frameborder="0" allowfullscreen style="position: absolute; width: 100%; height: 100%; top: 0; left: 0;" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Видео 2: Сборка -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="video-card">
                    <div class="video-info pb-2 pt-0 text-left text-md-center">
                        <h5 class="mb-1"><?= t('video_1_title') ?></h5>
                        <p class="text-muted small mb-1"><?= t('video_1_desc') ?></p>
                    </div>
                    <div class="video-wrapper">
                        <div style="position: relative; padding-top: 177.78%; width: 100%">
                             <iframe src="https://kinescope.io/embed/gZUsNzA4cosqRFiGoV2zUz" allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock;" frameborder="0" allowfullscreen style="position: absolute; width: 100%; height: 100%; top: 0; left: 0;" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Видео 3: Замена подшипников -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="video-card">
                    <div class="video-info pb-2 pt-0 text-left text-md-center">
                        <h5 class="mb-1"><?= t('video_3_title') ?></h5>
                        <p class="text-muted small mb-1"><?= t('video_3_desc') ?></p>
                    </div>
                    <div class="video-wrapper">
                        <div style="position: relative; padding-top: 177.78%; width: 100%">
                             <iframe src="https://kinescope.io/embed/2nLRtE6DKwT97Cetg3GsTu" allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock;" frameborder="0" allowfullscreen style="position: absolute; width: 100%; height: 100%; top: 0; left: 0;" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Видео 4: Замена ремня -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="video-card">
                    <div class="video-info pb-2 pt-0 text-left text-md-center">
                        <h5 class="mb-1"><?= t('video_4_title') ?></h5>
                        <p class="text-muted small mb-1"><?= t('video_4_desc') ?></p>
                    </div>
                    <div class="video-wrapper">
                        <div style="position: relative; padding-top: 177.78%; width: 100%">
                             <iframe src="https://kinescope.io/embed/9PekedHM3jjNKQ9TLTHWg4" allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock;" frameborder="0" allowfullscreen style="position: absolute; width: 100%; height: 100%; top: 0; left: 0;" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include("includes/footer.php") ?>

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

</body>
</html>
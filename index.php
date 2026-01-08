<?php
require_once("includes/lang_config.php");

$page_basename = basename($_SERVER['PHP_SELF']);
$page_key = str_replace('.php', '', $page_basename);
if ($page_key == 'index' || empty($page_key)) {
    $page_meta_key_suffix = 'index';
} else {
    $page_meta_key_suffix = $page_key;
}
$meta_title_key = 'meta_title_' . $page_meta_key_suffix;
$meta_desc_key = 'meta_desc_' . $page_meta_key_suffix;

$base_url = "https://bsl-lab.ru/";
$current_page_path = $page_basename;
$canonical_url = $base_url . $current_page_path . '?lang=' . $current_lang; // <-- Added logic
?>
<!doctype html>
<html lang="<?= $current_lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= t($meta_title_key) ?></title>
  <meta name="description" content="<?= t($meta_desc_key) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonical_url) ?>" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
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
  <link rel="stylesheet" href="css/style.css?ver=4"> <!-- Increment version for cache busting -->
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="banner py-7">
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-6 col-lg-7 align-self-center text-center text-lg-left">
                <div class="swiper mainSwiper pt-5">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <h1><?= t('index_banner_title_1') ?></h1>
                            <p><?= t('index_banner_subtitle_1') ?></p>
                            <p class="h5 font-weight-bold text-color mb-3"><?= t('index_banner_grp_highlight') ?></p>
                            <span><?= t('index_banner_analogs_intro') ?></span>
                            <ul>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_analog_1') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_analog_2') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_analog_3') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_analog_4') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_analog_5') ?></li>
                            </ul>
                        </div>
                        <div class="swiper-slide">
                            <h2><?= t('index_banner_title_2') ?></h2>
                            <p><?= t('index_banner_subtitle_2') ?></p>
                            <ul>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_1') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_2') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_3') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_4') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_5') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_service_6') ?></li>
                            </ul>
                        </div>
                        <div class="swiper-slide">
                            <h2><?= t('index_banner_title_3') ?></h2>
                            <p><?= t('index_banner_subtitle_3') ?></p>
                            <ul>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_sp_analog_1') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_sp_analog_2') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_sp_analog_3') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_sp_analog_4') ?></li>
                                <li><i class="ti-check mr-3"></i><?= t('index_banner_sp_analog_5') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-6">
                <div class="banner-img">
                    <img src="images/banner/reometr2.png" alt="<?= t('navbar_rheometer_bsl_r1') ?>" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="feature">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="feature-item p-5 mb-4 mb-lg-0">
                    <i class="ti-ruler-pencil text-lg text-color"></i>
                    <h4 class="mt-3 pb-4"><?= t('index_feature_1_title') ?></h4>
                    <p><?= t('index_feature_1_text') ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-item p-5 mb-4 mb-lg-0">
                    <i class="ti-settings text-lg text-color"></i>
                    <h4 class="mt-3 pb-4"><?= t('index_feature_2_title') ?></h4>
                    <p><?= t('index_feature_2_text') ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-item p-5 mb-4 mb-lg-0">
                    <i class="ti-layers text-lg text-color"></i>
                    <h4 class="mt-3 pb-4"><?= t('index_feature_3_title') ?></h4>
                    <p><?= t('index_feature_3_text') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section blog-home">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-7 col-md-12">
               <div class="section-heading text-center">
               		<span class="section-subtitle"><?= t('index_popular_subtitle') ?></span>
	                <h2 class="text-lg mt-4"><?= t('index_popular_title') ?></h2>
               </div>
            </div>
		</div>
		<div class="row">
		    <div class="col-12">
		        <div class="swiper prodSwiper">
		            <div class="swiper-wrapper">
		                <!-- Слайд 1 (Блок пружин) -->
		                <div class="swiper-slide">
		                    <div class="blog-item card mb-4 mb-lg-0">
		                        <img src="images/repairs/bsl-r1/zap_r1_block-prugin-f2_500x500px.webp" alt="<?= t('index_popular_item1_name') ?>" class="img-fluid">
		                        <div class="blog-item-content">
		                            <div class="blog-meta">
		                                <i class="ti-bookmark mr-2"></i><?= t('index_popular_item1_cat') ?>
		                            </div>
		                            <h4 class="mt-3 mb-4"><?= t('index_popular_item1_name') ?></h4>
		                            <p><?= t('index_popular_item1_desc') ?></p>
		                        </div>
		                        <div class="card-footer d-flex justify-content-between">
		                            <span><?= t('index_popular_item1_pn') ?></span>
		                            <a href="repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('index_popular_item_catalog_link') ?> <i class="ti-arrow-right ml-2"></i></a>
		                        </div>
		                    </div>
		                </div>
		                <!-- Слайд 2 (Набор инструментов) -->
		                <div class="swiper-slide">
		                    <div class="blog-item card repair-tools mb-4 mb-lg-0">
		                        <img src="images/tools/zap_r1_tool-unit-1_500x500px.webp" alt="<?= t('index_popular_item2_name') ?>" class="img-fluid">
		                        <div class="blog-item-content ">
		                            <div class="blog-meta">
		                                <i class="ti-bookmark mr-2"></i><?= t('index_popular_item2_cat') ?>
		                            </div>
		                            <h4 class="mt-3 mb-4"><?= t('index_popular_item2_name') ?></h4>
		                            <p><?= t('index_popular_item2_desc') ?></p>
		                        </div>
		                        <div class="card-footer d-flex justify-content-between">
		                            <span><?= t('index_popular_item2_pn') ?></span>
		                            <a href="tools<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('index_popular_item_catalog_link') ?> <i class="ti-arrow-right ml-2"></i></a>
		                        </div>
		                    </div>
		                </div>
		                <!-- Слайд 3 (BOB B5) -->
		                <div class="swiper-slide">
		                     <div class="blog-item card mb-4 mb-lg-0">
		                        <img src="images/repairs/bsl-r1/zap_r1_bob-b5_500x500px.webp" alt="<?= t('index_popular_item3_name') ?>" class="img-fluid">
		                        <div class="blog-item-content ">
		                            <div class="blog-meta">
		                                <i class="ti-bookmark mr-2"></i><?= t('index_popular_item3_cat') ?>
		                            </div>
		                            <h4 class="mt-3 mb-4"><?= t('index_popular_item3_name') ?></h4>
		                            <p><?= t('index_popular_item3_desc') ?></p>
		                        </div>
		                        <div class="card-footer d-flex justify-content-between">
		                            <span><?= t('index_popular_item3_pn') ?></span>
		                            <a href="repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('index_popular_item_catalog_link') ?> <i class="ti-arrow-right ml-2"></i></a>
		                        </div>
		                    </div>
		                </div>
		                <!-- Слайд 4 (Энкодер) -->
		                <div class="swiper-slide">
		                    <div class="blog-item card mb-4 mb-lg-0">
		                        <img src="images/repairs/bsl-r1/zap_r1_enkoder_500x500px.webp" alt="<?= t('index_popular_item4_name') ?>" class="img-fluid">
		                        <div class="blog-item-content ">
		                            <div class="blog-meta">
		                                <i class="ti-bookmark mr-2"></i><?= t('index_popular_item4_cat') ?>
		                            </div>
		                            <h4 class="mt-3 mb-4"><?= t('index_popular_item4_name') ?></h4>
		                            <p><?= t('index_popular_item4_desc') ?></p>
		                        </div>
		                        <div class="card-footer d-flex justify-content-between">
		                            <span><?= t('index_popular_item4_pn') ?></span>
		                            <a href="repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('index_popular_item_catalog_link') ?> <i class="ti-arrow-right ml-2"></i></a>
		                        </div>
		                    </div>
		                </div>
		                <!-- Слайд 5 (Измерительный узел) -->
		                <div class="swiper-slide">
		                     <div class="blog-item card mb-4 mb-lg-0">
		                        <img src="images/repairs/bsl-r1/zap_r1_izmer-usel-unit_500x500px.webp" alt="<?= t('index_popular_item5_name') ?>" class="img-fluid">
		                        <div class="blog-item-content ">
		                            <div class="blog-meta">
		                                <i class="ti-bookmark mr-2"></i><?= t('index_popular_item5_cat') ?>
		                            </div>
		                            <h4 class="mt-3 mb-4"><?= t('index_popular_item5_name') ?></h4>
		                            <p><?= t('index_popular_item5_desc') ?></p>
		                        </div>
		                        <div class="card-footer d-flex justify-content-between">
		                            <span><?= t('index_popular_item5_pn') ?></span>
		                            <a href="repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('index_popular_item_catalog_link') ?> <i class="ti-arrow-right ml-2"></i></a>
		                        </div>
		                    </div>
		                </div>
		            </div>
		            <!-- Если нужны кнопки навигации или пагинация для этого слайдера, их нужно добавить сюда -->
		            <!-- <div class="swiper-pagination"></div> -->
		            <!-- <div class="swiper-button-next"></div> -->
		            <!-- <div class="swiper-button-prev"></div> -->
		        </div>
		    </div>
		</div>
	</div>
</section>

<?php /* include("includes/specifications.php") */ ?>
<?php /* include("includes/advantages.php") */ ?>

<section class="section services">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="section-heading text-center">
                    <span class="section-subtitle"><?= t('section_services_subtitle') ?></span>
                    <h2 class="mt-4 text-lg"><?= t('section_services_title') ?></h2> <!-- убедитесь, что t() внутри H2 -->
                </div>
            </div>
        </div>
        <?php include("includes/services.php") ?>
    </div>
</section>

<?php include("includes/reviews.php") ?>
<?php include("includes/feedback.php") ?>
<?php include("includes/footer.php") // footer.php содержит window.siteTranslations и основные JS ?>

<a class="scroll-to-top js-scroll-trigger" href="#top-header">
    <i class="ti-angle-up"></i>
</a>

<!-- JS плагины уже подключаются в footer.php -->

</body>
</html>
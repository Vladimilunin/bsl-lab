<?php
require_once("includes/lang_config.php");

$page_basename = basename($_SERVER['PHP_SELF']);
$page_key = str_replace('.php', '', $page_basename); // $page_key будет 'repairs'
$meta_title_key = 'meta_title_' . $page_key;
$meta_desc_key = 'meta_desc_' . $page_key;

$base_url = "https://bsl-lab.ru/"; // Ваш базовый URL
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

  <!-- Structured Data (Schema.org) -->
  <?php include("includes/schema_org.php") ?>

  <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="plugins/animate-css/animate.css">
  <link rel="stylesheet" href="plugins/themify/css/themify-icons.css">
  <link rel="stylesheet" href="plugins/aos/aos.css">
  <link rel="stylesheet" href="css/style.css?ver=5"> <!-- Увеличил версию CSS -->
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-banner-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12 col-12 ">
                <div class="page-banner-content text-center">
                    <h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('repairs_banner_title') ?></h1>
                    <p><?= t('repairs_banner_subtitle') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5 mb-5">
    <div class="container">
      <ul class="event_filter">
        <li><a href="#!" class="is_active" data-filter="*"><?= t('repairs_filter_all') ?></a></li>
        <li><a class="medium" href="#!" data-filter=".bsl"><?= t('repairs_filter_bsl') ?></a></li>
        <li><a href="#!" data-filter=".chandler"><?= t('repairs_filter_chandler') ?></a></li>
        <!-- <li><a href="#!" data-filter=".brookfield"><?= t('repairs_filter_brookfield') ?></a></li> -->
      </ul>
      <div class="row event_box">
        <!-- BSL R1 Parts -->
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_block-prugin-f2_500x500px.webp" alt="<?= t('repairs_item_bsl_f2_springs_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_f2_springs_name') ?></h4>
                    <p><?= t('repairs_item_bsl_f2_springs_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_f2_springs_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_bob-b5_500x500px.webp" alt="<?= t('repairs_item_bsl_bob_b5_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_bob_b5_name') ?></h4>
                    <p><?= t('repairs_item_bsl_bob_b5_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_bob_b5_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_enkoder_500x500px.webp" alt="<?= t('repairs_item_bsl_encoder_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_encoder_name') ?></h4>
                    <p><?= t('repairs_item_bsl_encoder_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_encoder_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_izmer-usel-unit_500x500px.webp" alt="<?= t('repairs_item_bsl_meas_unit_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_meas_unit_name') ?></h4>
                    <p><?= t('repairs_item_bsl_meas_unit_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_meas_unit_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
         <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_kolba-unit_500x500px.webp" alt="<?= t('repairs_item_bsl_flask_assy_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_flask_assy_name') ?></h4>
                    <p><?= t('repairs_item_bsl_flask_assy_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_flask_assy_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_konus-utivorta_500x500px.webp" alt="<?= t('repairs_item_bsl_whitworth_cone_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_whitworth_cone_name') ?></h4>
                    <p><?= t('repairs_item_bsl_whitworth_cone_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_whitworth_cone_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_mangeta-seporatora-r1_500x500px.webp" alt="<?= t('repairs_item_bsl_separator_cuff_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_separator_cuff_name') ?></h4>
                    <p><?= t('repairs_item_bsl_separator_cuff_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_separator_cuff_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_osy_500x500px.webp" alt="<?= t('repairs_item_bsl_axis_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_axis_name') ?></h4>
                    <p><?= t('repairs_item_bsl_axis_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_axis_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_perevodnik_500x500px.webp" alt="<?= t('repairs_item_bsl_adapter_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_adapter_name') ?></h4>
                    <p><?= t('repairs_item_bsl_adapter_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_adapter_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_ring_500x500px.webp" alt="<?= t('repairs_item_bsl_ring_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_ring_name') ?></h4>
                    <p><?= t('repairs_item_bsl_ring_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_ring_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 bsl">
            <div class="blog-item card mb-4">
                <img src="images/repairs/bsl-r1/zap_r1_thermopara-v-sbore_500x500px.webp" alt="<?= t('repairs_item_bsl_thermocouple_assy_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_bsl_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_bsl_thermocouple_assy_name') ?></h4>
                    <p><?= t('repairs_item_bsl_thermocouple_assy_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_bsl_thermocouple_assy_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>

        <!-- Chandler 5550 Parts -->
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 chandler">
            <div class="blog-item card mb-4">
                <img src="images/repairs/chandler-5550/zap_chandl_block-prugin-F440_500x500px.webp" alt="<?= t('repairs_item_chandler_f440_springs_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_chandler_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_chandler_f440_springs_name') ?></h4>
                    <p><?= t('repairs_item_chandler_f440_springs_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_chandler_f440_springs_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 chandler">
            <div class="blog-item card mb-4">
                <img src="images/repairs/chandler-5550/zap_chandl_mangety_500x500px.webp" alt="<?= t('repairs_item_chandler_cuffs_name') ?>" class="img-fluid">
                <div class="blog-item-content ">
                    <div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('repairs_item_chandler_cat') ?></div>
                    <h4 class="mt-3 mb-4"><?= t('repairs_item_chandler_cuffs_name') ?></h4>
                    <p><?= t('repairs_item_chandler_cuffs_desc') ?></p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <span><?= t('repairs_item_chandler_cuffs_pn') ?></span>
                    <a href="contact.php<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div> <!-- end .event_box -->
  </section>

<section class="section services">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="section-heading text-center">
                    <span class="section-subtitle"><?= t('section_services_subtitle') ?></span>
                    <h2 class="mt-4 text-lg"><?= t('section_services_title') ?></h2> <!-- вызов функции t() внутри H2 -->
                </div>
            </div>
        </div>
        <?php include("includes/services.php") ?>
    </div>
</section>

<?php include("includes/feedback.php") ?>
<?php include("includes/footer.php") ?>

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

</body>
</html>
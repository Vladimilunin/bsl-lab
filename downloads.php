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

  <!-- Structured Data (Schema.org) -->
  <?php include("includes/schema_org.php") ?>

  <link rel="stylesheet" href="/plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="/plugins/animate-css/animate.css">
  <link rel="stylesheet" href="/plugins/themify/css/themify-icons.css">
  <link rel="stylesheet" href="/plugins/aos/aos.css">
  <link rel="stylesheet" href="/css/style.css?ver=4">
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-banner-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12 col-12 ">
                <div class="page-banner-content text-center">
                    <h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('downloads_banner_title') ?></h1>
                    <p><?= t('downloads_banner_subtitle') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section contact">
    <div class="container">
        <ul class="event_filter">
            <li><a href="#!" class="is_active" data-filter="*"><?= t('downloads_filter_all') ?></a></li>
            <li><a href="#!" data-filter=".file_1"><?= t('downloads_filter_method') ?></a></li>
            <li><a href="#!" data-filter=".file_2"><?= t('downloads_filter_type_desc') ?></a></li>
            <br>
            <li><a href="#!" data-filter=".file_3"><?= t('downloads_filter_software') ?></a></li>
            <li><a href="#!" data-filter=".file_4"><?= t('downloads_filter_manual') ?></a></li>
        </ul>
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="row event_box">
                    <div class="col-12 justify-content-start event_outer file_1">
                        <a href="/files/metody-proverki-2024-mp91280-24.pdf" class="download" download><span><?= t('downloads_download_btn') ?></span><span><?= t('downloads_pdf_format') ?></span></a>
                        <span><?= t('downloads_file1_desc') ?></span>
                    </div>
                    <div class="col-12 justify-content-start event_outer file_2">
                        <a href="/files/opisanie-tipa-2024-91280-24.pdf" class="download" download><span><?= t('downloads_download_btn') ?></span><span><?= t('downloads_pdf_format') ?></span></a>
                        <span><?= t('downloads_file2_desc') ?></span>
                    </div>
                    <div class="col-12 justify-content-start event_outer file_3">
                        <a href="/files/Rheo BSL.exe" class="download" download><span><?= t('downloads_download_btn') ?></span><span><?= t('downloads_exe_format') ?></span></a>
                        <span><?= t('downloads_file3_desc') ?></span>
                    </div>
                    <div class="col-12 justify-content-start event_outer file_3">
                        <a href="/files/Rheo BSL V3b.exe" class="download" download><span><?= t('downloads_download_btn') ?></span><span><?= t('downloads_exe_format') ?></span></a>
                        <span><?= t('downloads_file4_desc') ?></span>
                    </div>
                    <div class="col-12 justify-content-start event_outer file_4">
                        <a href="/files/rukovodstvo-BSL-R1.pdf" class="download" download><span><?= t('downloads_download_btn') ?></span><span><?= t('downloads_pdf_format') ?></span></a>
                        <span><?= t('downloads_file5_desc') ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="contact-info-block text-center mb-4 mt-5 mt-lg-0">
                    <i class="ti-headphone-alt"></i>
                    <small><?= t('contact_sales_dept') ?></small><br>
                    <a href="tel:+79828801096" class="text-black font-weight-bold">+7 982 880 1096</a><br>
                    <small><?= t('contact_tech_support') ?></small><br>
                    <a href="tel:+79828801822" class="text-black font-weight-bold">+7 982 880 1822</a>
                </div>
                <div class="contact-info-block text-center">
                    <i class="ti-email"></i>
                    <p class="mb-0"><?= t('contact_email_label') ?></p>
                    <h4><?= t('contact_email_address') ?></h4>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Карта на странице загрузок, если она нужна. Можно использовать тот же код, что и для contact.php -->
<!-- <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A07443a1c1b02b399ac43be49f1c66c5bd547c6f1dc56ee983d780fb5e20cad88&width=100%25&height=400&lang=<?= $current_lang ?>&scroll=true"></script> -->

<?php include("includes/footer.php") ?>

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

<!-- Дублирующие подключения JS удалены, так как они теперь подключаются в footer.php -->
<!-- Isotope инициализируется в theme.js, который тоже подключен в footer.php -->

</body>
</html>
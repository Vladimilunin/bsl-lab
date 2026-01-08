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

	<link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="plugins/animate-css/animate.css">
	<link rel="stylesheet" href="plugins/themify/css/themify-icons.css">
	<link rel="stylesheet" href="plugins/aos/aos.css">
	<link rel="stylesheet" href="css/style.css?ver=4">
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-banner-area">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-9 col-md-12 col-12 ">
				<div class="page-banner-content text-center">
					<h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('contact_banner_title') ?></h1>
					<p><?= t('contact_banner_subtitle') ?></p>
					<a target="_blank" href="https://t.me/Bsl_lab" class="mr-2">
						<img width="30px" src="images/social/telegram.svg" class="img-fluid rounded-top" alt="Telegram"/>
					</a>
					<a target="_blank" href="https://wa.me/+79828801096">
						<img width="30px" src="images/social/whatsapp.svg" class="img-fluid rounded-top" alt="WhatsApp"/>
					</a>
				</div>
			</div>
		</div>
		<div class="row justify-content-center mt-5">
			<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
				<div class="contact-info-block text-center h-100">
					<i class="ti-headphone-alt"></i>
					<small><?= t('contact_sales_dept') ?></small><br>
					<a href="tel:+79828801096" class="text-black font-weight-bold">+7 982 880 1096</a><br>
					<div class="mt-2"></div>
					<small><?= t('contact_tech_support') ?></small><br>
					<a href="tel:+79828801822" class="text-black font-weight-bold">+7 982 880 1822</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="contact-info-block text-center h-100">
					<i class="ti-email"></i>
					<p class="mb-0"><?= t('contact_email_label') ?></p>
					<h4><?= t('contact_email_address') ?></h4>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Карта остается как есть, т.к. встраивается через JS от Яндекса и обычно берет язык из настроек виджета или браузера -->
<script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Afa0603dc14ec8746b403ebef79dae9a1d363003542be0a190d5870612c631818&width=100%25&height=400&lang=<?= $current_lang ?>&scroll=true"></script>

<?php include("includes/footer.php") // footer.php содержит все основные JS и глобальные переменные ?>

<!-- Удалены дублирующиеся подключения JS (contact.js и theme.js), теперь они в footer.php -->

<a class="scroll-to-top js-scroll-trigger" href="#top-header"><i class="ti-angle-up"></i></a>

</body>
</html>
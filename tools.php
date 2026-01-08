<?php
require_once("includes/lang_config.php");

$page_basename = basename($_SERVER['PHP_SELF']);
$page_key      = str_replace('.php', '', $page_basename);
$meta_title_key = 'meta_title_' . $page_key;
$meta_desc_key  = 'meta_desc_' . $page_key;

$base_url         = "https://bsl-lab.ru/";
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

    <!-- Add hreflang links -->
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
					<h1 class="display-4 font-weight-bold mt-4 mb-3"><?= t('tools_banner_title') ?></h1>
					<p><?= t('tools_banner_subtitle') ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section blog-wrap">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="row">
					<div class="col-lg-4 col-md-6 mb-5">
						<div class="blog-item card repair-tools mb-4 mb-lg-0">
							<img src="images/tools/zap_r1_tool-unit-1_500x500px.webp" alt="<?= t('tools_item_set_name') ?>" class="img-fluid">
							<div class="blog-item-content ">
								<div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('tools_item_cat') ?></div>
								<h4 class="mt-3 mb-4"><?= t('tools_item_set_name') ?></h4>
								<p><?= t('tools_item_set_desc') ?></p>
							</div>
							<div class="card-footer d-flex justify-content-between">
								<span><?= t('tools_item_set_pn') ?></span>
								<a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-5">
						<div class="blog-item card mb-4 mb-lg-0">
							<img src="images/tools/zap_r1_tool-1_500x500px.webp" alt="<?= t('tools_item_tool1_name') ?>" class="img-fluid">
							<div class="blog-item-content ">
								<div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('tools_item_cat') ?></div>
								<h4 class="mt-3 mb-4"><?= t('tools_item_tool1_name') ?></h4>
								<p><?= t('tools_item_tool1_desc') ?></p>
							</div>
							<div class="card-footer d-flex justify-content-between">
								<span><?= t('tools_item_tool1_pn') ?></span>
								<a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-5">
						<div class="blog-item card mb-4 mb-lg-0">
							<img src="images/tools/zap_r1_tool-2_500x500px.webp" alt="<?= t('tools_item_tool2_name') ?>" class="img-fluid">
							<div class="blog-item-content ">
								<div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('tools_item_cat') ?></div>
								<h4 class="mt-3 mb-4"><?= t('tools_item_tool2_name') ?></h4>
								<p><?= t('tools_item_tool2_desc') ?></p>
							</div>
							<div class="card-footer d-flex justify-content-between">
								<span><?= t('tools_item_tool2_pn') ?></span>
								<a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-5">
						<div class="blog-item card mb-4 mb-lg-0">
							<img src="images/tools/zap_r1_prostavka_500x500px.webp" alt="<?= t('tools_item_spacer_name') ?>" class="img-fluid">
							<div class="blog-item-content ">
								<div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('tools_item_cat') ?></div>
								<h4 class="mt-3 mb-4"><?= t('tools_item_spacer_name') ?></h4>
								<p><?= t('tools_item_spacer_desc') ?></p>
							</div>
							<div class="card-footer d-flex justify-content-between">
								<span><?= t('tools_item_spacer_pn') ?></span>
								<a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-5">
						<div class="blog-item card mb-4 mb-lg-0">
							<img src="images/tools/zap_r1_key-1_500x500px.webp" alt="<?= t('tools_item_key1_name') ?>" class="img-fluid">
							<div class="blog-item-content ">
								<div class="blog-meta mb-4"><i class="ti-bookmark mr-2"></i><?= t('tools_item_cat') ?></div>
								<h4 class="mt-3 mb-4"><?= t('tools_item_key1_name') ?></h4>
								<p><?= t('tools_item_key1_desc') ?></p>
							</div>
							<div class="card-footer d-flex justify-content-between">
								<span><?= t('tools_item_key1_pn') ?></span>
								<a href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="read-more"><?= t('repairs_order_btn') ?> <i class="ti-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section-bottom pricing"> <!-- Или <section class="section services"> -->
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-8 col-lg-6">
				<div class="section-heading text-center">
					<span class="section-subtitle"><?= t('section_services_subtitle') ?></span>
					<h2 class="mt-4 text-lg"><?= t('section_services_title') ?></h2> <!-- вызов t() внутри H2 -->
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

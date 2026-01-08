<?php
require_once("includes/lang_config.php");

// Мета-теги для 404
$meta_title_key = 'meta_title_404';
$meta_desc_key = 'meta_desc_404';

// Если переводов для 404 нет, используем дефолтные
if (t($meta_title_key) === $meta_title_key) {
    $translations['meta_title_404'] = ($current_lang == 'ru') ? 'Страница не найдена - BSL LAB' : 'Page Not Found - BSL LAB';
    $translations['meta_desc_404'] = ($current_lang == 'ru') ? 'К сожалению, запрашиваемая страница не существует.' : 'Unfortunately, the requested page does not exist.';
    $translations['404_heading'] = ($current_lang == 'ru') ? 'Ошибка 404' : 'Error 404';
    $translations['404_text'] = ($current_lang == 'ru') ? 'Страница, которую вы ищете, не существует или была перемещена.' : 'The page you are looking for does not exist or has been moved.';
    $translations['404_btn'] = ($current_lang == 'ru') ? 'На главную' : 'Go Home';
}

$current_page_path = '404';
$canonical_url = "https://bsl-lab.ru/404"; 
?>
<!doctype html>
<html lang="<?= $current_lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= t('meta_title_404') ?></title>
  <meta name="description" content="<?= t('meta_desc_404') ?>">
  <meta name="robots" content="noindex, follow">
  
  <?php include("includes/favicon.php") ?>

  <link rel="stylesheet" href="/plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="/plugins/themify/css/themify-icons.css">
  <link rel="stylesheet" href="/plugins/aos/aos.css">
  <link rel="stylesheet" href="/css/style.css?ver=4">
</head>
<body id="top-header">

<?php include("includes/navbar.php") ?>

<section class="page-title bg-1">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <h1 class="text-capitalize mb-4 text-lg"><?= t('404_heading') ?></h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section text-center">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">Oops!</h2>
                <p class="mb-5"><?= t('404_text') ?></p>
                <a href="/?lang=<?= $current_lang ?>" class="btn btn-main"><?= t('404_btn') ?></a>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php") ?>

</body>
</html>
<?php
// Более надежное определение текущей страницы для роутера и чистых ссылок
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = ltrim($request_path, '/');

if (empty($request_path)) {
    $page_basename = 'index.php';
} else {
    // Если в URL нет .php, добавляем его для совместимости с проверками ниже
    $page_basename = (strpos($request_path, '.php') === false) ? $request_path . '.php' : $request_path;
}
?>

<div class="main-navigation fixed-top" id="mainmenu-area">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand font-weight-bold" href="/<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                <img src="/images/logo.svg" alt="<?= t('navbar_logo_alt') ?>" class="img-fluid">
            </a>
            <span class="d-none d-xl-block"><?= t('navbar_tagline') ?></span>
            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarmain" aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="ti-menu-alt"></span>
            </button>

            <!-- Language Switcher Example (Simple) -->
            <div class="lang-switcher ml-auto order-lg-last d-flex align-items-center px-2">
                <?= lang_switcher_link('ru', 'RU') ?>
                <span class="mx-1">|</span>
                <?= lang_switcher_link('en', 'EN') ?>
            </div>

            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="navbarmain">
                <!-- Links -->
                <ul class="navbar-nav ml-auto mb-0 text-center text-lg-left">
                    <li class="nav-item <?= $page_basename == 'index.php' ? 'active' : '' ?>">
                        <a href="/<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="nav-link js-scroll-trigger">
                            <?= t('navbar_main') ?>
                        </a>
                    </li>
                    <li class="nav-item <?= $page_basename == 'service.php' ? 'active' : '' ?>">
                        <a href="/service<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>" class="nav-link js-scroll-trigger">
                            <?= t('navbar_services') ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown <?= in_array($page_basename, ['reometr.php', 'repairs.php', 'tools.php']) ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarProdukciya" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= t('navbar_products') ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarProdukciya">
                            <a class="dropdown-item" href="/reometr<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_rheometer_bsl_r1') ?>
                            </a>
                            <a class="dropdown-item" href="/repairs<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_spare_parts') ?>
                            </a>
                            <a class="dropdown-item" href="/tools<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_tools') ?>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item dropdown <?= in_array($page_basename, ['contact.php', 'about.php']) ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarKontakty" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <?= t('navbar_contacts_menu') ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarKontakty">
                            <a class="dropdown-item" href="/contact<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_contacts_page') ?>
                            </a>
                            <a class="dropdown-item" href="/about<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_about_company') ?>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item dropdown <?= in_array($page_basename, ['downloads.php', 'videos.php']) ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarServisy" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= t('navbar_support_services') ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarServisy">
                            <a class="dropdown-item" href="https://rheocalc.bsl-lab.ru/" target="_blank" rel="noopener noreferrer">
                                <?= t('navbar_rheocalc') ?>
                            </a>
                            <a class="dropdown-item" href="/videos<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_videos') ?>
                            </a>
                            <a class="dropdown-item" href="/downloads<?= !empty($current_lang) ? '?lang='.$current_lang : '' ?>">
                                <?= t('navbar_downloads_center') ?>
                            </a>
                        </div>
                    </li>
                </ul>
            </div> <!-- / .navbar-collapse -->
        </nav>
    </div> <!-- / .container -->
</div>

<nav class="social">
    <ul>
        <li>
            <a target="_blank" rel="noopener noreferrer" href="https://t.me/bsl_lab_engineer">
                <img width="30px" src="/images/social/telegram.svg" class="img-fluid rounded-top" alt="Telegram"/>
                <?= t('social_telegram') ?>
            </a>
        </li>
        <li>
            <a target="_blank" rel="noopener noreferrer" href="https://wa.me/message/BY3R46F6BEIWM1">
                <img width="30px" src="/images/social/whatsapp.svg" class="img-fluid rounded-top" alt="WhatsApp"/>
                <?= t('social_whatsapp') ?>
            </a>
        </li>
    </ul>
</nav>
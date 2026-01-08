<?php
header("Content-Type: text/xml; charset=utf-8");

$base_url = "https://bsl-lab.ru/";

// Список страниц (можно синхронизировать с router.php, но здесь проще перечислить)
// index обрабатывается отдельно
$pages = [
    'index' => ['priority' => '1.0', 'changefreq' => 'weekly'],
    'about' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'service' => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'reometr' => ['priority' => '0.9', 'changefreq' => 'weekly'],
    'repairs' => ['priority' => '0.8', 'changefreq' => 'weekly'],
    'tools' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'contact' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'downloads' => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'videos' => ['priority' => '0.8', 'changefreq' => 'monthly'],
];

$languages = ['ru', 'en'];
$default_lang = 'ru';

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . PHP_EOL;

foreach ($pages as $page => $settings) {
    // Определяем имя файла
    $filename = ($page === 'index') ? 'index.php' : $page . '.php';
    $filepath = __DIR__ . '/' . $filename;
    
    // Если файла нет, пропускаем
    if (!file_exists($filepath)) {
        continue;
    }

    // Дата изменения файла
    $lastmod = date('c', filemtime($filepath));

    foreach ($languages as $lang) {
        // Формируем URL
        // Для index.php лучше использовать корень /, но с параметром lang
        if ($page === 'index') {
            $loc = $base_url . '?lang=' . $lang;
        } else {
            $loc = $base_url . $page . '.php?lang=' . $lang;
        }

        // Приоритет: для дефолтного языка берем из настроек, для остальных чуть меньше
        $priority = ($lang === $default_lang) ? $settings['priority'] : number_format($settings['priority'] - 0.1, 1);

        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . $loc . '</loc>' . PHP_EOL;
        echo '    <lastmod>' . $lastmod . '</lastmod>' . PHP_EOL;
        echo '    <changefreq>' . $settings['changefreq'] . '</changefreq>' . PHP_EOL;
        echo '    <priority>' . $priority . '</priority>' . PHP_EOL;

        // Hreflang ссылки (обязательно должны ссылаться на все версии, включая текущую)
        foreach ($languages as $href_lang) {
            if ($page === 'index') {
                $href = $base_url . '?lang=' . $href_lang;
            } else {
                $href = $base_url . $page . '.php?lang=' . $href_lang;
            }
            echo '    <xhtml:link rel="alternate" hreflang="' . $href_lang . '" href="' . $href . '"/>' . PHP_EOL;
        }
        // x-default (обычно указывает на дефолтную версию)
         if ($page === 'index') {
            $href_default = $base_url . '?lang=' . $default_lang;
        } else {
            $href_default = $base_url . $page . '.php?lang=' . $default_lang;
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $href_default . '"/>' . PHP_EOL;

        echo '  </url>' . PHP_EOL;
    }
}

echo '</urlset>';
?>
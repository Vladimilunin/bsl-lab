<?php
// router.php

// Получаем запрошенный путь без GET-параметров
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Если запрос ведет на существующий файл (css, js, jpg) - отдаем его как есть
if (file_exists(__DIR__ . $request_uri) && !is_dir(__DIR__ . $request_uri)) {
    return false; // Позволить встроенному серверу обработать запрос
}

// Убираем слэш в начале, если он есть
$path = ltrim($request_uri, '/');

// Специальная обработка для sitemap.xml
if ($path === 'sitemap.xml') {
    require_once __DIR__ . '/sitemap.php';
    return;
}

// Белый список разрешенных страниц (без .php)
$allowed_pages = [
    'index',
    'about',
    'contact',
    'downloads',
    'reometr',
    'repairs',
    'service',
    'tools',
    'videos'
];

// Если путь пустой, считаем это index
if (empty($path)) {
    $page = 'index';
} else {
    $page = $path;
}

// Проверяем, есть ли страница в белом списке и существует ли файл
if (in_array($page, $allowed_pages) && file_exists(__DIR__ . '/' . $page . '.php')) {
    require_once __DIR__ . '/' . $page . '.php';
} else {
    // Если страницы нет или доступ к ней не разрешен - 404
    http_response_code(404);
    require_once __DIR__ . '/404.php';
}
?>
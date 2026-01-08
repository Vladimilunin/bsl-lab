<?php
// includes/lang_config.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$available_langs = ['ru', 'en'];
$default_lang = 'ru';

// Определяем текущий язык (поддержка GET и POST)
$request_lang = $_REQUEST['lang'] ?? null;

if ($request_lang && in_array($request_lang, $available_langs)) {
    $current_lang = $request_lang;
    $_SESSION['lang'] = $current_lang;
} elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $available_langs)) {
    $current_lang = $_SESSION['lang'];
} else {
    $current_lang = $default_lang;
}

// Загрузка переводов
$translations_file = __DIR__ . '/../lang/' . $current_lang . '.php';
if (file_exists($translations_file)) {
    $translations = include $translations_file;
} else {
    $translations_file_default = __DIR__ . '/../lang/' . $default_lang . '.php';
    if (file_exists($translations_file_default)) {
        $translations = include $translations_file_default;
    } else {
        $translations = [];
        error_log("CRITICAL: Default language file missing: " . $translations_file_default);
    }
}

// Функция перевода
if (!function_exists('t')) {
    function t($key) {
        global $translations;
        return $translations[$key] ?? $key;
    }
}

// Helper для ссылок переключения языка
if (!function_exists('lang_switcher_link')) {
    function lang_switcher_link($lang_code, $lang_text) {
        $current_page = basename($_SERVER['PHP_SELF']);
        $query_params = $_GET;
        unset($query_params['lang']);
        $new_query_params = ['lang' => $lang_code] + $query_params;
        return '<a href="' . htmlspecialchars($current_page . '?' . http_build_query($new_query_params)) . '">' . htmlspecialchars($lang_text) . '</a>';
    }
}
?>
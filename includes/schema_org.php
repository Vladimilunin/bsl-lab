<?php
// includes/schema_org.php

// Базовые переменные
$base_url = "https://bsl-lab.ru";
$page_name = basename($_SERVER['PHP_SELF'], '.php');
$page_lang = $current_lang ?? 'ru';

// 1. JSON-LD для Организации (на всех страницах)
$organization_schema = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => t('footer_company_name'),
    "url" => $base_url,
    "logo" => $base_url . "/images/logo.svg",
    "contactPoint" => [
        [
            "@type" => "ContactPoint",
            "telephone" => "+7-982-880-1096",
            "contactType" => t('footer_sales_dept'),
            "areaServed" => "RU",
            "availableLanguage" => ["Russian", "English"]
        ],
        [
            "@type" => "ContactPoint",
            "telephone" => "+7-982-880-1822",
            "contactType" => t('footer_tech_support_dept'),
            "areaServed" => "RU",
            "availableLanguage" => ["Russian", "English"]
        ]
    ],
    "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => t('footer_address'),
        "addressLocality" => "Нижневартовск",
        "addressCountry" => "RU"
    ]
];

echo '<script type="application/ld+json">' . json_encode($organization_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";


// 2. JSON-LD для Продуктов и других страниц (условно)
switch ($page_name) {
    case 'reometr':
        $product_schema = [
            "@context" => "https://schema.org",
            "@type" => "Product",
            "name" => t('reometer_banner_title'),
            "image" => $base_url . "/images/banner/reometr2.png",
            "description" => t('meta_desc_reometer'),
            "sku" => "BSL-R1",
            "brand" => [
                "@type" => "Brand",
                "name" => "BSL-LAB"
            ],
            // Пример отзыва
            "review" => [
                "@type" => "Review",
                "reviewRating" => [
                    "@type" => "Rating",
                    "ratingValue" => "5",
                    "bestRating" => "5"
                ],
                "author" => [
                    "@type" => "Person",
                    "name" => t('review_1_author')
                ],
                "reviewBody" => t('review_1_text')
            ]
        ];
        echo '<script type="application/ld+json">' . json_encode($product_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
        break;

    // Сюда можно будет добавить разметку для 'repairs', 'tools' и т.д.
    // Например, для страницы запчастей можно перечислить несколько товаров.
}

// 3. JSON-LD для Хлебных крошек (Breadcrumbs)
// Пример для страницы "Реометр"
if ($page_name !== 'index') {
    $breadcrumbs_schema = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => t('navbar_main'),
                "item" => $base_url . "/?lang=" . $page_lang
            ]
        ]
    ];
    
    // Добавляем текущую страницу как второй элемент крошек
    $current_page_title_key = 'meta_title_' . $page_name;
    // Убираем лишнее из заголовка для крошек
    $breadcrumb_title = explode(' | ', t($current_page_title_key))[0];
    $breadcrumb_title = explode(' — ', $breadcrumb_title)[0];

    $breadcrumbs_schema['itemListElement'][] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => $breadcrumb_title,
        "item" => $base_url . "/" . $page_name . "?lang=" . $page_lang
    ];

    echo '<script type="application/ld+json">' . json_encode($breadcrumbs_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}

?>
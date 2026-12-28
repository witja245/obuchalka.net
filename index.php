<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
global $APPLICATION;
$APPLICATION->SetTitle("Блог веб-разработчика: статьи о 1С-Битрикс и Битрикс24");
$APPLICATION->SetPageProperty("title", "Статьи о 1С-Битрикс и Битрикс24 — блог веб-разработчика | obuchalka.net");
$APPLICATION->SetPageProperty("description", "Практические статьи по 1С-Битрикс и Битрикс24: REST API, CRM, D7 и производительность с примерами кода из реальных проектов.");

if (class_exists('ObuchalkaSeo')) {
    ObuchalkaSeo::addJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => ObuchalkaSeo::SITE_NAME,
        'url' => ObuchalkaSeo::SITE_URL . '/',
        'inLanguage' => 'ru-RU',
        'author' => ObuchalkaSeo::authorSchema(),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => ObuchalkaSeo::SITE_URL . '/search/index.php?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ]);
    ObuchalkaSeo::addJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'Разработка на 1С-Битрикс и Битрикс24 — obuchalka.net',
        'url' => ObuchalkaSeo::SITE_URL . '/',
        'inLanguage' => 'ru-RU',
        'founder' => ObuchalkaSeo::authorSchema(),
        'areaServed' => 'RU',
        'serviceType' => [
            'Разработка модулей для Битрикс24',
            'Интеграции Битрикс24 по REST API',
            'Доработка сайтов на 1С-Битрикс',
        ],
    ]);
}
?>
<? require __DIR__ . '/local/templates/obuchalkaNew/includes/home-top.php'; ?>
<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>

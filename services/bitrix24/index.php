<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Модули и разработка для Битрикс24');
$APPLICATION->SetPageProperty('title', 'Модули и разработка для Битрикс24 — заказать | obuchalka.net');
$APPLICATION->SetPageProperty('description', 'Создание модулей и разработка для Битрикс24: CRM, REST API, обработчики событий, интеграции и автоматизация бизнес-процессов.');
if (SITE_TEMPLATE_ID === 'obuchalkaModern') {
    require dirname(__DIR__, 2) . '/local/templates/obuchalkaModern/pages/bitrix24.php';
} else {
    echo '<section class="pt-50 pb-50"><div class="container"><h1>Модули и разработка для Битрикс24</h1><p>Страница доступна в новом шаблоне. Для заказа перейдите к <a href="/services/">услугам</a>.</p></div></section>';
}
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>

<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Разработка и доработка сайтов на 1С-Битрикс');
$APPLICATION->SetPageProperty('title', 'Разработка и доработка 1С-Битрикс — заказать | obuchalka.net');
$APPLICATION->SetPageProperty('description', 'Кастомные модули и компоненты 1С-Битрикс, D7 ORM, обработчики, исправление ошибок и оптимизация производительности.');
if (SITE_TEMPLATE_ID === 'obuchalkaModern') {
    require dirname(__DIR__, 2) . '/local/templates/obuchalkaModern/pages/bitrix.php';
} else {
    echo '<section class="pt-50 pb-50"><div class="container"><h1>Разработка и доработка 1С-Битрикс</h1><p>Страница доступна в новом шаблоне. Для заказа перейдите к <a href="/services/">услугам</a>.</p></div></section>';
}
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>

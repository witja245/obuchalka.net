<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Об авторе");
$APPLICATION->SetPageProperty("title", "Об авторе блога — веб-разработчик Виктор | obuchalka.net");
$APPLICATION->SetPageProperty("description", "Автор блога obuchalka.net — веб-разработчик Виктор: опыт разработки на 1С-Битрикс, интеграций REST API Битрикс24 и доработки сайтов на Битрикс.");
?>
<? require dirname(__DIR__) . '/local/templates/obuchalkaNew/pages/about.php'; ?>
<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
?>

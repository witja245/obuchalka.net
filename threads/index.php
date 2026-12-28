<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("информация");
if (class_exists('ObuchalkaSeo')) { ObuchalkaSeo::set('noindex', true); }
?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$APPLICATION->SetPageProperty('title', 'Статьи о 1С-Битрикс и Битрикс24 | obuchalka.net');
$APPLICATION->SetPageProperty('description', 'Практические статьи только о 1С-Битрикс и Битрикс24: CRM, API, D7, события, модули и производительность.');
$modernListTemplate = 'card';
$modernParentSection = null;
$modernParentSectionCode = 'bitriks';
$modernSectionName = 'Блог о Битрикс';
require dirname(__DIR__, 4) . '/includes/articles-list.php';

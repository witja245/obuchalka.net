<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$modernSectionName = 'Блог о Битрикс';
$section = CIBlockSection::GetByID((int)$arResult['VARIABLES']['SECTION_ID'])->GetNext();
if ($section && $section['NAME']) {
    $modernSectionName = $section['NAME'];
    $APPLICATION->SetPageProperty('title', $modernSectionName . ' — статьи и инструкции | obuchalka.net');
    $description = trim(strip_tags((string)$section['DESCRIPTION']));
    $APPLICATION->SetPageProperty('description', $description ?: 'Статьи раздела «' . $modernSectionName . '»: рабочий код, ошибки и решения из практики Битрикс.');
}
$modernListTemplate = 'list';
$modernParentSection = (int)$arResult['VARIABLES']['SECTION_ID'];
$modernParentSectionCode = (string)$arResult['VARIABLES']['SECTION_CODE'];
require dirname(__DIR__, 4) . '/includes/articles-list.php';

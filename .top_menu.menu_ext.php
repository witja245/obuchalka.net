<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $APPLICATION;
$aMenuLinksExt = $APPLICATION->IncludeComponent(
    "obuchalka:menu.sections.icons",
    "",
    array(
        "IS_SEF" => "Y",
        "SEF_BASE_URL" => "/articles/",
        "SECTION_PAGE_URL" => "#SECTION_CODE_PATH#/",
        "DETAIL_PAGE_URL" => "#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
        "IBLOCK_TYPE" => "Content",
        "IBLOCK_ID" => "10",
        // Показываем в меню только разделы первого уровня (без полупустых подразделов
        // «Процедурное», «ООП», «JavaScript», «JQuery» — для фокуса и больших CTR)
        "DEPTH_LEVEL" => "1",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "36000000"
    ),
    false
);

//printr($aMenuLinksExt);
$aMenuLinks = array_merge($aMenuLinksExt, $aMenuLinks);

?>
<?php
$arMenu = [];
foreach ($arResult['SECTIONS'] as $section) {
    $arMenu[$section['ID']] = $section;
}


$arr = getTree($arMenu);
$menu = array_values($arr);
$arResult["MENU"] = $menu['0']['childs'];




<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var CBitrixComponent $this */
/** @var array $arParams */

if (!CModule::IncludeModule("iblock")) {
    ShowError("Модуль iblock не установлен");
    return;
}

$arParams["IBLOCK_ID"] = (int)($arParams["IBLOCK_ID"] ?? 0);
$arParams["NEWS_COUNT"] = (int)($arParams["NEWS_COUNT"] ?? 50);
$arParams["SORT_BY1"] = (string)($arParams["SORT_BY1"] ?? "SORT");
$arParams["SORT_ORDER1"] = (string)($arParams["SORT_ORDER1"] ?? "ASC");
$arParams["CATEGORY"] = (string)($arParams["CATEGORY"] ?? "");

if ($arParams["IBLOCK_ID"] <= 0) {
    return;
}

$arFilter = ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ACTIVE" => "Y"];
if ($arParams["CATEGORY"] !== "") {
    $arFilter["PROPERTY_CATEGORY"] = $arParams["CATEGORY"];
}
$arSort = [$arParams["SORT_BY1"] => $arParams["SORT_ORDER1"], "ID" => "ASC"];

$arResult["ITEMS"] = [];
$rs = CIBlockElement::GetList($arSort, $arFilter, false, ["nTopCount" => $arParams["NEWS_COUNT"]], false);
while ($ob = $rs->GetNextElement()) {
    $ar = $ob->GetFields();
    $ar["PROPERTIES"] = $ob->GetProperties();
    $arResult["ITEMS"][] = $ar;
}

$this->IncludeComponentTemplate();

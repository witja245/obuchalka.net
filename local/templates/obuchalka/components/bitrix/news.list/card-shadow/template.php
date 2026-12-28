<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
$arFilter = [
    'IBLOCK_ID' => $arResult["ID"],
    'ID' => $arResult["ITEMS"]['0']['IBLOCK_SECTION_ID'],
];
$section = iblock\iblockClass::GetSectionFilter($arFilter);

$imgSectionIcon = CFile::GetPath($section['0']['UF_ICON']);
p($arResult);
?>
<div class="swiper-slide">
    <? foreach ($arResult["ITEMS"] as $arItem): ?>
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        ?>
        <div class="card has-icon hover-up parent" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
            <div class="card-body rounded-3 small-shadow bg-color white">
                <?php if ($section['0']['UF_SHOW_ICON'] == 1 && !empty($section['0']['UF_ICON'])) { ?>
                    <img class="card-image-icon primary" src="<?= $imgSectionIcon ?>" alt="<?= $section['0']['NAME'] ?>"
                         data-shock-icon="32"/>
                <?php } else {
                    if (!empty($arItem['PROPERTIES']['ICONS_ATT']['VALUE'])) { ?>
                        <img class="card-image-icon primary"
                             src="<?php echo CFile::GetPath($arItem['PROPERTIES']['ICONS_ATT']['VALUE']); ?>"
                             alt="<?= $section['0']['NAME'] ?>"
                             data-shock-icon="32"/>
                    <?php }
                } ?>
                <div class="card-title">
                    <h3 class="title text-style-11 black"> <? echo $arItem["NAME"]; ?></h3>
                </div>
                <div class="preview_text">
                    <?php echo $arItem["PREVIEW_TEXT"]; ?>
                </div>
                <!-- Button -->
                <div class="button-wrapper align-h-right">
            <span class="button arrow-button next scheme-1 primary">
                <span class="arrow">
                    <span class="item"></span>
                    <span class="item"></span>
                </span>
                <span class="line"></span>
                <span class="text">Подродбнее</span>
            </span>
                </div>
            </div>
            <!-- Link -->
            <a href="#your-link" class="full-link"></a>
        </div>
    <? endforeach; ?>
</div>

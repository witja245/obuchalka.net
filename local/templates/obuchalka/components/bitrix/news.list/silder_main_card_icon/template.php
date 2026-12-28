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

?>


<? foreach ($arResult["ITEMS"] as $arItem): ?>
    <?

    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>
    <div class="swiper-slide" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
        <div class="card has-icon hover-up parent">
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
                <h3 class="title text-style-11 black"><? echo mb_substr($arItem["NAME"], 0, 32); ?> ...</h3>
                <? echo mb_substr($arItem["PREVIEW_TEXT"], 0, 67);?>...
                <!-- Button -->
                <div class="button-wrapper align-h-right">
                    <span class="button arrow-button next scheme-1 primary">
                      <span class="arrow">
                        <span class="item"></span>
                        <span class="item"></span>
                      </span>
                      <span class="line"></span>
                      <span class="text">Подробнее</span>
                    </span>
                </div>
            </div>
            <!-- Link -->
            <a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="full-link"></a>
        </div>
    </div>
<? endforeach; ?>




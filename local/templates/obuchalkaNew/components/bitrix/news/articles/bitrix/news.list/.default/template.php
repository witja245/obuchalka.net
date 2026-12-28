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
if (count($arResult["SECTION"]["PATH"]) > 1){
    $pathSections = $arResult["SECTION"]["PATH"]['1']['CODE'];
    $iblockId = $arResult["SECTION"]["PATH"]['1']['IBLOCK_ID'];
}else{
    $pathSections = $arResult["SECTION"]["PATH"]['0']['CODE'];
    $iblockId = $arResult["SECTION"]["PATH"]['0']['IBLOCK_ID'];
}

$arFilter = [
    'IBLOCK_ID' => $iblockId,
    'CODE' =>$pathSections,
];
$section = iblock\iblockClass::GetSectionFilter($arFilter);
$imgSectionIcon = CFile::GetPath($section['0']['UF_ICON']);
?>
<section class="shock-section  pt-1 pb-6 bg-color gray-10">

    <div class="container">
        <div class="row g-2">
           <?php if(!empty($arResult["ITEMS"])){ ?>
               <? foreach ($arResult["ITEMS"] as $arItem): ?>
                   <?

                   $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                   $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                   ?>
                   <!-- Arrow button -->
                   <div class="col-12 col-md-6 col-lg-4" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                       <div class="card has-icon hover-up parent">
                           <div class="card-body rounded-3 small-shadow bg-color white">
                               <?php if($section['0']['UF_SHOW_ICON'] === 1 && !empty($section['0']['UF_ICON'])){?>
                                   <img class="card-image-icon primary" src="<?=$imgSectionIcon?>" alt="<?=$section['0']['NAME']?>"
                                        data-shock-icon="32"/>
                               <?php }else{
                                   if(!empty($arItem['PROPERTIES']['ICONS_ATT']['VALUE'])){ ?>
                                       <img class="card-image-icon primary" src="<?php echo CFile::GetPath($arItem['PROPERTIES']['ICONS_ATT']['VALUE']);?>" alt="<?=$section['0']['NAME']?>"
                                            data-shock-icon="32"/>
                                   <?php }
                               } ?>
                               <div class="card-title">
                                   <h3 class="title text-style-11 black tooltip-item index-1 " data-bs-toggle="tooltip" data-bs-placement="top" title="<?=$arItem["NAME"]?>">
                                       <? echo $arItem["NAME"]; ?>
                                   </h3>
                               </div>

                               <? if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && $arItem["PREVIEW_TEXT"]): ?>
                                   <div class="preview_text">
                                       <? echo $arItem["PREVIEW_TEXT"]; ?>
                                   </div>

                               <? endif; ?>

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
                           <a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="full-link tooltip-item index-1 black" ></a>
                       </div>
                   </div>
               <? endforeach; ?>
               <? if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
                   <br/><?= $arResult["NAV_STRING"] ?>
               <? endif; ?>
            <?php }else{ ?>
               <div class="alert alert-danger text-center" role="alert">
                   в данном разделе пока нет статей, но в скором времени появятся!
               </div>
            <?php } ?>

        </div>
    </div>
</section>




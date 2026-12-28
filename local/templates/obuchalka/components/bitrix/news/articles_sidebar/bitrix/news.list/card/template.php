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

?>

<!-- Posts -->
<div id="load-more" class="row g-4" data-display="6" data-columns="2">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        ?>
        <div class="col-12 col-md-6 col-lg-6" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
            <div class="card has-icon hover-up parent">
                <div class="card-body rounded-3 small-shadow bg-color white">
                    <?php if (isset($arItem['PROPERTIES']['ICONS_ATT'])): ?>
                        <img class="card-image-icon primary"
                             src="<?= CFile::GetPath($arItem['PROPERTIES']['ICONS_ATT']['VALUE']) ?>" alt="Icon name"
                             data-shock-icon="32"/>
                    <?php endif; ?>
                    <div class="title">
                        <h3 class="title text-style-11 black"><?php echo $arItem["NAME"] ?></h3>
                    </div>

                    <?php if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && $arItem["PREVIEW_TEXT"]): ?>
                        <div class="descriptions">
                            <?php echo limitStrlen($arItem["PREVIEW_TEXT"], 450); ?>
                        </div>
                    <?php endif; ?>
                    <!-- Button -->
                    <div class="button-wrapper align-h-right">
                            <span class="button arrow-button next scheme-1 primary">
                                <span class="arrow">
                        <span class="item"></span>
                        <span class="item"></span>
                      </span>
                                <span class="line"></span>
                                <span class="text">Читать далее</span>
                            </span>
                    </div>
                </div>
                <!-- Link -->
                <a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="full-link"></a>
            </div>
        </div>

    <? endforeach; ?>
    <div class="mt-4 text-center">
        <!-- Button -->
        <button id="load-more-button" class="button shadow rounded primary black-hover button-collision">
            <span class="button-text white white-hover">Load more</span>
            <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
        </button>
    </div>
</div>



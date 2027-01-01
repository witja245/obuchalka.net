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
<div class="grid grid--3">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        $date = !empty($arItem["DISPLAY_ACTIVE_FROM"]) ? $arItem["DISPLAY_ACTIVE_FROM"] : '';
        ?>
        <article class="card blog-card" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
            <div class="blog-card__body">
                <?php if ($date !== ''): ?>
                    <div class="blog-card__meta"><span><?= $date ?></span></div>
                <?php endif; ?>
                <h3 class="blog-card__title"><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>"><?= $arItem["NAME"] ?></a></h3>
                <?php if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && $arItem["PREVIEW_TEXT"]): ?>
                    <p class="blog-card__excerpt"><?= TruncateText($arItem["PREVIEW_TEXT"], 180) ?></p>
                <?php endif; ?>
                <a class="blog-card__more" href="<?= $arItem["DETAIL_PAGE_URL"] ?>">Читать <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php if (!empty($arResult["NAV_STRING"])): ?>
    <?= $arResult["NAV_STRING"] ?>
<?php endif; ?>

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

$strTitle = "";


?>
<style>

</style>
<div class="sidebar-block">
    <h5 class="title">Категории</h5>
    <ul class="icon-list has-counter scheme-1 primary">
        <?php foreach ($arResult["MENU"] as $arSection):
            $this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], CIBlock::GetArrayByID($arSection["IBLOCK_ID"], "SECTION_EDIT"));
            $this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], CIBlock::GetArrayByID($arSection["IBLOCK_ID"], "SECTION_DELETE"), array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM')));
            $count = $arParams["COUNT_ELEMENTS"] && $arSection["ELEMENT_CNT"] ? "&nbsp;" . $arSection["ELEMENT_CNT"] . "" : "0";
            if (empty($arSection['childs'])): ?>
                <li>
                    <a href="<?=$arSection['SECTION_PAGE_URL']?>" class="link"> <?=$arSection['NAME']?></a>
                    <span class="counter-line"></span>
                    <span class="counter-number"><?=$count?></span>
                </li>
           <?php endif;
            if (!empty($arSection['childs'])): ?>
                <li>
                    <a href="<?=$arSection['SECTION_PAGE_URL']?>" class="link"> <?=$arSection['NAME']?></a>
                    <span class="counter-line"></span>
                    <span class="counter-number"><?=$count?></span>
                </li>
                <li>
                    <ul class="icon-list">
                        <?php foreach ($arSection['childs'] as $arSubSection): ?>
                        <?php
                            $countSub = $arSubSection["COUNT_ELEMENTS"] && $arSubSection["ELEMENT_CNT"] ? "&nbsp;" . $arSubSection["ELEMENT_CNT"] . "" : "0";
                            ?>
                        <li>
                            <a href="<?=$arSubSection['SECTION_PAGE_URL']?>" class="link"><?=$arSubSection['NAME']?></a>
                            <span class="counter-line"></span>
                            <span class="counter-number"><?=$countSub?></span>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                </li>

            <?php endif; ?>

        <?php endforeach; ?>
    </ul>
</div>


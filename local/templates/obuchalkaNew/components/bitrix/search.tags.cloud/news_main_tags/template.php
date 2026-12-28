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


if (is_array($arResult["SEARCH"]) && !empty($arResult["SEARCH"])):
    ?>
    <noindex>
        <p class="d-inline-block mr-5 mb-0">
            <i class="elegant-icon  icon_tag_alt mr-5 text-muted"></i>Горячие теги:
        </p>
        <ul class="list-inline d-inline-block tags">
            <?php foreach ($arResult["SEARCH"] as $key => $res): ?>
                <li class="list-inline-item"><a href="<?= $res["URL"] ?>"># <?= $res["NAME"] ?></a></li>
            <?php endforeach; ?>
        </ul>
    </noindex>
<?
endif;
?>
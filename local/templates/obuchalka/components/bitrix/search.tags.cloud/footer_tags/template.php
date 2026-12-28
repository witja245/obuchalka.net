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
        <div class="footer-item">
            <h6 class="title">Популярные теги</h6>
        <div class="tag-cloud" <?= $arParams["WIDTH"] ?>><?
            foreach ($arResult["SEARCH"] as $key => $res) {
                ?><a class="link" href="<?= $res["URL"] ?>" rel="nofollow">
                <span class="badge outline gray-50 primary-hover">
                        <span class="badge-text gray white-hover">  <?= $res["NAME"] ?></span>
                    </span>

                </a> <?
            }
            ?></div>
        </div>
    </noindex>
<?
endif;
?>
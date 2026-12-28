<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="stats">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <div class="stat"><div class="stat__num"><?= $arItem["PROPERTIES"]["NUM"]["VALUE"] ?></div><div class="stat__label"><?= $arItem["NAME"] ?></div></div>
    <?php endforeach; ?>
</div>

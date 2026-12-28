<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="hero__metrics">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <div class="metric"><div class="metric__num"><?= $arItem["PROPERTIES"]["NUM"]["VALUE"] ?></div><div class="metric__label"><?= $arItem["NAME"] ?></div></div>
    <?php endforeach; ?>
</div>

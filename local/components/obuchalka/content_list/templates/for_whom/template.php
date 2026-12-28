<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--4">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <div class="card card--num"><h3><?= $arItem["NAME"] ?></h3><p><?= $arItem["PREVIEW_TEXT"] ?></p></div>
    <?php endforeach; ?>
</div>

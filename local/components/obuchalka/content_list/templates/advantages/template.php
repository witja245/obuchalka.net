<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--3">
    <?php foreach ($arResult["ITEMS"] as $i => $arItem): ?>
        <div class="card card--num"><span class="num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3><?= $arItem["NAME"] ?></h3><p><?= $arItem["PREVIEW_TEXT"] ?></p></div>
    <?php endforeach; ?>
</div>

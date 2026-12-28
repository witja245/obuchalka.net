<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="tags" style="justify-content:center;">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <span class="tag"><?= $arItem["NAME"] ?></span>
    <?php endforeach; ?>
</div>

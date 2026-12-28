<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<ul class="facts-list">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <li><?= $arItem["NAME"] ?></li>
    <?php endforeach; ?>
</ul>

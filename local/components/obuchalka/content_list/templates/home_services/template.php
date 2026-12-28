<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--3">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php $link = (string)($arItem["PROPERTIES"]["LINK"]["VALUE"] ?? ''); ?>
        <div class="card card--icon">
            <h3><?= $arItem["NAME"] ?></h3>
            <p><?= $arItem["PREVIEW_TEXT"] ?></p>
            <a class="link" href="<?= htmlspecialcharsbx($link) ?>">Подробнее <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
    <?php endforeach; ?>
</div>

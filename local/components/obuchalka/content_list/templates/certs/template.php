<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--2">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php
        $image = (string)($arItem["PROPERTIES"]["IMAGE"]["VALUE"] ?? '');
        $pdf = (string)($arItem["PROPERTIES"]["PDF"]["VALUE"] ?? '');
        ?>
        <div class="cert-card">
            <button class="cert-card__media" type="button" data-lightbox-open data-full="<?= htmlspecialcharsbx($image) ?>" data-pdf="<?= htmlspecialcharsbx($pdf) ?>" data-title="<?= htmlspecialcharsbx($arItem["NAME"]) ?>">
                <img src="<?= htmlspecialcharsbx($image) ?>" alt="<?= htmlspecialcharsbx($arItem["NAME"]) ?>" />
                <span class="cert-card__zoom"><span>Увеличить</span></span>
            </button>
            <div class="cert-card__body">
                <div><h3><?= $arItem["NAME"] ?></h3><span class="cert-card__badge">PDF</span></div>
                <a class="btn btn--ghost btn--sm" href="<?= htmlspecialcharsbx($pdf) ?>" target="_blank" rel="noopener">Открыть PDF</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

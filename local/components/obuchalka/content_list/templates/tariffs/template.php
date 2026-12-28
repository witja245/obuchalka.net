<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="tariffs">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php
        $featured = ($arItem["PROPERTIES"]["FEATURED"]["VALUE"] ?? '') === 'Y';
        $price = (string)($arItem["PROPERTIES"]["PRICE"]["VALUE"] ?? '');
        $per = (string)($arItem["PROPERTIES"]["PER"]["VALUE"] ?? '');
        $cta = (string)($arItem["PROPERTIES"]["CTA_TEXT"]["VALUE"] ?? 'Оставить заявку');
        $features = (array)($arItem["PROPERTIES"]["FEATURES"]["VALUE"] ?? []);
        ?>
        <div class="tariff<?= $featured ? ' tariff--featured' : '' ?>">
            <?php if ($featured): ?><div class="tariff__badge">Рекомендуем</div><?php endif; ?>
            <div class="tariff__name"><?= $arItem["NAME"] ?></div>
            <p class="tariff__desc"><?= $arItem["PREVIEW_TEXT"] ?></p>
            <div class="tariff__price">
                <span class="tariff__now"><?= htmlspecialcharsbx($price) ?></span>
                <?php if ($per !== ''): ?> <span class="tariff__per"><?= htmlspecialcharsbx($per) ?></span><?php endif; ?>
            </div>
            <?php if ($features): ?>
            <ul class="tariff__list">
                <?php foreach ($features as $feature): ?>
                    <li><?= htmlspecialcharsbx($feature) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <a class="btn <?= $featured ? 'btn--primary' : 'btn--ghost' ?> btn--block tariff__cta" href="/contacts/"><?= htmlspecialcharsbx($cta) ?></a>
        </div>
    <?php endforeach; ?>
</div>

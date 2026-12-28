<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--3" style="margin-bottom: 40px;">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <?php
        $value = (string)($arItem["PROPERTIES"]["VALUE"]["VALUE"] ?? '');
        $href = (string)($arItem["PROPERTIES"]["HREF"]["VALUE"] ?? '');
        $note = (string)($arItem["PROPERTIES"]["NOTE"]["VALUE"] ?? '');
        ?>
        <div class="card contact-card">
            <div class="contact-card__label"><?= $arItem["NAME"] ?></div>
            <?php if ($href !== ''): ?>
                <div class="contact-card__value"><a href="<?= htmlspecialcharsbx($href) ?>"><?= htmlspecialcharsbx($value) ?></a></div>
            <?php else: ?>
                <div class="contact-card__value"><?= htmlspecialcharsbx($value) ?></div>
            <?php endif; ?>
            <?php if ($note !== ''): ?><div class="contact-card__note"><?= htmlspecialcharsbx($note) ?></div><?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

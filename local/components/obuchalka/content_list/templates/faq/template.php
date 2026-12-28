<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="faq">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <div class="faq__item">
            <button class="faq__q" type="button"><?= $arItem["NAME"] ?> <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></button>
            <div class="faq__a"><div class="faq__a-inner"><?= $arItem["PREVIEW_TEXT"] ?></div></div>
        </div>
    <?php endforeach; ?>
</div>

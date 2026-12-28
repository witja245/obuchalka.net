<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="grid grid--3">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <article class="card blog-card">
            <div class="blog-card__body">
                <?php if (!empty($arItem["DISPLAY_ACTIVE_FROM"])): ?><div class="blog-card__meta"><span><?= $arItem["DISPLAY_ACTIVE_FROM"] ?></span></div><?php endif; ?>
                <h3 class="blog-card__title"><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>"><?= $arItem["NAME"] ?></a></h3>
                <?php if (!empty($arItem["PREVIEW_TEXT"])): ?><p class="blog-card__excerpt"><?= TruncateText($arItem["PREVIEW_TEXT"], 180) ?></p><?php endif; ?>
                <a class="blog-card__more" href="<?= $arItem["DETAIL_PAGE_URL"] ?>">Читать <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>
        </article>
    <?php endforeach; ?>
</div>

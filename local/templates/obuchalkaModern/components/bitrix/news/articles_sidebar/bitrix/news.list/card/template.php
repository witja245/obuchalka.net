<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
$this->setFrameMode(true);
?>
<div class="ob-article-grid" aria-live="polite">
<? foreach ($arResult['ITEMS'] as $arItem):
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => 'Удалить статью?']);
    $tags = trim((string)$arItem['TAGS']);
    $isBitrix24 = mb_stripos($tags . ' ' . $arItem['NAME'], 'Битрикс24') !== false;
    $category = $isBitrix24 ? 'Битрикс24' : '1С-Битрикс';
    $preview = TruncateText(trim(strip_tags((string)$arItem['PREVIEW_TEXT'])), 240);
    $dataTags = $category . ', ' . $tags;
    $search = $arItem['NAME'] . ' ' . $preview . ' ' . $dataTags;
    $date = $arItem['DISPLAY_ACTIVE_FROM'] ?: $arItem['DATE_ACTIVE_FROM'];
?>
    <article class="ob-article-card ob-reveal" data-tags="<?= htmlspecialcharsbx($dataTags) ?>" data-search="<?= htmlspecialcharsbx($search) ?>" id="<?= $this->GetEditAreaId($arItem['ID']) ?>"><div class="ob-article-card__content"><div class="ob-article-card__meta"><span class="ob-article-card__tag"><?= htmlspecialcharsbx($category) ?></span><span><?= htmlspecialcharsbx($date) ?></span></div><h3><a class="ob-article-card__title-link" href="<?= htmlspecialcharsbx($arItem['DETAIL_PAGE_URL']) ?>"><?= htmlspecialcharsbx($arItem['NAME']) ?></a></h3><? if ($preview): ?><p class="ob-article-card__excerpt"><?= htmlspecialcharsbx($preview) ?></p><? endif; ?><div class="ob-article-card__footer"><span><?= (int)$arItem['SHOW_COUNTER'] ?> просмотров</span><span class="ob-article-card__arrow">↗</span></div></div></article>
<? endforeach; ?>
</div>
<p class="ob-article-empty"<? if (!empty($arResult['ITEMS'])): ?> hidden<? endif; ?>>По этому запросу ничего не найдено. Попробуйте другое слово или сбросьте фильтр.</p>
<? if ($arParams['DISPLAY_BOTTOM_PAGER'] && $arResult['NAV_STRING']): ?>
    <div class="ob-load-more" data-load-more hidden><button class="ob-button" type="button" data-load-more-button>Показать ещё</button></div>
    <div class="ob-pagination-wrap"><?= $arResult['NAV_STRING'] ?></div>
<? endif; ?>

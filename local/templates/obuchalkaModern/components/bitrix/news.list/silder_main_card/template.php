<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
$this->setFrameMode(true);
$items = array_values($arResult['ITEMS'] ?? []);
?>
<section class="ob-section ob-articles" id="articles"><div class="ob-container">
    <div class="ob-section-head ob-reveal"><div><p class="ob-kicker">Блог / только Битрикс</p><h2 class="ob-section-title">Практика 1С-Битрикс<br>и Битрикс24.</h2></div><p>CRM, API, D7, события и производительность. Только материалы, непосредственно связанные с платформой Битрикс.</p></div>
    <div class="ob-article-tools"><div class="ob-filters" role="group" aria-label="Фильтр статей по теме"><button class="ob-filter is-active" type="button" data-filter="all" aria-pressed="true">Все</button><button class="ob-filter" type="button" data-filter="битрикс24" aria-pressed="false">Битрикс24</button><button class="ob-filter" type="button" data-filter="1с-битрикс" aria-pressed="false">1С-Битрикс</button></div><form class="ob-article-search" action="/search/index.php" method="get"><label class="ob-sr-only" for="article-search">Поиск по статьям</label><input id="article-search" name="q" type="search" placeholder="Найти по Битрикс" autocomplete="off"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg></form></div>
    <div class="ob-article-grid" aria-live="polite">
    <? foreach ($items as $index => $arItem):
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => 'Удалить статью?']);
        $tags = trim((string)$arItem['TAGS']);
        $isBitrix24 = mb_stripos($tags, 'Битрикс24') !== false || mb_stripos($arItem['NAME'], 'Битрикс24') !== false;
        $category = $isBitrix24 ? 'Битрикс24' : '1С-Битрикс';
        $dataTags = $category . ', ' . $tags;
        $preview = trim(strip_tags((string)$arItem['PREVIEW_TEXT']));
        $preview = TruncateText($preview, 230);
        $search = $arItem['NAME'] . ' ' . $preview . ' ' . $dataTags;
        $picture = !empty($arItem['PREVIEW_PICTURE']['SRC']) ? $arItem['PREVIEW_PICTURE']['SRC'] : SITE_TEMPLATE_PATH . '/assets/imgs/no_foto.png';
        $date = $arItem['DISPLAY_ACTIVE_FROM'] ?: $arItem['DATE_ACTIVE_FROM'];
        $views = (int)$arItem['SHOW_COUNTER'];
    ?>
        <article class="ob-article-card<?= $index === 0 ? ' ob-article-card--featured' : '' ?> ob-reveal" data-tags="<?= htmlspecialcharsbx($dataTags) ?>" data-search="<?= htmlspecialcharsbx($search) ?>" id="<?= $this->GetEditAreaId($arItem['ID']) ?>">
            <? if ($index === 0): ?><div class="ob-article-card__visual" style="background-image:url('<?= htmlspecialcharsbx($picture) ?>')" aria-hidden="true"></div><div class="ob-article-card__code" aria-hidden="true">// Битрикс на практике<br>$solution = new Module();<br>$solution-&gt;run();</div><? endif; ?>
            <div class="ob-article-card__content"><div class="ob-article-card__meta"><span class="ob-article-card__tag"><?= htmlspecialcharsbx($category) ?><?= $tags ? ' / ' . htmlspecialcharsbx($tags) : '' ?></span><span><?= htmlspecialcharsbx($date) ?></span></div><h3><a class="ob-article-card__title-link" href="<?= htmlspecialcharsbx($arItem['DETAIL_PAGE_URL']) ?>"><?= htmlspecialcharsbx($arItem['NAME']) ?></a></h3><? if ($preview): ?><p class="ob-article-card__excerpt"><?= htmlspecialcharsbx($preview) ?></p><? endif; ?><div class="ob-article-card__footer"><span><?= $views ?> просмотров</span><span class="ob-article-card__arrow">↗</span></div></div>
        </article>
    <? endforeach; ?>
    </div>
    <p class="ob-article-empty"<? if ($items): ?> hidden<? endif; ?>>По этому запросу ничего не найдено. Попробуйте другое слово или сбросьте фильтр.</p>
    <div class="ob-articles__all"><a class="ob-button ob-button--outline" href="/articles/bitriks/">Все статьи о Битрикс</a></div>
</div></section>

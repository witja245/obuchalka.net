<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<section class="ob-page-hero"><div class="ob-container"><ol class="ob-breadcrumbs"><li><a href="/">Главная</a></li><li><a href="/articles/bitriks/">Блог</a></li><? if ($modernSectionName !== 'Блог о Битрикс'): ?><li aria-current="page"><?= htmlspecialcharsbx($modernSectionName) ?></li><? endif; ?></ol><div class="ob-page-hero__grid"><div><p class="ob-kicker">Блог / только Битрикс</p><h1 class="ob-page-title"><?= htmlspecialcharsbx($modernSectionName) ?> <span>на практике.</span></h1><p class="ob-page-hero__lead">1С-Битрикс и Битрикс24: CRM, API, D7, события, модули и производительность. Рабочий код и пояснения без посторонних тем.</p></div><aside class="ob-page-aside"><span class="ob-page-aside__label">Темы каталога</span><p>Битрикс24 и CRM · 1С-Битрикс · API и интеграции · D7 и производительность.</p><a class="ob-text-link" href="#articles">Перейти к материалам ↓</a></aside></div></div></section>
<section class="ob-section ob-articles ob-catalog" id="articles"><div class="ob-container">
    <div class="ob-article-tools"><div class="ob-filters" role="group" aria-label="Фильтр статей по теме"><button class="ob-filter is-active" type="button" data-filter="all" aria-pressed="true">Все материалы</button><button class="ob-filter" type="button" data-filter="битрикс24" aria-pressed="false">Битрикс24</button><button class="ob-filter" type="button" data-filter="1с-битрикс" aria-pressed="false">1С-Битрикс</button></div><form class="ob-article-search" action="/search/index.php" method="get"><label class="ob-sr-only" for="article-search">Поиск по статьям</label><input id="article-search" name="q" type="search" placeholder="Найти по Битрикс" autocomplete="off"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg></form></div>
    <? $APPLICATION->IncludeComponent('bitrix:news.list',$modernListTemplate,[
        'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
        'IBLOCK_ID' => $arParams['IBLOCK_ID'],
        'NEWS_COUNT' => $arParams['NEWS_COUNT'],
        'SORT_BY1' => $arParams['SORT_BY1'], 'SORT_ORDER1' => $arParams['SORT_ORDER1'],
        'SORT_BY2' => $arParams['SORT_BY2'], 'SORT_ORDER2' => $arParams['SORT_ORDER2'],
        'FIELD_CODE' => $arParams['LIST_FIELD_CODE'], 'PROPERTY_CODE' => $arParams['LIST_PROPERTY_CODE'],
        'DETAIL_URL' => $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['detail'],
        'SECTION_URL' => $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['section'],
        'IBLOCK_URL' => $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['news'],
        'SET_TITLE' => 'N', 'SET_LAST_MODIFIED' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N', 'ADD_SECTIONS_CHAIN' => 'N',
        'CACHE_TYPE' => $arParams['CACHE_TYPE'], 'CACHE_TIME' => $arParams['CACHE_TIME'],
        'CACHE_FILTER' => $arParams['CACHE_FILTER'], 'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
        'DISPLAY_TOP_PAGER' => 'N', 'DISPLAY_BOTTOM_PAGER' => 'Y',
        'PAGER_TITLE' => $arParams['PAGER_TITLE'], 'PAGER_TEMPLATE' => $arParams['PAGER_TEMPLATE'],
        'PAGER_SHOW_ALWAYS' => $arParams['PAGER_SHOW_ALWAYS'], 'PAGER_DESC_NUMBERING' => $arParams['PAGER_DESC_NUMBERING'],
        'PAGER_SHOW_ALL' => $arParams['PAGER_SHOW_ALL'], 'PAGER_PARAMS_NAME' => $arParams['PAGER_PARAMS_NAME'],
        'DISPLAY_DATE' => 'Y', 'DISPLAY_NAME' => 'Y', 'DISPLAY_PICTURE' => 'Y', 'DISPLAY_PREVIEW_TEXT' => 'Y',
        'ACTIVE_DATE_FORMAT' => $arParams['LIST_ACTIVE_DATE_FORMAT'],
        'USE_PERMISSIONS' => $arParams['USE_PERMISSIONS'], 'GROUP_PERMISSIONS' => $arParams['GROUP_PERMISSIONS'],
        'FILTER_NAME' => $arParams['FILTER_NAME'], 'HIDE_LINK_WHEN_NO_DETAIL' => 'N', 'CHECK_DATES' => 'Y',
        'STRICT_SECTION_CHECK' => $arParams['STRICT_SECTION_CHECK'],
        'PARENT_SECTION' => $modernParentSection, 'PARENT_SECTION_CODE' => $modernParentSectionCode,
    ],$component); ?>
</div></section>
<section class="ob-section"><div class="ob-container"><div class="ob-cta-band ob-reveal"><div><h2>Нужна разработка или доработка на Битрикс?</h2><p>Опишите задачу по 1С-Битрикс или Битрикс24 — обсудим реализацию.</p></div><a class="ob-button ob-button--dark" href="/contacts/">Обсудить задачу →</a></div></div></section>

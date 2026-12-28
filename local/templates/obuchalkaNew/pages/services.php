<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// ID инфоблока услуг
$servicesIblockId = 0;
if (CModule::IncludeModule('iblock')) {
    $res = CIBlock::GetList([], ['TYPE' => 'Content', 'CODE' => 'services'])->Fetch();
    $servicesIblockId = $res ? (int)$res['ID'] : 0;
}
?>
<section class="page-hero">
    <div class="page-hero__bg"></div>
    <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span class="sep">/</span><span>Услуги</span></nav>
        <h1>Услуги разработки <span class="accent-em">на Битрикс</span></h1>
        <p class="page-hero__lead">Дорабатываю 1С-Битрикс и Битрикс24 под реальные задачи бизнеса: от модуля и интеграции до полной автоматизации процессов.</p>
    </div>
</section>

<?php if ($servicesIblockId > 0): ?>
<section class="section" id="bitrix24">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Битрикс24</span>
            <h2 class="section-title">Доработка <span class="accent-em">Битрикс24</span></h2>
        </div>
        <?$GLOBALS['obuchalkaServicesFilterB24'] = ['PROPERTY_CATEGORY' => 'bitrix24'];?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "service_cards",
            array(
                "IBLOCK_TYPE" => "Content",
                "IBLOCK_ID" => $servicesIblockId,
                "NEWS_COUNT" => "50",
                "SORT_BY1" => "SORT",
                "SORT_ORDER1" => "ASC",
                "FILTER_NAME" => "obuchalkaServicesFilterB24",
                "FIELD_CODE" => array("NAME", "PREVIEW_TEXT"),
                "PROPERTY_CODE" => array(),
                "CACHE_TYPE" => "A",
                "CACHE_TIME" => "36000000",
                "SET_TITLE" => "N",
                "DISPLAY_PREVIEW_TEXT" => "Y",
                "COMPONENT_TEMPLATE" => "service_cards",
            ),
            false
        );?>
    </div>
</section>

<section class="section section--alt" id="bitrix">
    <div class="container">
        <div class="section-head">
            <span class="kicker">1С-Битрикс</span>
            <h2 class="section-title">Доработка <span class="accent-em">1С-Битрикс</span></h2>
        </div>
        <?$GLOBALS['obuchalkaServicesFilterBitrix'] = ['PROPERTY_CATEGORY' => 'bitrix'];?>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "service_cards",
            array(
                "IBLOCK_TYPE" => "Content",
                "IBLOCK_ID" => $servicesIblockId,
                "NEWS_COUNT" => "50",
                "SORT_BY1" => "SORT",
                "SORT_ORDER1" => "ASC",
                "FILTER_NAME" => "obuchalkaServicesFilterBitrix",
                "FIELD_CODE" => array("NAME", "PREVIEW_TEXT"),
                "PROPERTY_CODE" => array(),
                "CACHE_TYPE" => "A",
                "CACHE_TIME" => "36000000",
                "SET_TITLE" => "N",
                "DISPLAY_PREVIEW_TEXT" => "Y",
                "COMPONENT_TEMPLATE" => "service_cards",
            ),
            false
        );?>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Процесс</span>
            <h2 class="section-title">Как строится работа</h2>
        </div>
        <div class="steps">
            <div class="step card"><h3>Заявка и аудит</h3><p>Вы описываете задачу — я разбираю текущую логику и задаю уточняющие вопросы.</p></div>
            <div class="step card"><h3>ТЗ и оценка</h3><p>Формулирую ТЗ, сроки и фиксированную стоимость. Согласовываем до старта.</p></div>
            <div class="step card"><h3>Разработка</h3><p>Делаю работу, показываю промежуточные результаты, держу в курсе.</p></div>
            <div class="step card"><h3>Запуск и передача</h3><p>Выкатываю в прод, передаю документацию и остаюсь на связи.</p></div>
        </div>
        <div class="section-foot"><a class="btn btn--primary btn--lg" href="/contacts/">Обсудить задачу</a></div>
    </div>
</section>

<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// ID инфоблока услуг
$servicesIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'services') : 0;
$stepsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'steps') : 0;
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
        <?$APPLICATION->IncludeComponent(
            "obuchalka:service_cards",
            "",
            array(
                "IBLOCK_ID" => $servicesIblockId,
                "CATEGORY" => "bitrix24",
                "NEWS_COUNT" => "50",
                "SORT_BY1" => "SORT",
                "SORT_ORDER1" => "ASC",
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
        <?$APPLICATION->IncludeComponent(
            "obuchalka:service_cards",
            "",
            array(
                "IBLOCK_ID" => $servicesIblockId,
                "CATEGORY" => "bitrix",
                "NEWS_COUNT" => "50",
                "SORT_BY1" => "SORT",
                "SORT_ORDER1" => "ASC",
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
        <?php if ($stepsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "steps",
            array("IBLOCK_ID" => $stepsIblockId, "CATEGORY" => "services", "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="steps">
            <div class="step card"><h3>Заявка и аудит</h3><p>Вы описываете задачу — я разбираю текущую логику и задаю уточняющие вопросы.</p></div>
            <div class="step card"><h3>ТЗ и оценка</h3><p>Формулирую ТЗ, сроки и фиксированную стоимость. Согласовываем до старта.</p></div>
            <div class="step card"><h3>Разработка</h3><p>Делаю работу, показываю промежуточные результаты, держу в курсе.</p></div>
            <div class="step card"><h3>Запуск и передача</h3><p>Выкатываю в прод, передаю документацию и остаюсь на связи.</p></div>
        </div>
        <?php endif; ?>
        <div class="section-foot"><a class="btn btn--primary btn--lg" href="/contacts/">Обсудить задачу</a></div>
    </div>
</section>

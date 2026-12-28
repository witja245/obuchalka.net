<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$tariffsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'tariffs') : 0;
$stepsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'steps') : 0;
$statsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'stats') : 0;
?>
<section class="hero">
    <div class="hero__bg"></div>
    <div class="container hero__inner">
        <span class="kicker">Разработка на Битрикс</span>
        <h1 class="hero__title">Доработки <span class="accent-em">1С-Битрикс</span> и&nbsp;Битрикс24 под ваши задачи</h1>
        <p class="hero__sub">Когда стандартного функционала не хватает — <strong>дорабатываю платформу под реальные бизнес-процессы</strong>: модули, интеграции с 1С и мессенджерами, автоматизация заявок и CRM, доработка сайтов.</p>
        <ul class="hero__list">
            <li class="hero__chip">D7 / ORM</li>
            <li class="hero__chip">Интеграции и API</li>
            <li class="hero__chip">Автоматизация бизнес-процессов</li>
            <li class="hero__chip">Доработка сайтов</li>
            <li class="hero__chip">Техподдержка</li>
        </ul>
        <div class="hero__cta">
            <a class="btn btn--primary btn--lg" href="/contacts/">Обсудить задачу</a>
            <a class="btn btn--ghost btn--lg" href="/services/">Смотреть услуги</a>
        </div>
        <p class="hero__note">Оценка сроков и стоимости — до старта работ.</p>

        <?php if ($statsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "metrics",
            array("IBLOCK_ID" => $statsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="hero__metrics">
            <div class="metric"><div class="metric__num">10<span>+</span> лет</div><div class="metric__label">опыта разработки на Битрикс</div></div>
            <div class="metric"><div class="metric__num">100<span>+</span></div><div class="metric__label">доработанных проектов</div></div>
            <div class="metric"><div class="metric__num">300<span>+</span></div><div class="metric__label">статей о платформе</div></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Как я работаю</span>
            <h2 class="section-title">От задачи до работающего решения</h2>
            <p class="section-sub">Каждый проект проходит полный цикл — от аудита процесса до запуска и передачи команде.</p>
        </div>
        <?php if ($stepsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "steps",
            array("IBLOCK_ID" => $stepsIblockId, "CATEGORY" => "home", "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="steps">
            <div class="step card"><h3>Аудит процесса</h3><p>Разбираю текущую логику, нахожу узкие места и формулирую ТЗ под результат.</p></div>
            <div class="step card"><h3>Решение</h3><p>Проектирую архитектуру: модуль, интеграция или доработка — с учётом версии ядра.</p></div>
            <div class="step card"><h3>Запуск</h3><p>Разрабатываю, тестирую и выкатываю в прод, обучаю команду и передаю документацию.</p></div>
            <div class="step card"><h3>Сопровождение</h3><p>Поддерживаю после запуска: обновления ядра, правки, доработки.</p></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--alt" id="tariffs">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Форматы работы</span>
            <h2 class="section-title">Выберите формат</h2>
            <p class="section-sub">От разовой доработки до постоянного сопровождения проекта.</p>
        </div>
        <?php if ($tariffsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "tariffs",
            array("IBLOCK_ID" => $tariffsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php endif; ?>
    </div>
</section>

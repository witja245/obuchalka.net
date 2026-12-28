<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$getIblock = function ($code) {
    return function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', $code) : 0;
};
$tariffsIblockId = $getIblock('tariffs');
$stepsIblockId = $getIblock('steps');
$statsIblockId = $getIblock('stats');
$advantagesIblockId = $getIblock('advantages');
$homeServicesIblockId = $getIblock('home_services');
$tagsIblockId = $getIblock('tags');
$forWhomIblockId = $getIblock('for_whom');
$faqIblockId = $getIblock('faq');
$reviewsIblockId = $getIblock('reviews');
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
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "metrics", array("IBLOCK_ID" => $statsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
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
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "steps", array("IBLOCK_ID" => $stepsIblockId, "CATEGORY" => "home", "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Почему это работает</span>
            <h2 class="section-title">Разработка, а не «настройка шаблона»</h2>
        </div>
        <?php if ($advantagesIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "advantages", array("IBLOCK_ID" => $advantagesIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Услуги</span>
            <h2 class="section-title">Чем могу помочь</h2>
        </div>
        <?php if ($homeServicesIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "home_services", array("IBLOCK_ID" => $homeServicesIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php if ($statsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "stats", array("IBLOCK_ID" => $statsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Технологии</span>
            <h2 class="section-title">Стек, с которым работаю</h2>
        </div>
        <?php if ($tagsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "tags", array("IBLOCK_ID" => $tagsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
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
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "tariffs", array("IBLOCK_ID" => $tariffsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="kicker">Блог</span>
            <h2 class="section-title">Свежие статьи</h2>
        </div>
        <?$APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "card",
            array(
                "IBLOCK_TYPE" => "Content",
                "IBLOCK_ID" => "10",
                "NEWS_COUNT" => "3",
                "SORT_BY1" => "ACTIVE_FROM",
                "SORT_ORDER1" => "DESC",
                "DETAIL_URL" => "/blog/#SECTION_CODE#/#ELEMENT_CODE#/",
                "FIELD_CODE" => array("NAME", "PREVIEW_TEXT"),
                "PROPERTY_CODE" => array(),
                "CACHE_TYPE" => "A",
                "CACHE_TIME" => "36000000",
                "SET_TITLE" => "N",
                "DISPLAY_PREVIEW_TEXT" => "Y",
                "DISPLAY_DATE" => "Y",
            ),
            false
        );?>
        <div class="section-foot"><a class="btn btn--ghost" href="/blog/">Все статьи</a></div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Для кого</span>
            <h2 class="section-title">Кому это подходит</h2>
        </div>
        <?php if ($forWhomIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "for_whom", array("IBLOCK_ID" => $forWhomIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Отзывы</span>
            <h2 class="section-title">Что говорят клиенты</h2>
        </div>
        <?php if ($reviewsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "reviews", array("IBLOCK_ID" => $reviewsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="consult">
            <div class="consult__copy">
                <span class="kicker">Консультация</span>
                <h2>Расскажите, что хотите автоматизировать</h2>
                <p>Опишите задачу — я посмотрю, предложу решение и следующий шаг. Оценка сроков и стоимости — бесплатно и до старта работ.</p>
                <a class="btn btn--primary btn--lg" href="/contacts/">Оставить заявку</a>
            </div>
            <div class="consult__media"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/><path d="M8 9h8M8 13h5"/></svg></div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">FAQ</span>
            <h2 class="section-title">Частые вопросы</h2>
        </div>
        <?php if ($faqIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent("obuchalka:content_list", "faq", array("IBLOCK_ID" => $faqIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"), false);?>
        <?php endif; ?>
    </div>
</section>

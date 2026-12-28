<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$contactCardsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'contact_cards') : 0;
?>
<section class="page-hero">
    <div class="page-hero__bg"></div>
    <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span class="sep">/</span><span>Контакты</span></nav>
        <h1>Обсудить <span class="accent-em">задачу</span></h1>
        <p class="page-hero__lead">Опишите, что хотите автоматизировать или доработать — я посмотрю задачу, предложу решение и оценю сроки.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($contactCardsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "contact_cards",
            array("IBLOCK_ID" => $contactCardsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="grid grid--3" style="margin-bottom: 40px;">
            <div class="card contact-card">
                <div class="contact-card__label">E-mail</div>
                <div class="contact-card__value"><a href="mailto:witja245@yandex.ru">witja245@yandex.ru</a></div>
                <div class="contact-card__note">Отвечаю в течение рабочего дня</div>
            </div>
            <div class="card contact-card">
                <div class="contact-card__label">Telegram</div>
                <div class="contact-card__value"><a href="#">@obuchalka</a></div>
                <div class="contact-card__note">Самый быстрый способ связаться</div>
            </div>
            <div class="card contact-card">
                <div class="contact-card__label">Формат</div>
                <div class="contact-card__value">Удалённо</div>
                <div class="contact-card__note">Работаю с клиентами по всей России</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid--2">
            <div class="card" style="padding: 40px;">
                <h2 style="font-size: 28px; margin-bottom: 8px;">Расскажите о задаче</h2>
                <p style="color: var(--muted); margin: 0 0 24px;">Чем подробнее — тем точнее будет оценка.</p>
                <?$APPLICATION->IncludeComponent(
                    "bitrix:main.feedback",
                    "modern",
                    array(
                        "EMAIL_TO" => "witja245@yandex.ru",
                        "EVENT_MESSAGE_ID" => array(0 => "7"),
                        "OK_TEXT" => "Спасибо, сообщение получено. Отвечу на указанный e-mail.",
                        "REQUIRED_FIELDS" => array(0 => "NAME", 1 => "EMAIL", 2 => "MESSAGE"),
                        "USE_CAPTCHA" => "N",
                        "COMPONENT_TEMPLATE" => "modern"
                    ),
                    false
                );?>
            </div>
            <div class="consult">
                <div class="consult__copy">
                    <span class="kicker">Что дальше</span>
                    <h2>Как проходит работа</h2>
                    <p>После заявки я задам уточняющие вопросы, сформулирую ТЗ и назову фиксированную стоимость. К старту работ приступаем после согласования.</p>
                    <ul>
                        <li>Ответ на заявку в течение дня</li>
                        <li>Оценка сроков и стоимости бесплатно</li>
                        <li>Фиксируем стоимость до старта</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

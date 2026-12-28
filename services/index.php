<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Услуги: доработка сайтов на 1С-Битрикс и Битрикс24");
$APPLICATION->SetPageProperty("title", "Доработка сайтов на 1С-Битрикс и Битрикс24 — заказать у разработчика | obuchalka.net");
$APPLICATION->SetPageProperty("description", "Практическая доработка сайтов: кастомные компоненты и модули, интеграции по REST API Битрикс24, оптимизация производительности, исправление ошибок. Опыт из практики блога obuchalka.net.");
?>
<? if (SITE_TEMPLATE_ID === 'obuchalkaModern'): ?>
<? $APPLICATION->SetTitle('Услуги по разработке на 1С-Битрикс и Битрикс24'); ?>
<? $APPLICATION->SetPageProperty('title', 'Услуги разработки на 1С-Битрикс и Битрикс24 — заказать | obuchalka.net'); ?>
<? $APPLICATION->SetPageProperty('description', 'Разработка модулей и интеграций для Битрикс24, доработка сайтов на 1С-Битрикс: кастомные компоненты, D7 ORM, REST API, производительность. Обсудите задачу.'); ?>
<? require dirname(__DIR__) . '/local/templates/obuchalkaModern/pages/services.php'; ?>
<? elseif (SITE_TEMPLATE_ID === 'obuchalkaNew'): ?>
<? $APPLICATION->SetTitle('Услуги разработки на 1С-Битрикс и Битрикс24'); ?>
<? require dirname(__DIR__) . '/local/templates/obuchalkaNew/pages/services.php'; ?>
<? else: ?>
<section class="pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto">

                <h1>Доработка сайтов на 1С-Битрикс и Битрикс24</h1>
                <p class="mt-20">Я — Виктор, веб-разработчик. Практикой я и живу, а этот блог — мои рабочие заметки.
                    Каждая задача здесь решается руками: код, который вы видите в статьях, — из реальных проектов.</p>

                <h2 class="mt-50 mb-20">Что я делаю</h2>
                <ul>
                    <li><b>Доработка сайтов на 1С-Битрикс:</b> кастомные компоненты и модули, обработчики событий,
                        агенты, D7 ORM, миграция со старого ядра.</li>
                    <li><b>Интеграции с Битрикс24 по REST API:</b> обмена данными с CRM, каталогами и мессенджерами,
                        вебхуки, интеграция форм сайта с CRM (лид при каждом обращении).</li>
                    <li><b>Исправление ошибок:</b> «сайт упал», медленные страницы, ошибки после обновления ядра,
                        проблемы с кешем — быстро локализую и чиню.</li>
                    <li><b>Производительность</b>: анализ SQL-запросов и кеша, ускорение каталога и списков.</li>
                    <li><b>SEO-доработки технической части:</b> sitemap, canonical, мета-теги, редиректы и микроразметка
                        (этот сайт и его структура — пример моей работы).</li>
                    <li><b>Мои модули для Битрикс</b> (комментарии, меню) — доработка и установка под проект.</li>
                </ul>

                <h2 class="mt-50 mb-20">Как происходит работа</h2>
                <ol>
                    <li>Вы описываете задачу через <a href="/contacts/">форму контактов</a> — желательно с адресом сайта
                        и скриншотом/текстом ошибки.</li>
                    <li>Я оцениваю сроки и стоимость (обычно в течение рабочего дня).</li>
                    <li>Предоплата 50% после согласования, остаток — после сдачи работы.</li>
                    <li>Отдаю с кратким описанием, что сделано, где лежит и как проверить результат.</li>
                </ol>

                <h2 class="mt-50 mb-20">Почему мне можно доверять</h2>
                <p>Блог <a href="/articles/" class="primary-hover">обучалка.net</a> — мой «портфель в тексте»: разборы
                    ошибок, готовые решения и свежие статьи про API Битрикс24 выходят здесь регулярно. Посмотрите
                    <a href="/about/" class="primary-hover">страницу об авторе</a> и статьи — сложность тем будет
                    заметна сама по себе.</p>

            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-10 m-auto pt-20">
                <h2 class="mb-20">Написать о задаче</h2>
                <p class="font-small text-muted mb-20">Опишите задачу, приложите ссылку на сайт — отвечу с оценкой.
                    Рабочие вопросы на 1С-Битрикс и Битрикс24 — в приоритете.</p>
                <?$APPLICATION->IncludeComponent(
                    "bitrix:main.feedback",
                    "bootstrap_v4",
                    array(
                        "EMAIL_TO" => "witja245@yandex.ru",
                        "EVENT_MESSAGE_ID" => array(0 => "7"),
                        "OK_TEXT" => "Спасибо, сообщение получено. Отвечу на указанный e-mail.",
                        "REQUIRED_FIELDS" => array(0 => "NAME", 1 => "EMAIL"),
                        "USE_CAPTCHA" => "N",
                        "COMPONENT_TEMPLATE" => "bootstrap_v4"
                    ),
                    false
                );?>
            </div>
        </div>
    </div>
</section>
<? endif; ?>
<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
?>
<?php
/**
 * Миграция: инфоблоки главной — advantages, home_services, tags, for_whom, faq.
 * Запуск из корня сайта: php local/migrations/04_home.php
 * Идемпотентна (проверки по raw SQL).
 */
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('iblock')) {
    fwrite(STDERR, "Модуль iblock не установлен\n");
    exit(1);
}

global $DB;

function mig_iblock_id($code)
{
    global $DB;
    $row = $DB->Query("SELECT ID FROM b_iblock WHERE CODE='" . $DB->ForSql($code) . "'")->Fetch();
    return $row ? (int)$row['ID'] : 0;
}
function mig_ensure_iblock($code, $name)
{
    $id = mig_iblock_id($code);
    if ($id) {
        echo "Ифоблок {$code}: уже есть (ID {$id})\n";
        return $id;
    }
    $ib = new CIBlock();
    $id = (int)$ib->Add([
        'ACTIVE' => 'Y', 'NAME' => $name, 'CODE' => $code,
        'IBLOCK_TYPE_ID' => 'Content', 'SITE_ID' => ['s1'], 'SORT' => 100,
        'WORKFLOW' => 'N',
    ]);
    if ($id <= 0) { fwrite(STDERR, "Ошибка {$code}: {$ib->LAST_ERROR}\n"); exit(1); }
    echo "Ифоблок {$code}: создан (ID {$id})\n";
    return $id;
}
function mig_ensure_prop($iblockId, $code)
{
    global $DB;
    $row = $DB->Query("SELECT ID FROM b_iblock_property WHERE IBLOCK_ID=" . (int)$iblockId . " AND CODE='" . $DB->ForSql($code) . "'")->Fetch();
    if ($row) return;
    $ibp = new CIBlockProperty();
    $ibp->Add([
        'IBLOCK_ID' => $iblockId, 'NAME' => $code, 'CODE' => $code, 'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'N',
    ]);
}
function mig_ensure_element($iblockId, $xmlId, $name, $previewText, $props, $sort)
{
    global $DB;
    $row = $DB->Query("SELECT ID FROM b_iblock_element WHERE IBLOCK_ID=" . (int)$iblockId . " AND XML_ID='" . $DB->ForSql($xmlId) . "'")->Fetch();
    if ($row) return;
    $el = new CIBlockElement();
    $el->Add([
        'IBLOCK_ID' => $iblockId, 'NAME' => $name, 'PREVIEW_TEXT' => $previewText,
        'ACTIVE' => 'Y', 'SORT' => $sort, 'XML_ID' => $xmlId, 'PROPERTY_VALUES' => $props,
    ]);
}

// === ADVANTAGES (Почему я) ===
$advId = mig_ensure_iblock('advantages', 'Преимущества');
$advantages = [
    ['Современный стек', 'D7 ORM вместо устаревших запросов, компоненты и кеширование — код живёт после обновлений ядра.'],
    ['Безопасность по умолчанию', 'Права, CSRF, XSS-фильтрация, проверка недоверенных данных — защищаю то, что строю.'],
    ['Поддержка ядра', 'Учитываю версию Битрикс, обновления и совместимость, чтобы решение не сломалось через месяц.'],
    ['Понятная документация', 'Передаю инструкции и комментарии в коде — команда сможет поддерживать решение без меня.'],
    ['Фиксированная оценка', 'Сроки и стоимость фиксирую до старта, по ходу держу в курсе — без сюрпризов в конце.'],
    ['Глубокая экспертиза', '300+ статей о платформе: знаю не только «как», но и «почему так правильно».'],
];
foreach ($advantages as $i => [$name, $desc]) {
    mig_ensure_element($advId, 'adv-' . ($i + 1), $name, $desc, [], ($i + 1) * 10);
}
echo "advantages готово\n";

// === HOME_SERVICES (Услуги на главной) ===
$hsId = mig_ensure_iblock('home_services', 'Услуги на главной');
mig_ensure_prop($hsId, 'LINK');
$homeServices = [
    ['Доработка Битрикс24', 'Роботы, бизнес-процессы, REST API, приложения и доработка CRM под ваши сценарии продаж.', '/services/#bitrix24'],
    ['Доработка 1С-Битрикс', 'Разработка компонентов, модулей и функционала для сайтов на «Управление сайтом» и «Битрикс24».', '/services/#bitrix'],
    ['Разработка модулей', 'Собственные модули под задачи бизнеса — с настройками, событиями и админ-интерфейсом.', '/services/'],
    ['Интеграции', 'Обмен с 1С, Telegram, мессенджерами, платёжными системами и внешними CRM через API.', '/services/'],
    ['Автоматизация', 'Автообработка заявок, напоминания, отчёты и цепочки действий — чтобы рутину делал код.', '/services/'],
    ['Техподдержка', 'Сопровождение, обновления ядра, исправление ошибок и доработки по мере роста проекта.', '/services/'],
];
foreach ($homeServices as $i => [$name, $desc, $link]) {
    mig_ensure_element($hsId, 'hs-' . ($i + 1), $name, $desc, ['LINK' => $link], ($i + 1) * 10);
}
echo "home_services готово\n";

// === TAGS (Технологии) ===
$tagsId = mig_ensure_iblock('tags', 'Технологии');
$tags = ['1С-Битрикс', 'Битрикс24', 'D7 / ORM', 'PHP 8', 'REST API', 'Вебхуки', 'Бизнес-процессы', 'Роботы', 'Интеграция 1С', 'Telegram API', 'JavaScript', 'MySQL'];
foreach ($tags as $i => $tag) {
    mig_ensure_element($tagsId, 'tag-' . ($i + 1), $tag, '', [], ($i + 1) * 10);
}
echo "tags готово\n";

// === FOR_WHOM (Для кого) ===
$fwId = mig_ensure_iblock('for_whom', 'Для кого');
$forWhom = [
    ['Бизнесу на Битрикс24', 'Которому не хватает стандартных роботов и нужно связать CRM со своими процессами.'],
    ['Владельцам сайтов', 'Чей сайт на 1С-Битрикс требует доработок: каталог, корзина, интеграции.'],
    ['Агентствам', 'Которым нужен надёжный разработчик на подряд для задач клиентов.'],
    ['Тем, кто «застрял»', 'Когда подрядчик пропал, а решение нужно довести до ума и запустить.'],
];
foreach ($forWhom as $i => [$name, $desc]) {
    mig_ensure_element($fwId, 'fw-' . ($i + 1), $name, $desc, [], ($i + 1) * 10);
}
echo "for_whom готово\n";

// === FAQ ===
$faqId = mig_ensure_iblock('faq', 'FAQ');
$faq = [
    ['Сколько стоит доработка?', 'Зависит от задачи. Мелкие правки — от 15 000 ₽, проект под ключ — от 60 000 ₽. Точную оценку даю после короткого описания задачи, до старта работ.'],
    ['Работаете ли с уже существующими проектами?', 'Да. Часто прихожу на проекты, где нужен аудит чужого кода, исправление ошибок или продолжение начатой разработки. Начинаю с разбора текущего состояния.'],
    ['Как быстро вы подключаетесь?', 'Отвечаю на заявки в течение рабочего дня. К старту работ приступаю после согласования ТЗ и сроков — обычно в течение 1–3 дней.'],
    ['Даёте ли гарантию на работу?', 'Да, на доработки даю гарантийный период. В течение него исправляю ошибки, возникшие в рамках выполненной задачи, бесплатно.'],
];
foreach ($faq as $i => [$q, $a]) {
    mig_ensure_element($faqId, 'faq-' . ($i + 1), $q, $a, [], ($i + 1) * 10);
}
echo "faq готово\n";

echo "Все миграции выполнены.\n";

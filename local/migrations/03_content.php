<?php
/**
 * Миграция: инфоблоки steps, stats, facts, certs, contact_cards.
 * Запуск из корня сайта: php local/migrations/03_content.php
 * Идемпотентна (проверки по raw SQL, в обход кеша CIBlock::GetList).
 */
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('iblock')) {
    fwrite(STDERR, "Модуль iblock не установлен\n");
    exit(1);
}

global $DB;
$TYPE = 'Content';

function mig_iblock_id($code)
{
    global $DB;
    $row = $DB->Query("SELECT ID FROM b_iblock WHERE CODE='" . $DB->ForSql($code) . "'")->Fetch();
    return $row ? (int)$row['ID'] : 0;
}
function mig_ensure_iblock($code, $name)
{
    global $DB;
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
function mig_ensure_prop($iblockId, $code, $multiple = 'N')
{
    global $DB;
    $row = $DB->Query("SELECT ID FROM b_iblock_property WHERE IBLOCK_ID=" . (int)$iblockId . " AND CODE='" . $DB->ForSql($code) . "'")->Fetch();
    if ($row) return;
    $ibp = new CIBlockProperty();
    $ibp->Add([
        'IBLOCK_ID' => $iblockId, 'NAME' => $code, 'CODE' => $code, 'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => 'S', 'MULTIPLE' => $multiple,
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

// === STEPS ===
$stepsId = mig_ensure_iblock('steps', 'Этапы работы');
mig_ensure_prop($stepsId, 'CATEGORY');
$steps = [
    ['step-home-1', 'Аудит процесса', 'Разбираю текущую логику, нахожу узкие места и формулирую ТЗ под результат.', 'home', 10],
    ['step-home-2', 'Решение', 'Проектирую архитектуру: модуль, интеграция или доработка — с учётом версии ядра.', 'home', 20],
    ['step-home-3', 'Запуск', 'Разрабатываю, тестирую и выкатываю в прод, обучаю команду и передаю документацию.', 'home', 30],
    ['step-home-4', 'Сопровождение', 'Поддерживаю после запуска: обновления ядра, правки, доработки.', 'home', 40],
    ['step-serv-1', 'Заявка и аудит', 'Вы описываете задачу — я разбираю текущую логику и задаю уточняющие вопросы.', 'services', 10],
    ['step-serv-2', 'ТЗ и оценка', 'Формулирую ТЗ, сроки и фиксированную стоимость. Согласовываем до старта.', 'services', 20],
    ['step-serv-3', 'Разработка', 'Делаю работу, показываю промежуточные результаты, держу в курсе.', 'services', 30],
    ['step-serv-4', 'Запуск и передача', 'Выкатываю в прод, передаю документацию и остаюсь на связи.', 'services', 40],
];
foreach ($steps as [$xml, $name, $text, $cat, $sort]) {
    mig_ensure_element($stepsId, $xml, $name, $text, ['CATEGORY' => $cat], $sort);
}
echo "steps готово\n";

// === STATS ===
$statsId = mig_ensure_iblock('stats', 'Метрики');
mig_ensure_prop($statsId, 'NUM');
$stats = [
    ['stat-1', '10+ лет', 'опыта разработки на Битрикс', 10],
    ['stat-2', '100+', 'доработанных проектов', 20],
    ['stat-3', '300+', 'статей о платформе', 30],
];
foreach ($stats as [$xml, $num, $label, $sort]) {
    mig_ensure_element($statsId, $xml, $label, '', ['NUM' => $num], $sort);
}
echo "stats готово\n";

// === FACTS ===
$factsId = mig_ensure_iblock('facts', 'Факты об авторе');
$facts = [
    'Пишу по стандартам платформы: D7 ORM, а не устаревший SQL',
    'Учитываю версию ядра и совместимость с обновлениями',
    'Безопасность: права, CSRF, XSS-фильтрация',
    'Передаю документацию и комментарии в коде',
    'Фиксирую сроки и стоимость до старта работ',
];
foreach ($facts as $i => $fact) {
    mig_ensure_element($factsId, 'fact-' . ($i + 1), $fact, '', [], ($i + 1) * 10);
}
echo "facts готово\n";

// === CERTS ===
$certsId = mig_ensure_iblock('certs', 'Сертификаты');
mig_ensure_prop($certsId, 'IMAGE');
mig_ensure_prop($certsId, 'PDF');
$certs = [
    ['cert-1', 'Разработчик Bitrix Framework', '/local/templates/obuchalkaNew/assets/img/cert-bitrix.png', '/local/templates/obuchalkaNew/assets/files/razrabotchik-bitrix-framework.pdf', 10],
    ['cert-2', 'Разработчик Битрикс24', '/local/templates/obuchalkaNew/assets/img/cert-otus.png', '/local/templates/obuchalkaNew/assets/files/sertifikat-otus.pdf', 20],
];
foreach ($certs as [$xml, $name, $image, $pdf, $sort]) {
    mig_ensure_element($certsId, $xml, $name, '', ['IMAGE' => $image, 'PDF' => $pdf], $sort);
}
echo "certs готово\n";

// === CONTACT_CARDS ===
$contactsId = mig_ensure_iblock('contact_cards', 'Контакты');
mig_ensure_prop($contactsId, 'VALUE');
mig_ensure_prop($contactsId, 'HREF');
mig_ensure_prop($contactsId, 'NOTE');
$contacts = [
    ['contact-1', 'E-mail', 'witja245@yandex.ru', 'mailto:witja245@yandex.ru', 'Отвечаю в течение рабочего дня', 10],
    ['contact-2', 'Telegram', '@obuchalka', '', 'Самый быстрый способ связаться', 20],
    ['contact-3', 'Формат', 'Удалённо', '', 'Работаю с клиентами по всей России', 30],
];
foreach ($contacts as [$xml, $name, $value, $href, $note, $sort]) {
    mig_ensure_element($contactsId, $xml, $name, '', ['VALUE' => $value, 'HREF' => $href, 'NOTE' => $note], $sort);
}
echo "contact_cards готово\n";

echo "Все миграции выполнены.\n";

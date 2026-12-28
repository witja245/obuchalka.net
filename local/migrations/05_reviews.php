<?php
/**
 * Миграция: инфоблок «Отзывы».
 * Запуск из корня сайта: php local/migrations/05_reviews.php
 * Идемпотентна (по XML_ID).
 */
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('iblock')) {
    fwrite(STDERR, "Модуль iblock не установлен\n");
    exit(1);
}

global $DB;

$code = 'reviews';
$row = $DB->Query("SELECT ID FROM b_iblock WHERE CODE='" . $DB->ForSql($code) . "'")->Fetch();
if ($row) {
    $iblockId = (int)$row['ID'];
    echo "Инфоблок reviews уже есть (ID {$iblockId})\n";
} else {
    $ib = new CIBlock();
    $iblockId = (int)$ib->Add([
        'ACTIVE' => 'Y', 'NAME' => 'Отзывы', 'CODE' => $code,
        'IBLOCK_TYPE_ID' => 'Content', 'SITE_ID' => ['s1'], 'SORT' => 100,
        'WORKFLOW' => 'N', 'ELEMENTS_NAME' => 'Отзывы', 'ELEMENT_NAME' => 'Отзыв',
    ]);
    if ($iblockId <= 0) { fwrite(STDERR, "Ошибка: {$ib->LAST_ERROR}\n"); exit(1); }
    echo "Инфоблок reviews создан (ID {$iblockId})\n";
}

// Свойства POSITION, RATING
foreach (['POSITION', 'RATING'] as $propCode) {
    $row = $DB->Query("SELECT ID FROM b_iblock_property WHERE IBLOCK_ID=" . (int)$iblockId . " AND CODE='" . $DB->ForSql($propCode) . "'")->Fetch();
    if ($row) continue;
    $ibp = new CIBlockProperty();
    $ibp->Add([
        'IBLOCK_ID' => $iblockId, 'NAME' => $propCode, 'CODE' => $propCode, 'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'N',
    ]);
    echo "Свойство {$propCode} создано\n";
}

// Элементы
$reviews = [
    ['Андрей', 'Владелец интернет-магазина', 'Виктор быстро разобрался в задаче и доработал каталог. Обмен с 1С теперь работает без ручного переноса — сэкономили массу времени.', '5'],
    ['Марина', 'Руководитель отдела продаж', 'Связал формы сайта с CRM Битрикс24. Сделал аккуратно, с понятными комментариями в коде — лиды теперь падают сразу в CRM.', '5'],
    ['Дмитрий', 'Технический директор агентства', 'Берём Виктора на подряд по задачам на Битрикс. Надёжно, в срок, по ТЗ. Код — по стандартам платформы.', '5'],
    ['Елена', 'Владелец бизнеса', 'Подрядчик пропал на полпути — Виктор разобрал чужой код и довёл проект до запуска. Рекомендую.', '5'],
    ['Игорь', 'Директор по развитию', 'Нужна была интеграция телефонии с CRM и автодозвон. Всё работает стабильно, заявки не теряются.', '5'],
    ['Ольга', 'Интернет-маркетолог', 'Дорабатывали формы и события аналитики. Быстро, понятно, с объяснением что и зачем.', '5'],
    ['Сергей', 'Руководитель интернет-проекта', 'Переносили сайт и дорабатывали каталог. Сделали аккуратно, без простоев в работе.', '5'],
];

$el = new CIBlockElement();
$created = 0;
$skipped = 0;
foreach ($reviews as $i => [$name, $position, $text, $rating]) {
    $xmlId = 'review-' . ($i + 1);
    $row = $DB->Query("SELECT ID FROM b_iblock_element WHERE IBLOCK_ID=" . (int)$iblockId . " AND XML_ID='" . $DB->ForSql($xmlId) . "'")->Fetch();
    if ($row) { $skipped++; continue; }
    $ok = $el->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $name,
        'PREVIEW_TEXT' => $text,
        'ACTIVE' => 'Y',
        'SORT' => ($i + 1) * 10,
        'XML_ID' => $xmlId,
        'PROPERTY_VALUES' => ['POSITION' => $position, 'RATING' => $rating],
    ]);
    if ($ok) { $created++; } else { echo "Ошибка: {$name} — {$el->LAST_ERROR}\n"; }
}
echo "Создано элементов: {$created}, пропущено: {$skipped}\n";
echo "Готово. ID инфоблока: {$iblockId}\n";

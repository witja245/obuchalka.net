<?php
/**
 * Миграция: инфоблок «Тарифы».
 * Запуск из корня сайта: php local/migrations/02_tariffs.php
 * Идемпотентна (по XML_ID).
 */
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('iblock')) {
    fwrite(STDERR, "Модуль iblock не установлен\n");
    exit(1);
}

$IBLOCK_TYPE = 'Content';
$IBLOCK_CODE = 'tariffs';

$iblockId = 0;
$existing = CIBlock::GetList([], ['TYPE' => $IBLOCK_TYPE, 'CODE' => $IBLOCK_CODE])->Fetch();
if ($existing) {
    $iblockId = (int)$existing['ID'];
    echo "Инфоблок уже существует: ID {$iblockId}\n";
} else {
    $ib = new CIBlock();
    $iblockId = (int)$ib->Add([
        'ACTIVE' => 'Y',
        'NAME' => 'Тарифы',
        'CODE' => $IBLOCK_CODE,
        'IBLOCK_TYPE_ID' => $IBLOCK_TYPE,
        'SITE_ID' => ['s1'],
        'SORT' => 100,
        'WORKFLOW' => 'N',
        'ELEMENTS_NAME' => 'Тарифы',
        'ELEMENT_NAME' => 'Тариф',
    ]);
    if ($iblockId <= 0) {
        fwrite(STDERR, "Ошибка создания инфоблока: {$ib->LAST_ERROR}\n");
        exit(1);
    }
    echo "Создан инфоблок: ID {$iblockId}\n";
}

// Свойства
$props = [
    'PRICE' => ['S', 'N'],
    'PER' => ['S', 'N'],
    'FEATURES' => ['S', 'Y'],
    'FEATURED' => ['S', 'N'],
    'CTA_TEXT' => ['S', 'N'],
];
foreach ($props as $code => [$type, $multiple]) {
    $exists = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $code])->Fetch();
    if ($exists) continue;
    $ibp = new CIBlockProperty();
    $ibp->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $code,
        'CODE' => $code,
        'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => $type,
        'MULTIPLE' => $multiple,
    ]);
    echo "Свойство {$code} создано\n";
}

// Элементы
$tariffs = [
    ['tariff-1', 'Разово', 'Конкретная задача с понятным ТЗ и фиксированной оценкой.', 'от 15 000 ₽', 'за задачу', ['Оценка сроков и стоимости до старта', 'Фиксированная стоимость', 'Сдача и проверка по ТЗ', 'Гарантия на доработку'], 'N', 'Оставить заявку', 10],
    ['tariff-2', 'Под ключ', 'Проект целиком: от аудита до запуска и передачи команде.', 'от 60 000 ₽', 'за проект', ['Аудит и ТЗ', 'Разработка и тестирование', 'Запуск в проде', 'Документация и обучение', 'Сопровождение после запуска'], 'Y', 'Обсудить проект', 20],
    ['tariff-3', 'Сопровождение', 'Постоянная поддержка и развитие уже работающего проекта.', 'от 20 000 ₽', 'в месяц', ['Выделенный объём часов', 'Обновления ядра и модулей', 'Исправление ошибок', 'Приоритетная реакция'], 'N', 'Оставить заявку', 30],
];

$el = new CIBlockElement();
$created = 0;
$skipped = 0;
foreach ($tariffs as [$xmlId, $name, $desc, $price, $per, $features, $featured, $cta, $sort]) {
    $exists = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, 'XML_ID' => $xmlId], false, false, ['ID'])->Fetch();
    if ($exists) {
        $skipped++;
        continue;
    }
    $ok = $el->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $name,
        'PREVIEW_TEXT' => $desc,
        'ACTIVE' => 'Y',
        'SORT' => $sort,
        'XML_ID' => $xmlId,
        'PROPERTY_VALUES' => [
            'PRICE' => $price,
            'PER' => $per,
            'FEATURES' => $features,
            'FEATURED' => $featured,
            'CTA_TEXT' => $cta,
        ],
    ]);
    if ($ok) {
        $created++;
    } else {
        echo "Ошибка: {$name} — {$el->LAST_ERROR}\n";
    }
}
echo "Создано элементов: {$created}, пропущено: {$skipped}\n";
echo "Готово. ID инфоблока: {$iblockId}\n";

<?php
/**
 * Однократный установщик инфоблока главной obuchalkaModern.
 * CLI: php local/tools/modern_home_install.php
 * Web: открыть /local/tools/modern_home_install.php под администратором.
 * После успешной установки файл следует удалить.
 */
if (PHP_SAPI === 'cli') {
    $_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
}
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER;
if (PHP_SAPI !== 'cli' && !$USER->IsAdmin()) {
    http_response_code(403);
    die('Доступ только администратору.');
}
if (!CModule::IncludeModule('iblock')) {
    die('Модуль инфоблоков не установлен.');
}
header('Content-Type: text/plain; charset=UTF-8');

$iblockCode = 'modern_home';
$iblockType = 'Content';
$iblock = CIBlock::GetList([], ['CODE' => $iblockCode, 'IBLOCK_TYPE_ID' => $iblockType, 'CHECK_PERMISSIONS' => 'N'])->GetNext();
if ($iblock) {
    $iblockId = (int)$iblock['ID'];
    echo "Инфоблок уже существует: {$iblockId}\n";
} else {
    $iblockObject = new CIBlock();
    $iblockId = (int)$iblockObject->Add([
        'LID' => ['s1'],
        'IBLOCK_TYPE_ID' => $iblockType,
        'CODE' => $iblockCode,
        'NAME' => 'Главная — Modern',
        'ACTIVE' => 'Y',
        'SORT' => 500,
        'LIST_PAGE_URL' => '',
        'DETAIL_PAGE_URL' => '',
        'SECTION_PAGE_URL' => '',
        'INDEX_ELEMENT' => 'N',
        'INDEX_SECTION' => 'N',
        'WORKFLOW' => 'N',
        'BIZPROC' => 'N',
        'VERSION' => 2,
        'DESCRIPTION' => 'Редактируемый контент главной страницы нового шаблона.',
        'DESCRIPTION_TYPE' => 'text',
    ]);
    if (!$iblockId) {
        die('Ошибка создания инфоблока: ' . $iblockObject->LAST_ERROR);
    }
    echo "Создан инфоблок: {$iblockId}\n";
}
CIBlock::SetPermission($iblockId, [1 => 'X', 2 => 'R']);

$propertyDefinitions = [
    ['CODE' => 'KICKER', 'NAME' => 'Надзаголовок'],
    ['CODE' => 'TITLE_ACCENT', 'NAME' => 'Акцентная часть заголовка'],
    ['CODE' => 'TITLE_SECOND', 'NAME' => 'Вторая строка заголовка'],
    ['CODE' => 'NUMBER', 'NAME' => 'Номер / подпись'],
    ['CODE' => 'ICON', 'NAME' => 'Иконка / короткий знак'],
    ['CODE' => 'LINK_TEXT', 'NAME' => 'Текст основной ссылки'],
    ['CODE' => 'LINK_URL', 'NAME' => 'URL основной ссылки'],
    ['CODE' => 'SECOND_LINK_TEXT', 'NAME' => 'Текст второй ссылки'],
    ['CODE' => 'SECOND_LINK_URL', 'NAME' => 'URL второй ссылки'],
    ['CODE' => 'STATUS', 'NAME' => 'Статус'],
    ['CODE' => 'FILENAME', 'NAME' => 'Имя файла для блока кода'],
    ['CODE' => 'CODE_SAMPLE', 'NAME' => 'Пример кода', 'PROPERTY_TYPE' => 'T'],
    ['CODE' => 'PROOFS', 'NAME' => 'Преимущества (каждое значение отдельно)', 'MULTIPLE' => 'Y'],
    ['CODE' => 'FEATURED', 'NAME' => 'Выделенная карточка', 'PROPERTY_TYPE' => 'L', 'LIST_TYPE' => 'C', 'VALUES' => [['VALUE' => 'Y', 'XML_ID' => 'Y', 'DEF' => 'N']]],
];
$propertyObject = new CIBlockProperty();
foreach ($propertyDefinitions as $definition) {
    $exists = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $definition['CODE']])->Fetch();
    if ($exists) continue;
    $fields = array_merge([
        'IBLOCK_ID' => $iblockId,
        'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => 'S',
        'MULTIPLE' => 'N',
        'SEARCHABLE' => 'N',
        'FILTRABLE' => 'N',
        'SORT' => 500,
    ], $definition);
    $propertyId = $propertyObject->Add($fields);
    if (!$propertyId) die('Ошибка свойства ' . $definition['CODE'] . ': ' . $propertyObject->LAST_ERROR);
    echo 'Создано свойство: ' . $definition['CODE'] . "\n";
}

$sectionDefinitions = [
    'hero' => ['NAME' => 'Первый экран', 'SORT' => 10],
    'hero-links' => ['NAME' => 'Ссылки первого экрана', 'SORT' => 20],
    'headers' => ['NAME' => 'Заголовки блоков', 'SORT' => 30],
    'services' => ['NAME' => 'Услуги', 'SORT' => 40],
    'process' => ['NAME' => 'Этапы работы', 'SORT' => 50],
];
$sectionIds = [];
$sectionObject = new CIBlockSection();
foreach ($sectionDefinitions as $code => $definition) {
    $existing = CIBlockSection::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $code], false, ['ID'])->Fetch();
    if ($existing) {
        $sectionIds[$code] = (int)$existing['ID'];
        continue;
    }
    $sectionId = (int)$sectionObject->Add([
        'IBLOCK_ID' => $iblockId,
        'CODE' => $code,
        'NAME' => $definition['NAME'],
        'ACTIVE' => 'Y',
        'SORT' => $definition['SORT'],
    ]);
    if (!$sectionId) die('Ошибка раздела ' . $code . ': ' . $sectionObject->LAST_ERROR);
    $sectionIds[$code] = $sectionId;
    echo 'Создан раздел: ' . $code . "\n";
}

$elements = [
    [
        'section' => 'hero', 'code' => 'main-hero', 'name' => 'Ваш Битрикс24 умеет', 'sort' => 10,
        'preview' => 'Создаю модули, интеграции и доработки, которые автоматизируют рутину и подстраивают систему под процессы вашего бизнеса.',
        'props' => [
            'KICKER' => 'Виктор / веб-разработчик', 'TITLE_ACCENT' => 'больше.',
            'LINK_TEXT' => 'Обсудить задачу', 'LINK_URL' => '/contacts/?service=bitrix24',
            'SECOND_LINK_TEXT' => 'Смотреть услуги', 'SECOND_LINK_URL' => '/services/',
            'PROOFS' => ['Под задачи бизнеса', 'С понятной оценкой', 'С передачей результата'],
            'STATUS' => 'автоматизация включена', 'FILENAME' => 'lead-to-bitrix.php',
            'CODE_SAMPLE' => "// Новая заявка → сразу в CRM\n\$lead = CRest::call('crm.lead.add', [\n  'fields' => [\n    'TITLE' => 'Заявка с сайта',\n    'SOURCE_ID' => 'WEB',\n  ],\n]);",
        ],
    ],
    ['section' => 'hero-links', 'code' => 'hero-link-bitrix24', 'name' => 'Модули Битрикс24', 'sort' => 10, 'props' => ['NUMBER' => '01', 'LINK_URL' => '/services/bitrix24/']],
    ['section' => 'hero-links', 'code' => 'hero-link-api', 'name' => 'REST API и интеграции', 'sort' => 20, 'props' => ['NUMBER' => '02', 'LINK_URL' => '/services/#integrations']],
    ['section' => 'hero-links', 'code' => 'hero-link-bitrix', 'name' => 'Разработка 1С-Битрикс', 'sort' => 30, 'props' => ['NUMBER' => '03', 'LINK_URL' => '/services/1c-bitrix/']],
    ['section' => 'hero-links', 'code' => 'hero-link-blog', 'name' => 'Статьи о Битрикс', 'sort' => 40, 'props' => ['NUMBER' => '04', 'LINK_URL' => '/articles/bitriks/']],
    [
        'section' => 'headers', 'code' => 'services-header', 'name' => 'Разработка, которая', 'sort' => 10,
        'preview' => 'Не набор функций ради функций, а решение конкретной задачи: меньше ручных действий, ошибок и разрозненных инструментов.',
        'props' => ['KICKER' => 'Услуги / разработка', 'TITLE_SECOND' => 'снимает рутину.'],
    ],
    [
        'section' => 'headers', 'code' => 'services-note', 'name' => 'Другая задача по Битрикс?', 'sort' => 15,
        'preview' => 'Опишите её — предложу подход к реализации.',
        'props' => ['LINK_TEXT' => 'Рассказать о задаче', 'LINK_URL' => '/contacts/'],
    ],
    [
        'section' => 'headers', 'code' => 'process-header', 'name' => 'От задачи', 'sort' => 20,
        'preview' => 'Без неопределённости: вы знаете, что будет сделано и как проверить результат.',
        'props' => ['KICKER' => 'Прозрачный процесс', 'TITLE_SECOND' => 'до результата.', 'LINK_TEXT' => 'Начать с задачи', 'LINK_URL' => '/contacts/'],
    ],
    [
        'section' => 'services', 'code' => 'service-bitrix24', 'name' => 'Модули для Битрикс24', 'sort' => 10,
        'preview' => 'Проектирую и разрабатываю модули под ваши бизнес-процессы: архитектура, интерфейс, установка и дальнейшее развитие.',
        'props' => ['NUMBER' => '01 / ОСНОВНОЕ НАПРАВЛЕНИЕ', 'ICON' => '{ }', 'LINK_TEXT' => 'Подробнее о модулях', 'LINK_URL' => '/services/bitrix24/', 'FEATURED' => 'Y'],
    ],
    [
        'section' => 'services', 'code' => 'service-integration', 'name' => 'Интеграции и REST API', 'sort' => 20,
        'preview' => 'Связываю сайты, формы, CRM, каталоги и мессенджеры. Данные автоматически попадают туда, где они нужны команде.',
        'props' => ['NUMBER' => '02 / АВТОМАТИЗАЦИЯ', 'ICON' => '↔', 'LINK_TEXT' => 'Настроить обмен', 'LINK_URL' => '/contacts/?service=integration'],
    ],
    [
        'section' => 'services', 'code' => 'service-bitrix', 'name' => 'Доработка 1С-Битрикс', 'sort' => 30,
        'preview' => 'Кастомные компоненты, обработчики, агенты и D7 ORM. Исправление ошибок, технические SEO-доработки и оптимизация.',
        'props' => ['NUMBER' => '03 / РАЗВИТИЕ ПРОЕКТА', 'ICON' => '</>', 'LINK_TEXT' => 'Подробнее о доработке', 'LINK_URL' => '/services/1c-bitrix/'],
    ],
    ['section' => 'process', 'code' => 'step-context', 'name' => 'Знакомимся с задачей', 'sort' => 10, 'preview' => 'Вы описываете процесс и результат, при необходимости присылаете ссылку и скриншоты.', 'props' => []],
    ['section' => 'process', 'code' => 'step-estimate', 'name' => 'Согласовываем решение', 'sort' => 20, 'preview' => 'Я предлагаю реализацию, оцениваю объём, сроки и стоимость. Обычно отвечаю в течение рабочего дня.', 'props' => []],
    ['section' => 'process', 'code' => 'step-development', 'name' => 'Разрабатываем и проверяем', 'sort' => 30, 'preview' => 'Реализую решение, проверяю ключевые сценарии и согласовываю результат с вами.', 'props' => []],
    ['section' => 'process', 'code' => 'step-delivery', 'name' => 'Передаём результат', 'sort' => 40, 'preview' => 'Вы получаете рабочее решение и описание: что сделано, где находится и как использовать.', 'props' => []],
];

$created = 0;
foreach ($elements as $element) {
    $exists = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $element['code']], false, false, ['ID'])->Fetch();
    if ($exists) continue;
    $elementObject = new CIBlockElement();
    $elementId = $elementObject->Add([
        'IBLOCK_ID' => $iblockId,
        'IBLOCK_SECTION_ID' => $sectionIds[$element['section']],
        'CODE' => $element['code'],
        'NAME' => $element['name'],
        'ACTIVE' => 'Y',
        'SORT' => $element['sort'],
        'PREVIEW_TEXT_TYPE' => 'text',
        'PREVIEW_TEXT' => $element['preview'] ?? '',
        'PROPERTY_VALUES' => $element['props'],
    ], false, true, true);
    if (!$elementId) die('Ошибка элемента ' . $element['code'] . ': ' . $elementObject->LAST_ERROR);
    $created++;
    echo 'Создан элемент: ' . $element['code'] . "\n";
}

echo "Готово. Создано новых элементов: {$created}.\n";
echo "ID инфоблока: {$iblockId}. Теперь можно редактировать контент в админке.\n";
echo 'Удалите local/tools/modern_home_install.php после успешной установки.';

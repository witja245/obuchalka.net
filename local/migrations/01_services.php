<?php
/**
 * Миграция: инфоблок «Услуги» (карточки Битрикс24 + 1С-Битрикс).
 * Запуск из корня сайта: php local/migrations/01_services.php
 * Идемпотентна: повторный запуск не дублирует данные (по XML_ID).
 */
$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__, 2);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('iblock')) {
    fwrite(STDERR, "Модуль iblock не установлен\n");
    exit(1);
}

$IBLOCK_TYPE = 'Content';
$IBLOCK_CODE = 'services';

// 1. Инфоблок
$iblockId = 0;
$existing = CIBlock::GetList([], ['TYPE' => $IBLOCK_TYPE, 'CODE' => $IBLOCK_CODE])->Fetch();
if ($existing) {
    $iblockId = (int)$existing['ID'];
    echo "Инфоблок уже существует: ID {$iblockId}\n";
} else {
    $ib = new CIBlock();
    $iblockId = (int)$ib->Add([
        'ACTIVE' => 'Y',
        'NAME' => 'Услуги',
        'CODE' => $IBLOCK_CODE,
        'IBLOCK_TYPE_ID' => $IBLOCK_TYPE,
        'SITE_ID' => ['s1'],
        'SORT' => 100,
        'WORKFLOW' => 'N',
        'LIST_PAGE_URL' => '',
        'DETAIL_PAGE_URL' => '',
        'ELEMENTS_NAME' => 'Услуги',
        'ELEMENT_NAME' => 'Услуга',
    ]);
    if ($iblockId <= 0) {
        fwrite(STDERR, "Ошибка создания инфоблока: {$ib->LAST_ERROR}\n");
        exit(1);
    }
    echo "Создан инфоблок: ID {$iblockId}\n";
}

// 2. Свойство CATEGORY (строка: bitrix24 / bitrix)
$prop = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => 'CATEGORY'])->Fetch();
if (!$prop) {
    $ibp = new CIBlockProperty();
    $ibp->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => 'Категория',
        'CODE' => 'CATEGORY',
        'ACTIVE' => 'Y',
        'PROPERTY_TYPE' => 'S',
        'SORT' => 100,
    ]);
    echo "Свойство CATEGORY создано\n";
}

// 3. Элементы
$services = [
    ['bitrix24', 'Роботы и бизнес-процессы', 'Автоматизация воронок, напоминания, автоответы и маршруты согласования без участия менеджеров.'],
    ['bitrix24', 'REST API и вебхуки', 'Интеграция внешних систем: приём заявок с сайта, отправка данных в 1С, связь с Telegram и мессенджерами.'],
    ['bitrix24', 'Приложения Битрикс24', 'Собственные приложения для маркетплейса или внутренние виджеты, расширяющие типовой функционал.'],
    ['bitrix24', 'Интеграция с 1С', 'Двусторонний обмен: товары, заказы, клиенты и статусы — без ручного переноса данных.'],
    ['bitrix24', 'Телефония и мессенджеры', 'Подключение телефонии, автозвонки, уведомления и обработка обращений из Telegram и WhatsApp.'],
    ['bitrix24', 'Отчёты и аналитика', 'Отчёты и дашборды, чтобы руководитель видел картину продаж в реальном времени.'],
    ['bitrix', 'Компоненты', 'Собственные компоненты и доработка типовых: вывод данных, кеширование, настройки.'],
    ['bitrix', 'Модули', 'Разработка модулей под задачи бизнеса с админ-интерфейсом, событиями и агентами.'],
    ['bitrix', 'Каталог и корзина', 'Доработка торгового каталога: свойства, фильтры, оформление заказа, скидки.'],
    ['bitrix', 'Интеграции', 'Обмен с 1С, платёжными системами, службами доставки и внешними сервисами.'],
    ['bitrix', 'Оптимизация', 'Ускорение загрузки, настройка кеширования и композитного кеша, работа с базой.'],
    ['bitrix', 'Техподдержка', 'Обновления ядра, исправление ошибок и развитие функционала по мере роста проекта.'],
];

$el = new CIBlockElement();
$created = 0;
$skipped = 0;
foreach ($services as $i => [$cat, $title, $desc]) {
    $xmlId = 'service-' . $cat . '-' . ($i % 6 + 1);
    $exists = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, 'XML_ID' => $xmlId], false, false, ['ID'])->Fetch();
    if ($exists) {
        $skipped++;
        continue;
    }
    $ok = $el->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $title,
        'PREVIEW_TEXT' => $desc,
        'ACTIVE' => 'Y',
        'SORT' => ($i % 6) * 10 + 10,
        'XML_ID' => $xmlId,
        'PROPERTY_VALUES' => ['CATEGORY' => $cat],
    ]);
    if ($ok) {
        $created++;
    } else {
        echo "Ошибка: {$title} — {$el->LAST_ERROR}\n";
    }
}
echo "Создано элементов: {$created}, пропущено: {$skipped}\n";
echo "Готово. ID инфоблока: {$iblockId}\n";

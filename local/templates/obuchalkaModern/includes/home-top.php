<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$homeContent = ['hero' => [], 'hero-links' => [], 'headers' => [], 'services' => [], 'process' => []];
if (CModule::IncludeModule('iblock')) {
    $homeIblock = CIBlock::GetList([], ['CODE' => 'modern_home', 'IBLOCK_TYPE_ID' => 'Content', 'CHECK_PERMISSIONS' => 'N'])->GetNext();
    if ($homeIblock) {
        $homeIblockId = (int)$homeIblock['ID'];
        $sectionCodes = [];
        $sections = CIBlockSection::GetList(['SORT' => 'ASC'], ['IBLOCK_ID' => $homeIblockId, 'ACTIVE' => 'Y'], false, ['ID', 'CODE']);
        while ($section = $sections->Fetch()) $sectionCodes[(int)$section['ID']] = $section['CODE'];

        $items = CIBlockElement::GetList(['SORT' => 'ASC', 'ID' => 'ASC'], ['IBLOCK_ID' => $homeIblockId, 'ACTIVE' => 'Y'], false, false, ['ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'IBLOCK_SECTION_ID', 'SORT']);
        while ($item = $items->GetNext()) {
            $sectionCode = $sectionCodes[(int)$item['IBLOCK_SECTION_ID']] ?? '';
            if (!isset($homeContent[$sectionCode])) continue;
            $item['PROPS'] = [];
            $properties = CIBlockElement::GetProperty($homeIblockId, $item['ID'], ['sort' => 'asc'], ['ACTIVE' => 'Y']);
            while ($property = $properties->Fetch()) {
                if ($property['VALUE'] === null || $property['VALUE'] === '') continue;
                $propertyValue = $property['PROPERTY_TYPE'] === 'L' && !empty($property['VALUE_XML_ID'])
                    ? $property['VALUE_XML_ID']
                    : $property['VALUE'];
                if ($property['MULTIPLE'] === 'Y') {
                    $item['PROPS'][$property['CODE']][] = $propertyValue;
                } else {
                    $item['PROPS'][$property['CODE']] = $propertyValue;
                }
            }
            $homeContent[$sectionCode][] = $item;
        }
    }
}

$hero = $homeContent['hero'][0] ?? null;
if (!$hero) {
    require __DIR__ . '/home-top-fallback.php';
    return;
}

$property = static function (array $item, string $code, $default = '') {
    return $item['PROPS'][$code] ?? $default;
};
$text = static function ($value) {
    return htmlspecialcharsbx((string)$value);
};
$headers = [];
foreach ($homeContent['headers'] as $header) $headers[$header['CODE']] = $header;

$servicesHeader = $headers['services-header'] ?? [
    'NAME' => 'Разработка, которая', 'PREVIEW_TEXT' => 'Не набор функций ради функций, а решение конкретной задачи: меньше ручных действий, ошибок и разрозненных инструментов.',
    'PROPS' => ['KICKER' => 'Услуги / разработка', 'TITLE_SECOND' => 'снимает рутину.'],
];
$processHeader = $headers['process-header'] ?? [
    'NAME' => 'От задачи', 'PREVIEW_TEXT' => 'Без неопределённости: вы знаете, что будет сделано и как проверить результат.',
    'PROPS' => ['KICKER' => 'Прозрачный процесс', 'TITLE_SECOND' => 'до результата.', 'LINK_TEXT' => 'Начать с задачи', 'LINK_URL' => '/contacts/'],
];
$servicesNote = $headers['services-note'] ?? [
    'NAME' => 'Другая задача по Битрикс?', 'PREVIEW_TEXT' => 'Опишите её — предложу подход к реализации.',
    'PROPS' => ['LINK_TEXT' => 'Рассказать о задаче', 'LINK_URL' => '/contacts/'],
];
$proofs = $property($hero, 'PROOFS', ['Под задачи бизнеса', 'С понятной оценкой', 'С передачей результата']);
if (!is_array($proofs)) $proofs = [$proofs];
?>
<section class="ob-hero" id="top"><div class="ob-container"><div class="ob-hero__frame"><div class="ob-hero__grid">
    <div class="ob-hero__copy">
        <p class="ob-kicker ob-kicker--lime"><?= $text($property($hero, 'KICKER', 'Виктор / веб-разработчик')) ?></p>
        <h1 class="ob-display"><?= $text($hero['NAME']) ?><? if ($property($hero, 'TITLE_ACCENT')): ?> <span><?= $text($property($hero, 'TITLE_ACCENT')) ?></span><? endif; ?></h1>
        <p class="ob-hero__lead"><?= $text($hero['PREVIEW_TEXT']) ?></p>
        <div class="ob-hero__actions">
            <a class="ob-button" href="<?= $text($property($hero, 'LINK_URL', '/contacts/')) ?>"><?= $text($property($hero, 'LINK_TEXT', 'Обсудить задачу')) ?> →</a>
            <a class="ob-button ob-button--ghost" href="<?= $text($property($hero, 'SECOND_LINK_URL', '/services/')) ?>"><?= $text($property($hero, 'SECOND_LINK_TEXT', 'Смотреть услуги')) ?></a>
        </div>
        <ul class="ob-hero__proof"><? foreach ($proofs as $proof): ?><li><?= $text($proof) ?></li><? endforeach; ?></ul>
    </div>
    <div class="ob-code" aria-label="Пример интеграции с Битрикс24">
        <div class="ob-code__status"><?= $text($property($hero, 'STATUS', 'автоматизация включена')) ?></div>
        <div class="ob-code__window"><div class="ob-code__bar"><span class="ob-code__dot"></span><span class="ob-code__dot"></span><span class="ob-code__dot"></span><span class="ob-code__file"><?= $text($property($hero, 'FILENAME', 'lead-to-bitrix.php')) ?></span><button class="ob-code__copy" type="button" data-copy-target="home-code"><span>Копировать</span></button></div><pre class="language-php" id="home-code"><code class="language-php"><?= $text($property($hero, 'CODE_SAMPLE', "// Новая заявка → сразу в CRM\n\$lead = CRest::call('crm.lead.add', [\n  'fields' => ['TITLE' => 'Заявка с сайта'],\n]);")) ?></code></pre></div>
        <div class="ob-code__flow" aria-hidden="true"><span>САЙТ</span>→<span>МОДУЛЬ</span>→<span>БИТРИКС24</span></div>
    </div>
</div><div class="ob-hero__footer">
    <? foreach ($homeContent['hero-links'] as $link): ?><a class="ob-hero__topic" href="<?= $text($property($link, 'LINK_URL', '#')) ?>"><span><?= $text($property($link, 'NUMBER')) ?></span> <?= $text($link['NAME']) ?></a><? endforeach; ?>
</div></div></div></section>

<section class="ob-section ob-services" id="services"><div class="ob-container">
    <div class="ob-section-head ob-reveal"><div><p class="ob-kicker"><?= $text($property($servicesHeader, 'KICKER')) ?></p><h2 class="ob-section-title"><?= $text($servicesHeader['NAME']) ?><? if ($property($servicesHeader, 'TITLE_SECOND')): ?><br><?= $text($property($servicesHeader, 'TITLE_SECOND')) ?><? endif; ?></h2></div><p><?= $text($servicesHeader['PREVIEW_TEXT']) ?></p></div>
    <div class="ob-services__grid">
    <? foreach ($homeContent['services'] as $service): ?>
        <? $isFeaturedService = $service['CODE'] === 'service-bitrix24' || $property($service, 'FEATURED') === 'Y'; ?>
        <article class="ob-service<?= $isFeaturedService ? ' ob-service--featured' : '' ?> ob-reveal"><div class="ob-service__top"><span class="ob-service__number"><?= $text($property($service, 'NUMBER')) ?></span><span class="ob-service__icon"><?= $text($property($service, 'ICON')) ?></span></div><h3><?= $text($service['NAME']) ?></h3><p><?= $text($service['PREVIEW_TEXT']) ?></p><a class="ob-service__link" href="<?= $text($property($service, 'LINK_URL', '/contacts/')) ?>"><?= $text($property($service, 'LINK_TEXT', 'Подробнее')) ?> →</a></article>
    <? endforeach; ?>
    </div>
    <div class="ob-services__note ob-reveal"><span><strong><?= $text($servicesNote['NAME']) ?></strong> <?= $text($servicesNote['PREVIEW_TEXT']) ?></span><a class="ob-text-link" href="<?= $text($property($servicesNote, 'LINK_URL', '/contacts/')) ?>"><?= $text($property($servicesNote, 'LINK_TEXT', 'Рассказать о задаче')) ?> →</a></div>
</div></section>

<section class="ob-process" id="process"><div class="ob-container"><div class="ob-process__frame ob-reveal">
    <div class="ob-process__intro"><p class="ob-kicker"><?= $text($property($processHeader, 'KICKER')) ?></p><h2 class="ob-section-title"><?= $text($processHeader['NAME']) ?><? if ($property($processHeader, 'TITLE_SECOND')): ?><br><?= $text($property($processHeader, 'TITLE_SECOND')) ?><? endif; ?></h2><p><?= $text($processHeader['PREVIEW_TEXT']) ?></p><a class="ob-button ob-button--outline" href="<?= $text($property($processHeader, 'LINK_URL', '/contacts/')) ?>"><?= $text($property($processHeader, 'LINK_TEXT', 'Начать с задачи')) ?></a></div>
    <ol class="ob-steps"><? foreach ($homeContent['process'] as $step): ?><li class="ob-step"><div><strong><?= $text($step['NAME']) ?></strong><p><?= $text($step['PREVIEW_TEXT']) ?></p></div></li><? endforeach; ?></ol>
</div></div></section>

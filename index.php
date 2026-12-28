<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
global $APPLICATION;
$isModernTemplate = SITE_TEMPLATE_ID === 'obuchalkaModern';
$isNewTemplate = SITE_TEMPLATE_ID === 'obuchalkaNew';
if ($isModernTemplate) {
    $APPLICATION->SetTitle('Разработка модулей для Битрикс24 и доработка 1С-Битрикс');
    $APPLICATION->SetPageProperty('title', 'Разработка модулей для Битрикс24 и доработка 1С-Битрикс | obuchalka.net');
    $APPLICATION->SetPageProperty('description', 'Модули, интеграции и разработка на 1С-Битрикс и Битрикс24. Практические статьи только о платформе Битрикс.');
} else {
    $APPLICATION->SetTitle("Блог веб-разработчика: статьи о 1С-Битрикс и Битрикс24");
    $APPLICATION->SetPageProperty("title", "Статьи о 1С-Битрикс и Битрикс24 — блог веб-разработчика | obuchalka.net");
    $APPLICATION->SetPageProperty("description", "Практические статьи по 1С-Битрикс и Битрикс24: REST API, CRM, D7 и производительность с примерами кода из реальных проектов.");
}

if (class_exists('ObuchalkaSeo')) {
    ObuchalkaSeo::addJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => ObuchalkaSeo::SITE_NAME,
        'url' => ObuchalkaSeo::SITE_URL . '/',
        'inLanguage' => 'ru-RU',
        'author' => ObuchalkaSeo::authorSchema(),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => ObuchalkaSeo::SITE_URL . '/search/index.php?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ]);
    ObuchalkaSeo::addJsonLd([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'Разработка на 1С-Битрикс и Битрикс24 — obuchalka.net',
        'url' => ObuchalkaSeo::SITE_URL . '/',
        'inLanguage' => 'ru-RU',
        'founder' => ObuchalkaSeo::authorSchema(),
        'areaServed' => 'RU',
        'serviceType' => [
            'Разработка модулей для Битрикс24',
            'Интеграции Битрикс24 по REST API',
            'Доработка сайтов на 1С-Битрикс',
        ],
    ]);
}
?>
<? if ($isNewTemplate): ?>
<? require __DIR__ . '/local/templates/obuchalkaNew/includes/home-top.php'; ?>
<? else: ?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"silder_main_card", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.M.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "ID",
			1 => "CODE",
			2 => "XML_ID",
			3 => "NAME",
			4 => "TAGS",
			5 => "SORT",
			6 => "PREVIEW_TEXT",
			7 => "PREVIEW_PICTURE",
			8 => "DETAIL_TEXT",
			9 => "DATE_ACTIVE_FROM",
			10 => "ACTIVE_FROM",
			11 => "DATE_ACTIVE_TO",
			12 => "ACTIVE_TO",
			13 => "SHOW_COUNTER",
			14 => "SHOW_COUNTER_START",
			15 => "IBLOCK_TYPE_ID",
			16 => "IBLOCK_ID",
			17 => "IBLOCK_CODE",
			18 => "IBLOCK_NAME",
			19 => "IBLOCK_EXTERNAL_ID",
			20 => "DATE_CREATE",
			21 => "CREATED_BY",
			22 => "CREATED_USER_NAME",
			23 => "TIMESTAMP_X",
			24 => "MODIFIED_BY",
			25 => "USER_NAME",
			26 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "10",
		"IBLOCK_TYPE" => "Content",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => $isModernTemplate ? "4" : "7",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => $isModernTemplate ? "bitriks" : "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "",
			1 => "ICONS_ATT",
			2 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"COMPONENT_TEMPLATE" => "silder_main_card"
	),
	false
);?>

<? if ($isModernTemplate): ?>
<section class="pt-50 pb-50" id="about"><div class="ob-container ob-reveal"><p class="ob-kicker">Автор / Виктор</p><h2>Разработка для Битрикс —<br>из реальных проектов.</h2><p>Меня зовут Виктор, я веб-разработчик. Создаю модули и интеграции, дорабатываю сайты и помогаю адаптировать платформу под реальные бизнес-процессы.</p><p>Работаю только с 1С-Битрикс и Битрикс24: кастомные компоненты и модули, REST API, обработчики событий, D7 ORM, исправление ошибок и производительность. В блоге публикую практические решения только по этим платформам.</p><a class="ob-text-link" href="/about/">Больше об авторе →</a></div></section>
<? else: ?>
<section class="pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 m-auto">
                <h2 class="mb-20">О чём этот блог</h2>
                <p>obuchalka.net — дневник веб-разработчика. Здесь я записываю решения задач, с которыми сталкиваюсь в работе:
                    доработка сайтов на <a href="/articles/bitriks/">1С-Битрикс</a>, интеграции через REST API Битрикс24,
                    компоненты и модули, события и <a href="/articles/bitriks/">D7 ORM</a>.</p>
                <p>Каждая статья — это рабочий пример кода с объяснением: что делает код, где его разместить и какие
                    подводные камни встречаются на практике. Материалы подойдут и начинающим разработчикам, и тем, кто
                    уже работает с Битриксом и ищет быстрое решение конкретной задачи.</p>
                <p>Новые статьи выходят регулярно — подпишитесь на рассылку, чтобы не пропустить их.
                    Если у вас есть вопрос или тема для разбора, <a href="/contacts/">напишите мне</a>.</p>
            </div>
        </div>
    </div>
</section>
<? endif; ?>
<? endif; ?>

<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>
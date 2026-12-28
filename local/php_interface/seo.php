<?php
/**
 * SEO-хелперы сайта obuchalka.net
 *
 *  - canonical, Open Graph, Twitter Card, JSON-LD в <head> (через отложенный буфер Битрикса,
 *    поэтому данные, заданные компонентами ниже по странице, тоже попадают в head);
 *  - запасной meta description, если страница его не задала;
 *  - 301-редирект со старых адресов статей (/articles/cms-fraemwork/... и т.п.) на актуальные,
 *    если страница отдала 404.
 *
 * Использование в шаблонах/компонентах:
 *   ObuchalkaSeo::set('og:type', 'article');
 *   ObuchalkaSeo::set('image', '/upload/...jpg');
 *   ObuchalkaSeo::set('description', 'Запасное описание');
 *   ObuchalkaSeo::addJsonLd([...]);
 *   ObuchalkaSeo::set('noindex', true);
 */
class ObuchalkaSeo
{
    const SITE_URL = 'https://obuchalka.net';
    const SITE_NAME = 'obuchalka.net — разработка на 1С-Битрикс и Битрикс24';
    const AUTHOR_NAME = 'Виктор';
    const ARTICLES_IBLOCK_ID = 10;
    const ARTICLES_FOLDER = '/articles/';
    const DEFAULT_DESCRIPTION = 'Разработка и доработка на 1С-Битрикс и Битрикс24: модули, интеграции по REST API, кастомные компоненты, D7 ORM. Статьи и практика на obuchalka.net.';
    const DEFAULT_IMAGE = '/local/templates/obuchalkaModern/assets/imgs/theme/logo1.png';

    private static $data = [];
    private static $jsonLd = [];

    public static function set($key, $value)
    {
        self::$data[$key] = $value;
    }

    public static function get($key, $default = null)
    {
        return array_key_exists($key, self::$data) ? self::$data[$key] : $default;
    }

    public static function addJsonLd(array $item)
    {
        self::$jsonLd[] = $item;
    }

    public static function absUrl($url)
    {
        $url = (string)$url;
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        return self::SITE_URL . '/' . ltrim($url, '/');
    }

    /** Очистка строки для атрибутов meta */
    public static function clean($text, $maxLen = 0)
    {
        $text = html_entity_decode(strip_tags((string)$text), ENT_QUOTES, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($maxLen > 0 && mb_strlen($text) > $maxLen) {
            $text = mb_substr($text, 0, $maxLen - 1);
            $space = mb_strrpos($text, ' ');
            if ($space !== false && $space > $maxLen * 0.6) {
                $text = mb_substr($text, 0, $space);
            }
            $text = rtrim($text, " ,.;:-") . '…';
        }
        return $text;
    }

    private static function attr($text)
    {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }

    /** Канонический адрес текущей страницы (без GET-параметров, кроме номера страницы пагинации) */
    public static function getCanonical()
    {
        global $APPLICATION;
        $canonical = self::get('canonical');
        if ($canonical) {
            return self::absUrl($canonical);
        }
        $path = $APPLICATION->GetCurPage(false);
        $query = [];
        foreach ($_GET as $key => $value) {
            if (preg_match('/^PAGEN_\d+$/', (string)$key) && is_scalar($value) && (int)$value > 1) {
                $query[$key] = (int)$value;
            }
        }
        return self::SITE_URL . $path . ($query ? '?' . http_build_query($query) : '');
    }

    /** Колбэк отложенного буфера: вызывается Битриксом в конце генерации страницы */
    public static function renderHead()
    {
        global $APPLICATION;

        $is404 = defined('ERROR_404') && ERROR_404 === 'Y';
        $out = [];

        $title = $APPLICATION->GetPageProperty('title');
        if ($title == '') {
            $title = $APPLICATION->GetTitle();
        }
        $title = self::clean($title);

        $description = self::clean($APPLICATION->GetPageProperty('description'));
        if ($description === '') {
            $description = self::clean(self::get('description', self::DEFAULT_DESCRIPTION), 160);
            $out[] = '<meta name="description" content="' . self::attr($description) . '" />';
        }

        if ($is404 || self::get('noindex')) {
            $out[] = '<meta name="robots" content="noindex, follow" />';
            return implode("\n", $out) . "\n";
        }

        $canonical = self::getCanonical();
        $bitrixCanonical = $APPLICATION->GetPageProperty('canonical');
        // Если на странице уже есть canonical из настроек Битрикса (SEO-шаблоны инфоблока),
        // свой тег не добавляем, чтобы на странице не было двух ссылок rel="canonical".
        if ($bitrixCanonical == '' || $bitrixCanonical === false) {
            $out[] = '<link rel="canonical" href="' . self::attr($canonical) . '" />';
        }
        $image = self::absUrl(self::get('image', self::DEFAULT_IMAGE));

        $out[] = '<meta property="og:locale" content="ru_RU" />';
        $out[] = '<meta property="og:site_name" content="' . self::attr(self::SITE_NAME) . '" />';
        $out[] = '<meta property="og:type" content="' . self::attr(self::get('og:type', 'website')) . '" />';
        $out[] = '<meta property="og:title" content="' . self::attr($title) . '" />';
        $out[] = '<meta property="og:description" content="' . self::attr($description) . '" />';
        $out[] = '<meta property="og:url" content="' . self::attr($canonical) . '" />';
        $out[] = '<meta property="og:image" content="' . self::attr($image) . '" />';
        $out[] = '<meta name="twitter:card" content="summary_large_image" />';

        if (self::get('article:published_time')) {
            $out[] = '<meta property="article:published_time" content="' . self::attr(self::get('article:published_time')) . '" />';
        }
        if (self::get('article:modified_time')) {
            $out[] = '<meta property="article:modified_time" content="' . self::attr(self::get('article:modified_time')) . '" />';
        }

        foreach (self::$jsonLd as $item) {
            $json = json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
            if ($json) {
                $out[] = '<script type="application/ld+json">' . $json . '</script>';
            }
        }

        return implode("\n", $out) . "\n";
    }

    /** Данные об авторе для JSON-LD */
    public static function authorSchema()
    {
        return [
            '@type' => 'Person',
            'name' => self::AUTHOR_NAME,
            'url' => self::SITE_URL . '/about/',
        ];
    }

    /**
     * Обработчик OnEpilog: если страница отдала 404, пробуем найти статью/раздел
     * по последнему сегменту URL (символьному коду) и делаем 301 на актуальный адрес.
     */
    public static function redirectOld404()
    {
        if (!defined('ERROR_404') || ERROR_404 !== 'Y') {
            return;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            return;
        }
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (!is_string($path) || $path === '' || $path === '/' || strpos($path, '/bitrix/') === 0) {
            return;
        }
        if (!\Bitrix\Main\Loader::includeModule('iblock')) {
            return;
        }

        $segments = array_values(array_filter(explode('/', $path), 'strlen'));
        $code = end($segments);
        if (!is_string($code) || !preg_match('/^[a-z0-9_\-]+$/i', $code)) {
            return;
        }

        $url = self::findElementUrl($code);
        if ($url === null) {
            $url = self::findSectionUrl($code);
        }

        if ($url !== null && rtrim($url, '/') !== rtrim($path, '/')) {
            LocalRedirect($url, true, '301 Moved Permanently');
        }
    }

    /** Актуальный URL статьи по символьному коду (шаблон: /articles/#SECTION_CODE#/#ELEMENT_CODE#/) */
    public static function findElementUrl($code)
    {
        $res = \CIBlockElement::GetList(
            [],
            ['IBLOCK_ID' => self::ARTICLES_IBLOCK_ID, '=CODE' => $code, 'ACTIVE' => 'Y'],
            false,
            ['nTopCount' => 1],
            ['ID', 'CODE', 'IBLOCK_SECTION_ID']
        );
        if (!($el = $res->Fetch())) {
            return null;
        }
        if ((int)$el['IBLOCK_SECTION_ID'] <= 0) {
            return null;
        }
        $sec = \CIBlockSection::GetList(
            [],
            ['IBLOCK_ID' => self::ARTICLES_IBLOCK_ID, 'ID' => (int)$el['IBLOCK_SECTION_ID']],
            false,
            ['ID', 'CODE']
        )->Fetch();
        if (!$sec || $sec['CODE'] == '') {
            return null;
        }
        return self::ARTICLES_FOLDER . $sec['CODE'] . '/' . $el['CODE'] . '/';
    }

    /** Актуальный URL раздела по символьному коду (шаблон: /articles/#SECTION_CODE_PATH#/) */
    public static function findSectionUrl($code)
    {
        $sec = \CIBlockSection::GetList(
            [],
            ['IBLOCK_ID' => self::ARTICLES_IBLOCK_ID, '=CODE' => $code, 'ACTIVE' => 'Y'],
            false,
            ['ID', 'CODE']
        )->Fetch();
        if (!$sec) {
            return null;
        }
        $codes = [];
        $chain = \CIBlockSection::GetNavChain(self::ARTICLES_IBLOCK_ID, (int)$sec['ID'], ['ID', 'CODE']);
        while ($item = $chain->Fetch()) {
            if ($item['CODE'] == '') {
                return null;
            }
            $codes[] = $item['CODE'];
        }
        if (!$codes) {
            return null;
        }
        return self::ARTICLES_FOLDER . implode('/', $codes) . '/';
    }
    /**
     * Обработчик OnBeforeProlog: старые пути статей /articles/cms-fraemwork/<раздел>/<код>/
     * отдают 200 (совпадают с шаблоном SECTION_CODE_PATH старой структуры) и создают
     * дубли страниц. Находим актуальный адрес по символьному коду и делаем 301.
     */
    public static function redirectLegacyPaths()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            return;
        }
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (!is_string($path) || !preg_match('#^/articles/cms-fraemwork/(.+?)/?$#', $path, $m)) {
            return;
        }
        if (!\Bitrix\Main\Loader::includeModule('iblock')) {
            return;
        }
        $code = basename($m[1]);
        if (!preg_match('/^[a-z0-9_\-]+$/i', $code)) {
            return;
        }
        $url = self::findElementUrl($code) ?: self::findSectionUrl($code);
        if ($url !== null && rtrim($url, '/') !== rtrim($path, '/')) {
            LocalRedirect($url, true, '301 Moved Permanently');
        }
    }
}

AddEventHandler('main', 'OnBeforeProlog', ['ObuchalkaSeo', 'redirectLegacyPaths']);
AddEventHandler('main', 'OnEpilog', ['ObuchalkaSeo', 'redirectOld404']);

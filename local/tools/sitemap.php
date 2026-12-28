<?php
/**
 * Динамическая карта сайта: https://obuchalka.net/sitemap.xml
 * (.htaccess: RewriteRule ^sitemap\.xml$ /local/tools/sitemap.php)
 *
 * Берёт активные разделы и статьи инфоблока статей, URL строит по шаблонам компонента:
 *   раздел — /articles/#SECTION_CODE_PATH#/
 *   статья — /articles/#SECTION_CODE#/#ELEMENT_CODE#/
 * Результат кешируется на 1 час.
 */
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("STOP_STATISTICS", true);
define("NO_AGENT_CHECK", true);
define("DisableEventsCheck", true);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;

$siteUrl = 'https://obuchalka.net';
$iblockId = 10;
$folder = '/articles/';

$cache = new CPHPCache();
$cacheTime = 3600;
$cacheId = 'obuchalka_sitemap_v2';
$cacheDir = '/obuchalka/sitemap';

if ($cache->InitCache($cacheTime, $cacheId, $cacheDir)) {
    $xml = $cache->GetVars()['xml'];
} else {
    $urls = [];
    $fmt = function ($dateStr) {
        $ts = $dateStr ? MakeTimeStamp($dateStr) : false;
        return $ts ? date('c', $ts) : null;
    };

    // Статические страницы
    $urls[] = ['loc' => $siteUrl . '/', 'lastmod' => null, 'priority' => '1.0'];
    $urls[] = ['loc' => $siteUrl . $folder, 'lastmod' => null, 'priority' => '0.9'];
    foreach (['/about/', '/services/', '/contacts/', '/threads/privacy-policy/'] as $page) {
        if (is_file($_SERVER['DOCUMENT_ROOT'] . $page . 'index.php')) {
            $urls[] = ['loc' => $siteUrl . $page, 'lastmod' => null, 'priority' => '0.3'];
        }
    }

    if (Loader::includeModule('iblock')) {
        // Разделы
        $sections = [];
        $rs = CIBlockSection::GetList(
            ['LEFT_MARGIN' => 'ASC'],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y'],
            false,
            ['ID', 'CODE', 'IBLOCK_SECTION_ID', 'TIMESTAMP_X']
        );
        while ($s = $rs->Fetch()) {
            $sections[(int)$s['ID']] = $s;
        }
        $sectionPath = function ($id) use (&$sections) {
            $codes = [];
            $guard = 0;
            while ($id && isset($sections[$id]) && $guard++ < 20) {
                if ($sections[$id]['CODE'] == '') {
                    return null;
                }
                array_unshift($codes, $sections[$id]['CODE']);
                $id = (int)$sections[$id]['IBLOCK_SECTION_ID'];
            }
            if ($id) {
                return null; // родитель неактивен
            }
            return $codes ? implode('/', $codes) : null;
        };
        foreach ($sections as $id => $s) {
            $path = $sectionPath($id);
            if ($path !== null) {
                $urls[] = ['loc' => $siteUrl . $folder . $path . '/', 'lastmod' => $fmt($s['TIMESTAMP_X']), 'priority' => '0.8'];
            }
        }

        // Статьи
        $rs = CIBlockElement::GetList(
            ['ACTIVE_FROM' => 'DESC'],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'ACTIVE_DATE' => 'Y', 'SECTION_GLOBAL_ACTIVE' => 'Y'],
            false,
            false,
            ['ID', 'CODE', 'IBLOCK_SECTION_ID', 'TIMESTAMP_X']
        );
        $seen = [];
        while ($e = $rs->Fetch()) {
            $sid = (int)$e['IBLOCK_SECTION_ID'];
            if ($e['CODE'] == '' || !$sid || !isset($sections[$sid]) || $sections[$sid]['CODE'] == '') {
                continue;
            }
            $loc = $siteUrl . $folder . $sections[$sid]['CODE'] . '/' . $e['CODE'] . '/';
            if (isset($seen[$loc])) {
                continue;
            }
            $seen[$loc] = true;
            $urls[] = ['loc' => $loc, 'lastmod' => $fmt($e['TIMESTAMP_X']), 'priority' => '0.7'];
        }
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= '  <url><loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . '</loc>';
        if ($u['lastmod']) {
            $xml .= '<lastmod>' . $u['lastmod'] . '</lastmod>';
        }
        $xml .= '<priority>' . $u['priority'] . '</priority></url>' . "\n";
    }
    $xml .= '</urlset>' . "\n";

    if ($cache->StartDataCache()) {
        $cache->EndDataCache(['xml' => $xml]);
    }
}

while (ob_get_level() > 0) {
    ob_end_clean();
}
header('Content-Type: application/xml; charset=utf-8');
echo $xml;
die();

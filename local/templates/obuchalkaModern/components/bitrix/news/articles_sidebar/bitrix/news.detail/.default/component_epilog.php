<?php
/**
 * Эпилог bitrix:news.detail (шаблон .default, шаблон news "articles_sidebar").
 *
 * Выполняется на каждом хите (в том числе при отдаче из кеша компонента) и
 * наполняет <head> данными статьи через ObuchalkaSeo:
 *   - запасной meta description (из превью/текста статьи, если страница не задала свой);
 *   - корректный canonical (актуальный URL статьи, без GET-параметров);
 *   - Open Graph / article:published_time / article:modified_time;
 *   - JSON-LD BlogPosting (разметка статьи для расширенных сниппетов Google и Яндекса).
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arResult */
/** @var array $arParams */

if (!class_exists('ObuchalkaSeo')) {
    return;
}
$elementId = (int)($arResult['ID'] ?? 0);
if ($elementId <= 0) {
    return;
}

// Битрикс: ссылку на статью берём из $arResult['DETAIL_PAGE_URL'], если она есть
$detailUrl = (string)($arResult['DETAIL_PAGE_URL'] ?? '');

// Свежие данные статьи получаем отдельным запросом: эпилог отрабатывает и на кеш-хитах,
// а даты в кешированном $arResult отформатированы для отображения ("3 дек 2026")
$res = CIBlockElement::GetList(
    [],
    ['ID' => $elementId, 'IBLOCK_ID' => (int)($arParams['IBLOCK_ID'] ?: 10), 'ACTIVE' => 'Y'],
    false,
    ['nTopCount' => 1],
    ['ID', 'NAME', 'CODE', 'IBLOCK_SECTION_ID', 'ACTIVE_FROM', 'TIMESTAMP_X', 'PREVIEW_TEXT', 'DETAIL_PICTURE', 'PREVIEW_PICTURE', 'PROPERTY_AUTHOR']
);
$article = $res->Fetch();
if (!$article) {
    return;
}

// --- Картинка статьи (og:image) ---
$pictureId = (int)($article['DETAIL_PICTURE'] ?: $article['PREVIEW_PICTURE']);
if ($pictureId > 0) {
    ObuchalkaSeo::set('image', CFile::GetPath($pictureId));
}

// --- Описание: превью статьи, иначе первые абзацы полного текста ---
$description = trim(strip_tags((string)$article['PREVIEW_TEXT']));
if ($description === '') {
    $resText = CIBlockElement::GetList([], ['ID' => $elementId], false, ['nTopCount' => 1], ['DETAIL_TEXT']);
    $rowText = $resText->Fetch();
    if ($rowText) {
        $description = trim(strip_tags((string)$rowText['DETAIL_TEXT']));
    }
}
if ($description <> '') {
    ObuchalkaSeo::set('description', $description);
}

// --- Даты в формате ISO 8601 ---
$published = null;
$ts = $article['ACTIVE_FROM'] ? MakeTimeStamp((string)$article['ACTIVE_FROM']) : false;
if ($ts) {
    $published = date('c', $ts);
    ObuchalkaSeo::set('article:published_time', $published);
}
$tsMod = $article['TIMESTAMP_X'] ? MakeTimeStamp((string)$article['TIMESTAMP_X']) : false;
if ($tsMod) {
    $modified = date('c', $tsMod);
    ObuchalkaSeo::set('article:modified_time', $modified);
}

// --- Тип и canonical ---
ObuchalkaSeo::set('og:type', 'article');
if ($detailUrl <> '') {
    ObuchalkaSeo::set('canonical', $detailUrl);
}

// --- JSON-LD: BlogPosting + автор ---
$jsonLd = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BlogPosting',
    'headline'        => ObuchalkaSeo::clean($article['NAME']),
    'url'             => ObuchalkaSeo::absUrl($detailUrl ?: ($_SERVER['REQUEST_URI'] ?? '')),
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => ObuchalkaSeo::absUrl($detailUrl)],
    'inLanguage'      => 'ru-RU',
];
if ($published) {
    $jsonLd['datePublished'] = $published;
}
if (!empty($modified)) {
    $jsonLd['dateModified'] = $modified;
}
$jsonLd['author'] = ObuchalkaSeo::authorSchema();
if ($pictureId > 0) {
    $jsonLd['image'] = ObuchalkaSeo::absUrl(CFile::GetPath($pictureId));
}
if ($description <> '') {
    $jsonLd['description'] = ObuchalkaSeo::clean($description, 300);
}
if ($detailUrl <> '') {
    $jsonLd['isPartOf'] = ['@type' => 'Blog', '@id' => ObuchalkaSeo::SITE_URL . '/', 'name' => ObuchalkaSeo::SITE_NAME];
}
ObuchalkaSeo::addJsonLd($jsonLd);

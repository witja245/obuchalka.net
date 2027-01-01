<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<section class="page-hero">
    <div class="page-hero__bg"></div>
    <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span class="sep">/</span><span>Блог</span></nav>
        <h1>Блог о <span class="accent-em">Битрикс</span></h1>
        <p class="page-hero__lead">Статьи только о платформе 1С-Битрикс и Битрикс24: разработка, автоматизация, интеграции и практика.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <?php
        // Теги статей (категории блога) + фильтр по ID (обход поискового индекса)
        $currentTag = (string)($_GET["tag"] ?? "");
        $blogTags = [];
        $matchingIds = [];
        if (CModule::IncludeModule('iblock')) {
            $rsTags = CIBlockElement::GetList([], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ACTIVE" => "Y"], false, false, ["ID", "TAGS"]);
            while ($eTag = $rsTags->GetNext()) {
                $eTags = array_map('trim', explode(",", $eTag["TAGS"]));
                foreach ($eTags as $t) {
                    if ($t !== "") $blogTags[$t] = ($blogTags[$t] ?? 0) + 1;
                }
                if ($currentTag !== "" && in_array($currentTag, $eTags, true)) {
                    $matchingIds[] = (int)$eTag["ID"];
                }
            }
        }
        arsort($blogTags);
        file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/upload/debug_tag.txt", "currentTag=" . bin2hex($currentTag) . " firstTag=" . (array_key_first($blogTags) !== null ? bin2hex(array_key_first($blogTags)) : 'none') . " matching=" . count($matchingIds) . "\n", FILE_APPEND);
        ?>
        <?php if ($blogTags): ?>
        <div class="tags" style="margin-bottom: 36px;">
            <a class="tag<?= $currentTag === '' ? ' is-active' : '' ?>" href="/blog/">Все</a>
            <?php foreach ($blogTags as $tagName => $tagCnt): ?>
                <a class="tag<?= $currentTag === $tagName ? ' is-active' : '' ?>" href="/blog/?tag=<?= urlencode($tagName) ?>"><?= htmlspecialcharsbx($tagName) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php
        $GLOBALS["arrBlogFilter"] = [];
        if ($currentTag !== "") {
            $GLOBALS["arrBlogFilter"]["ID"] = $matchingIds ?: [0];
        }
        $APPLICATION->IncludeComponent(
            "bitrix:news.list",
            "card",
            [
                "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                "NEWS_COUNT" => $arParams["NEWS_COUNT"],
                "SORT_BY1" => $arParams["SORT_BY1"],
                "SORT_ORDER1" => $arParams["SORT_ORDER1"],
                "SORT_BY2" => $arParams["SORT_BY2"],
                "SORT_ORDER2" => $arParams["SORT_ORDER2"],
                "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
                "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
                "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                "IBLOCK_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["news"],
                "SET_TITLE" => $arParams["SET_TITLE"],
                "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                "MESSAGE_404" => $arParams["MESSAGE_404"],
                "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                "SHOW_404" => $arParams["SHOW_404"],
                "FILE_404" => $arParams["FILE_404"],
                "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
                "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                "CACHE_TIME" => $arParams["CACHE_TIME"],
                "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                "DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
                "DISPLAY_NAME" => "Y",
                "DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
                "DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
                "PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
                "ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
                "USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
                "GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
                "FILTER_NAME" => "arrBlogFilter",
                "HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
                "CHECK_DATES" => $arParams["CHECK_DATES"],
            ],
            $component
        );
        ?>
    </div>
</section>

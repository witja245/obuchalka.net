<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
$res = CIBlockSection::GetByID($arResult['VARIABLES']['SECTION_ID']);
if ($ar_res = $res->GetNext())
    $nameSection = $ar_res['NAME'];

// SEO: осмысленный title и description для посадочных страниц разделов
if ($nameSection <> '') {
    $sectionNameEsc = htmlspecialcharsbx($nameSection);
    $APPLICATION->SetPageProperty('title', $sectionNameEsc . ' — статьи и уроки | obuchalka.net');
    $sectionDescription = trim(strip_tags($ar_res['DESCRIPTION'] ?? ''));
    if ($sectionDescription === '') {
        $sectionDescription = 'Статьи и уроки раздела «' . $sectionNameEsc . '»: '
            . 'рабочие примеры кода, разбор ошибок и решения из практики web-разработчика.';
    }
    $APPLICATION->SetPageProperty('description', $sectionDescription);
}
?>
<?php
if (CModule::IncludeModule('iblock')) {
    // Получаем список элементов
    $res = CIBlockElement::GetList(
        array("SHOW_COUNTER" => "DESC"), // сортировка по количеству просмотров (по убыванию)
        array(
            "IBLOCK_ID" => 10, // ID инфоблока
            "ACTIVE" => "Y",   // только активные элементы

        ),
        false,
        array(
            "nTopCount" => 4 // выводим только 5 элементов
        ),
        array(
            "NAME", // название новости
            "PREVIEW_PICTURE", // превью картинка
            "DETAIL_PAGE_URL", // ссылка на детальный просмотр
            "ACTIVE_FROM" // ссылка на детальный просмотр
        )
    );

    // Создаем массив с данными
    while ($ar = $res->GetNext()) {
        $popularNews[] = $ar;
    }
}


?>
<? $APPLICATION->IncludeComponent(
    "bitrix:main.include",
    "",
    array(
        "AREA_FILE_SHOW" => "file",
        "AREA_FILE_SUFFIX" => "inc",
        "EDIT_TEMPLATE" => "",
        "SECTION_NAME" => $nameSection,
        "PATH" => "/include/breadcrumb.php"
    )
); ?>

<div class="pb-50">
    <div class="container">
        <div class="row">
            <? if ($arParams["USE_RSS"] == "Y"): ?>
                <?
                $rss_url = CComponentEngine::makePathFromTemplate($arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["rss_section"], array_map("urlencode", $arResult["VARIABLES"]));
                if (method_exists($APPLICATION, 'addheadstring'))
                    $APPLICATION->AddHeadString('<link rel="alternate" type="application/rss+xml" title="' . $rss_url . '" href="' . $rss_url . '" />');
                ?>
                <a href="<?= $rss_url ?>" title="rss" target="_self"><img alt="RSS"
                                                                          src="<?= $templateFolder ?>/images/gif-light/feed-icon-16x16.gif"
                                                                          border="0" align="right"/></a>
            <? endif ?>

            <? if ($arParams["USE_SEARCH"] == "Y"): ?>
                <?= GetMessage("SEARCH_LABEL") ?><? $APPLICATION->IncludeComponent(
                    "bitrix:search.form",
                    "flat",
                    array(
                        "PAGE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["search"]
                    ),
                    $component
                ); ?>
                <br/>
            <? endif ?>
            <? if ($arParams["USE_FILTER"] == "Y"): ?>
                <? $APPLICATION->IncludeComponent(
                    "bitrix:catalog.filter",
                    "",
                    array(
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "FILTER_NAME" => $arParams["FILTER_NAME"],
                        "FIELD_CODE" => $arParams["FILTER_FIELD_CODE"],
                        "PROPERTY_CODE" => $arParams["FILTER_PROPERTY_CODE"],
                        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                        "CACHE_TIME" => $arParams["CACHE_TIME"],
                        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                        "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                    ),
                    $component
                );
                ?>
                <br/>
            <? endif ?>
            <div class="col-lg-8">
                <? $APPLICATION->IncludeComponent(
                    "bitrix:news.list",
                    "list",
                    array(
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "NEWS_COUNT" => $arParams["NEWS_COUNT"],
                        "SORT_BY1" => $arParams["SORT_BY1"],
                        "SORT_ORDER1" => $arParams["SORT_ORDER1"],
                        "SORT_BY2" => $arParams["SORT_BY2"],
                        "SORT_ORDER2" => $arParams["SORT_ORDER2"],
                        "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
                        "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                        "SET_TITLE" => $arParams["SET_TITLE"],
                        "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                        "MESSAGE_404" => $arParams["MESSAGE_404"],
                        "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                        "SHOW_404" => $arParams["SHOW_404"],
                        "FILE_404" => $arParams["FILE_404"],
                        "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
                        "ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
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
                        "FILTER_NAME" => $arParams["FILTER_NAME"],
                        "HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
                        "CHECK_DATES" => $arParams["CHECK_DATES"],
                        "STRICT_SECTION_CHECK" => $arParams["STRICT_SECTION_CHECK"],

                        "PARENT_SECTION" => $arResult["VARIABLES"]["SECTION_ID"],
                        "PARENT_SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                        "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
                        "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                        "IBLOCK_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["news"],
                    ),
                    $component
                ); ?>
            </div>
            <div class="col-lg-4">

                <div class="widget-area">
                    <?php

                    ?>

                    <? $APPLICATION->IncludeComponent(
                        "bitrix:catalog.section.list",
                        "category_menu_sidebar",
                        array(
                            "ADDITIONAL_COUNT_ELEMENTS_FILTER" => "additionalCountFilter",
                            "ADD_SECTIONS_CHAIN" => "N",
                            "CACHE_FILTER" => "N",
                            "CACHE_GROUPS" => "Y",
                            "CACHE_TIME" => "36000000",
                            "CACHE_TYPE" => "A",
                            "COUNT_ELEMENTS" => "Y",
                            "COUNT_ELEMENTS_FILTER" => "CNT_ACTIVE",
                            "FILTER_NAME" => "sectionsFilter",
                            "HIDE_SECTIONS_WITH_ZERO_COUNT_ELEMENTS" => "Y",
                            "IBLOCK_ID" => "10",
                            "IBLOCK_TYPE" => "Content",
                            "SECTION_CODE" => "",
                            "SECTION_FIELDS" => array(
                                0 => "",
                                1 => "",
                            ),
                            "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
                            "SECTION_URL" => "",
                            "SECTION_USER_FIELDS" => array(
                                0 => "",
                                1 => "",
                            ),
                            "SHOW_PARENT_NAME" => "Y",
                            "TOP_DEPTH" => "2",
                            "VIEW_MODE" => "LINE",
                            "COMPONENT_TEMPLATE" => "category_menu_sidebar"
                        ),
                        false
                    ); ?>
                    <!--                    <div class="sidebar-widget widget-about mb-50 pt-30 pr-30 pb-30 pl-30 bg-white border-radius-5 has-border  wow fadeInUp animated">-->
                    <!--                        <img class="about-author-img mb-25" src="http://via.placeholder.com/300x300" alt="">-->
                    <!--                        <h5 class="mb-20">Hello, I'm Steven</h5>-->
                    <!--                        <p class="font-medium text-muted">Hi, I’m Stenven, a Florida native, who left my career in corporate wealth management six years ago to embark on a summer of soul searching that would change the course of my life forever.</p>-->
                    <!--                        <strong>Follow me: </strong>-->
                    <!--                        <ul class="header-social-network d-inline-block list-inline color-white mb-20">-->
                    <!--                            <li class="list-inline-item"><a class="fb" href="#" target="_blank" title="Facebook"><i class="elegant-icon social_facebook"></i></a></li>-->
                    <!--                            <li class="list-inline-item"><a class="tw" href="#" target="_blank" title="Tweet now"><i class="elegant-icon social_twitter"></i></a></li>-->
                    <!--                            <li class="list-inline-item"><a class="pt" href="#" target="_blank" title="Pin it"><i class="elegant-icon social_pinterest"></i></a></li>-->
                    <!--                        </ul>-->
                    <!--                    </div>-->
                    <!--                  -->
                    <div class="sidebar-widget widget-latest-posts mb-50 wow fadeInUp animated">
                        <div class="widget-header-1 position-relative mb-30">
                            <h5 class="mt-5 mb-30">популярные статьи</h5>
                        </div>
                        <div class="post-block-list post-module-1">
                            <ul class="list-post">
                                <?php foreach ($popularNews as $news): ?>
                                    <?php

                                    if (!empty($news['PREVIEW_PICTURE'])) {
                                        $previevPicture = CFile::GetPath($news['PREVIEW_PICTURE']);
                                    } else {
                                        $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                                    }
                                    ?>
                                    <li class="mb-30 wow fadeInUp animated">
                                        <div class="d-flex bg-white has-border p-25 hover-up transition-normal border-radius-5">
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-15 text-limit-2-row font-medium"><a
                                                            href="<?= $news['DETAIL_PAGE_URL'] ?>"><?= $news['NAME'] ?></a>
                                                </h6>
                                                <div class="entry-meta meta-1 float-left font-x-small text-uppercase">
                                                    <span class="post-on"><?= $news['ACTIVE_FROM'] ?></span>
                                                    <span class="post-by has-dot">
                                                    <?= shortNumber($news['SHOW_COUNTER']) ?>
                                                </span>
                                                </div>
                                            </div>
                                            <div class="post-thumb post-thumb-80 d-flex ml-15 border-radius-5 img-hover-scale overflow-hidden">
                                                <a class="color-white" href="<?= $news['DETAIL_PAGE_URL'] ?>">
                                                    <img src="<?= $previevPicture ?>" alt="<?= $news['NAME'] ?>">
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>

                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


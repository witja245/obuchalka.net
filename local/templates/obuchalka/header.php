<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
    die();

use Bitrix\Main\Page\Asset;
use tags\TagsClass;

$arSelect = array();
$arfilter = array("MODULE_ID" => "iblock");
$arOrder = array("CNT" => "DESC");
$limit = 10;

$tags = TagsClass::getListTags($arSelect, $arfilter, $arOrder, $limit);
global $USER;
global $APPLICATION;
$asset = Asset::getInstance();
?>

<?

$asset = Asset::getInstance();
?>
<!DOCTYPE HTML>
<html lang="ru">

<head>
    <? $APPLICATION->ShowHead(); ?>

    <!-- Identity -->
    <title><? $APPLICATION->ShowTitle() ?></title>
    <?php
    $asset->addString('<meta name="viewport" content="width=device-width, initial-scale=1" />');
    $asset->addString('<link rel="shortcut icon" href="/local/templates/obuchalka/favicon.ico" type="image/x-icon" />');
    ?>

    <!-- Vendor Style Sheet -->
    <?php

    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/preloader.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/font-family.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/font-awesome.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/menu-engine.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/menu-grid.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/bootstrap.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/swiper.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/dynamic-slider.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/bricklayer.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/lightbox.min.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/vendor/aos.min.css");

    /**Main Style Sheet **/
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/theme.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/core.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/main.css");
    $asset->addCss(DEFAULT_TEMPLATE_MAIN_PATH . "/assets/css/prism.css");
//    $asset->addCss(DEFAULT_PLUGIN_PATH."/highlight/styles/default.css");
//    $asset->addCss(DEFAULT_PLUGIN_PATH."/highlight/styles/sunburst.css");
    ?>

</head>

<body class="shock-body bg-color white">
<? $APPLICATION->ShowPanel() ?>
<!-- Header -->
<header id="header" class="shock-header">
    <!-- Navbar -->
    <nav id="navbar" class="navbar navbar-fixed navbar-expand-lg fixed-on-scroll scheme-4 primary">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="/">
                <!-- <div class="site-title">Site Title</div> -->
                <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/logo.png"
                     data-logo-alt="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/logo.png"
                     data-logo-mobile="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/logo.png" alt="obuchalka.net"
                     class="logo">
                <span class="logo-after-text">OBUCHALKA</span>
            </a>
            <!-- Responsive menu toggle -->
            <button class="navbar-toggler collapsed" data-bs-target="#navbar-items" data-bs-toggle="collapse"
                    aria-expanded="false">
            <span class="navbar-toggler-icon">
              <span class="line"></span>
              <span class="line"></span>
              <span class="line"></span>
            </span>
            </button>
            <!-- Navbar links -->
            <div id="navbar-items" class="collapse navbar-collapse focus-trigger">
                <!-- Responsive search form -->
                <?$APPLICATION->IncludeComponent("bitrix:search.title", "mobail_search_header", Array(
                    "CATEGORY_0" => "",	// Ограничение области поиска
                    "CATEGORY_0_TITLE" => "",	// Название категории
                    "CHECK_DATES" => "N",	// Искать только в активных по дате документах
                    "CONTAINER_ID" => "title-search",	// ID контейнера, по ширине которого будут выводиться результаты
                    "INPUT_ID" => "title-search-input",	// ID строки ввода поискового запроса
                    "NUM_CATEGORIES" => "1",	// Количество категорий поиска
                    "ORDER" => "date",	// Сортировка результатов
                    "PAGE" => "#SITE_DIR#search/index.php",	// Страница выдачи результатов поиска (доступен макрос #SITE_DIR#)
                    "SHOW_INPUT" => "Y",	// Показывать форму ввода поискового запроса
                    "SHOW_OTHERS" => "N",	// Показывать категорию "прочее"
                    "TOP_COUNT" => "5",	// Количество результатов в каждой категории
                    "USE_LANGUAGE_GUESS" => "Y",	// Включить автоопределение раскладки клавиатуры
                ),
                    false
                );?>
                <? $APPLICATION->IncludeComponent(
                    "bitrix:menu",
                    "menu",
                    array(
                        "ALLOW_MULTI_SELECT" => "N",
                        "CHILD_MENU_TYPE" => "top_menu",
                        "DELAY" => "N",
                        "MAX_LEVEL" => "2",
                        "MENU_CACHE_GET_VARS" => array(),
                        "MENU_CACHE_TIME" => "3600",
                        "MENU_CACHE_TYPE" => "N",
                        "MENU_CACHE_USE_GROUPS" => "Y",
                        "ROOT_MENU_TYPE" => "top_menu",
                        "USE_EXT" => "Y",
                        "COMPONENT_TEMPLATE" => "menu"
                    ),
                    false
                ); ?>

                <!-- Link -->


                <ul class="navbar-nav navbar-icons">
                    <li class="nav-item dropdown has-megamenu hover d-only-desktop">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-magnifying-glass icon"></i>
                        </a>
                        <div class="dropdown-menu megamenu animate fade-down focus-trigger" role="menu">
                            <div class="container">
                                <div class="section-inner-expanded">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <div class="megamenu-item">
                                                <h6 class="title">Популярные поисковые запросы</h6>
                                                <!-- Tag Cloud -->
                                                <div class="tag-cloud">
                                                    <?php foreach ($tags as $tag){ ?>
                                                        <a href="/search/index.php?tags=<?= $tag["NAME"] ?>" class="link">
                                                            <span class="badge outline gray-50 primary-hover">
                                                                <span class="badge-text gray white-hover"><?=$tag['NAME']?></span>
                                                            </span>
                                                        </a>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="megamenu-item">
                                                <h6 class="title">
                                                    <mark class="animated-underline accent active">Что Вы ищете?
                                                    </mark>
                                                </h6>
                                                <!-- Form -->
                                                <?$APPLICATION->IncludeComponent("bitrix:search.title", "search_header", Array(
                                                    "CATEGORY_0" => "",	// Ограничение области поиска
                                                    "CATEGORY_0_TITLE" => "",	// Название категории
                                                    "CHECK_DATES" => "N",	// Искать только в активных по дате документах
                                                    "CONTAINER_ID" => "title-search",	// ID контейнера, по ширине которого будут выводиться результаты
                                                    "INPUT_ID" => "title-search-input",	// ID строки ввода поискового запроса
                                                    "NUM_CATEGORIES" => "1",	// Количество категорий поиска
                                                    "ORDER" => "date",	// Сортировка результатов
                                                    "PAGE" => "#SITE_DIR#search/index.php",	// Страница выдачи результатов поиска (доступен макрос #SITE_DIR#)
                                                    "SHOW_INPUT" => "Y",	// Показывать форму ввода поискового запроса
                                                    "SHOW_OTHERS" => "N",	// Показывать категорию "прочее"
                                                    "TOP_COUNT" => "5",	// Количество результатов в каждой категории
                                                    "USE_LANGUAGE_GUESS" => "Y",	// Включить автоопределение раскладки клавиатуры
                                                ),
                                                    false
                                                );?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <?php if ($USER->IsAuthorized()) { ?>
                        <li class="nav-item dropdown hover">
                            <a href="" class="nav-link dropdown-toggle has-icon" data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <i class="fa-sharp fa-solid fa-user-tie"></i>
                                <svg xmlns="http://www.w3.org/2000/svg" width="512" height="512"
                                     viewBox="0 0 512 512" class="image-icon dropdown-icon"><title>obuchalka.net</title>
                                    <polyline points="112 184 256 328 400 184"
                                              style="fill:none;stroke:inherit;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"></polyline>
                                </svg>
                            </a>
                            <ul class="dropdown-menu animate fade-down">
                                <li class="nav-item">
                                    <a href="/personal/" class="nav-link">
                                        <span class="text">Личный кабинет</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/?logout=yes" class="nav-link"><span class="text">Выйти</span>

                                    </a>
                                </li>

                            </ul>
                        </li>
                    <?php } else { ?>
                        <!-- Cart icon -->
                        <li class="nav-item hover-up-down">
                            <a href="/auth/" class="nav-link has-counter-badge">
                                <i class="fa-sharp fa-solid fa-right-to-bracket"></i>
                                <!--                            <div class="counter-badge">5</div>-->
                                <span class="d-only-mobile ms-05">Войти</span>
                            </a>
                        </li>

                    <?php } ?>


                </ul>

            </div>
        </div>
    </nav>
</header>


<!-- Main -->
<?php
$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$uri = new \Bitrix\Main\Web\Uri($request->getRequestUri());
$query = $uri->getQuery();

?>
<main id="main" class="shock-main bg-color gray-10 ms-auto">

    <?php if ($APPLICATION->GetCurUri() == "/" || $APPLICATION->GetCurUri() == "/?" . $query) { ?>

        <?php $APPLICATION->IncludeComponent("bitrix:news.detail", "main_banner", array(
            "ACTIVE_DATE_FORMAT" => "d.m.Y",    // Формат показа даты
            "ADD_ELEMENT_CHAIN" => "N",    // Включать название элемента в цепочку навигации
            "ADD_SECTIONS_CHAIN" => "Y",    // Включать раздел в цепочку навигации
            "AJAX_MODE" => "N",    // Включить режим AJAX
            "AJAX_OPTION_ADDITIONAL" => "",    // Дополнительный идентификатор
            "AJAX_OPTION_HISTORY" => "N",    // Включить эмуляцию навигации браузера
            "AJAX_OPTION_JUMP" => "N",    // Включить прокрутку к началу компонента
            "AJAX_OPTION_STYLE" => "Y",    // Включить подгрузку стилей
            "BROWSER_TITLE" => "-",    // Установить заголовок окна браузера из свойства
            "CACHE_GROUPS" => "Y",    // Учитывать права доступа
            "CACHE_TIME" => "36000000",    // Время кеширования (сек.)
            "CACHE_TYPE" => "A",    // Тип кеширования
            "CHECK_DATES" => "Y",    // Показывать только активные на данный момент элементы
            "DETAIL_URL" => "",    // URL страницы детального просмотра (по умолчанию - из настроек инфоблока)
            "DISPLAY_BOTTOM_PAGER" => "Y",    // Выводить под списком
            "DISPLAY_DATE" => "Y",    // Выводить дату элемента
            "DISPLAY_NAME" => "Y",    // Выводить название элемента
            "DISPLAY_PICTURE" => "Y",    // Выводить детальное изображение
            "DISPLAY_PREVIEW_TEXT" => "Y",    // Выводить текст анонса
            "DISPLAY_TOP_PAGER" => "N",    // Выводить над списком
            "ELEMENT_CODE" => "",    // Код новости
            "ELEMENT_ID" => 557,    // ID новости
            "FIELD_CODE" => array(    // Поля
                0 => "",
                1 => "",
            ),
            "IBLOCK_ID" => "22",    // Код информационного блока
            "IBLOCK_TYPE" => "banner",    // Тип информационного блока (используется только для проверки)
            "IBLOCK_URL" => "",    // URL страницы просмотра списка элементов (по умолчанию - из настроек инфоблока)
            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",    // Включать инфоблок в цепочку навигации
            "MESSAGE_404" => "",    // Сообщение для показа (по умолчанию из компонента)
            "META_DESCRIPTION" => "-",    // Установить описание страницы из свойства
            "META_KEYWORDS" => "-",    // Установить ключевые слова страницы из свойства
            "PAGER_BASE_LINK_ENABLE" => "N",    // Включить обработку ссылок
            "PAGER_SHOW_ALL" => "N",    // Показывать ссылку "Все"
            "PAGER_TEMPLATE" => ".default",    // Шаблон постраничной навигации
            "PAGER_TITLE" => "Страница",    // Название категорий
            "PROPERTY_CODE" => array(    // Свойства
                0 => "",
                1 => "",
            ),
            "SET_BROWSER_TITLE" => "Y",    // Устанавливать заголовок окна браузера
            "SET_CANONICAL_URL" => "N",    // Устанавливать канонический URL
            "SET_LAST_MODIFIED" => "N",    // Устанавливать в заголовках ответа время модификации страницы
            "SET_META_DESCRIPTION" => "Y",    // Устанавливать описание страницы
            "SET_META_KEYWORDS" => "Y",    // Устанавливать ключевые слова страницы
            "SET_STATUS_404" => "N",    // Устанавливать статус 404
            "SET_TITLE" => "Y",    // Устанавливать заголовок страницы
            "SHOW_404" => "N",    // Показ специальной страницы
            "STRICT_SECTION_CHECK" => "N",    // Строгая проверка раздела для показа элемента
            "USE_PERMISSIONS" => "N",    // Использовать дополнительное ограничение доступа
            "USE_SHARE" => "N",    // Отображать панель соц. закладок
        ),
            false
        ); ?>
    <?php } else { ?>


    <?php } ?>

<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;

global $USER, $APPLICATION;
$asset = Asset::getInstance();
$currentPage = $APPLICATION->GetCurPage();
$isHomePage = in_array($currentPage, ['/', '/index.php'], true);
$isActive = static function ($path) use ($currentPage) {
    return $currentPage === $path || ($path !== '/' && strpos($currentPage, $path) === 0);
};
?>
<!doctype html>
<html class="no-js" lang="ru">
<head>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=114933830', 'ym');

        ym(114933830, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/114933830" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
    <? $APPLICATION->ShowHead(); ?>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <? if (class_exists('ObuchalkaSeo')) { $APPLICATION->AddBufferContent(['ObuchalkaSeo', 'renderHead']); } ?>
    <?
    $asset->addString('<meta name="viewport" content="width=device-width, initial-scale=1" />');
    $faviconVersion = '20261206';
    $asset->addString('<link rel="icon" href="' . SITE_TEMPLATE_PATH . '/assets/imgs/theme/favicon.svg?v=' . $faviconVersion . '" type="image/svg+xml" sizes="any">');
    $asset->addString('<link rel="alternate icon" href="' . SITE_TEMPLATE_PATH . '/assets/imgs/theme/favicon-32.png?v=' . $faviconVersion . '" type="image/png" sizes="32x32">');
    $asset->addString('<link rel="apple-touch-icon" href="' . SITE_TEMPLATE_PATH . '/assets/imgs/theme/apple-touch-icon.png?v=' . $faviconVersion . '" sizes="180x180">');
    $asset->addString('<link rel="manifest" href="' . SITE_TEMPLATE_PATH . '/assets/imgs/theme/site.webmanifest?v=' . $faviconVersion . '">');
    $asset->addString('<meta name="theme-color" content="#14221d">');
    $asset->addString('<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/style.css');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/vendor/font-awesome.min.css');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/widgets.css');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/responsive.css');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/vendor/prism.css');
    $modernCssFile = $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/assets/css/modern.css';
    $modernCssVersion = is_file($modernCssFile) ? filemtime($modernCssFile) : '1';
    $asset->addString('<link rel="stylesheet" href="' . SITE_TEMPLATE_PATH . '/assets/css/modern.css?v=' . $modernCssVersion . '">');
    ?>
    <script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
</head>
<body class="shock-body ob-body">
<? $APPLICATION->ShowPanel(); ?>
<a class="ob-sr-only" href="#main">Перейти к содержимому</a>
<div class="ob-scroll-progress" aria-hidden="true"></div>
<header class="ob-header">
    <div class="ob-container ob-header__inner">
        <a class="ob-logo" href="/" aria-label="Обучалка — на главную"><span class="ob-logo__mark" aria-hidden="true">о_</span><span class="ob-logo__text">обучалка<span style="color:#849087">.net</span><small>1С-Битрикс / Битрикс24</small></span></a>
        <nav class="ob-nav" aria-label="Основное меню">
            <a href="/services/"<? if ($isActive('/services/')): ?> aria-current="page"<? endif; ?>>Услуги</a>
            <a href="/services/bitrix24/"<? if ($isActive('/services/bitrix24/')): ?> aria-current="page"<? endif; ?>>Битрикс24</a>
            <a href="/services/1c-bitrix/"<? if ($isActive('/services/1c-bitrix/')): ?> aria-current="page"<? endif; ?>>1С-Битрикс</a>
            <a href="/articles/bitriks/"<? if ($isActive('/articles/')): ?> aria-current="page"<? endif; ?>>Блог</a>
            <a href="/about/"<? if ($isActive('/about/')): ?> aria-current="page"<? endif; ?>>Об авторе</a>
        </nav>
        <div class="ob-header__actions">
            <button class="ob-icon-button" type="button" data-search-open aria-label="Открыть поиск"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg></button>
            <? if ($USER->IsAuthorized()): ?><a class="ob-login" href="/personal/"><?= htmlspecialcharsbx($USER->GetFullName()) ?></a><? endif; ?>
            <a class="ob-button ob-header__cta" href="/contacts/">Обсудить задачу<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            <button class="ob-icon-button ob-menu-toggle" type="button" aria-expanded="false" aria-controls="ob-mobile-nav" aria-label="Открыть меню"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg></button>
        </div>
    </div>
    <nav class="ob-mobile-nav" id="ob-mobile-nav" aria-label="Мобильное меню" hidden><div class="ob-container ob-mobile-nav__inner"><a href="/services/">Услуги</a><a href="/services/bitrix24/">Битрикс24</a><a href="/services/1c-bitrix/">1С-Битрикс</a><a href="/articles/bitriks/">Блог</a><a href="/about/">Об авторе</a><? if ($USER->IsAuthorized()): ?><a href="/personal/">Личный кабинет</a><? endif; ?><a class="ob-button" href="/contacts/">Обсудить задачу</a></div></nav>
</header>
<dialog class="ob-search" id="ob-search" aria-labelledby="search-title"><div class="ob-search__head"><strong id="search-title">Поиск по статьям о Битрикс</strong><button class="ob-icon-button" type="button" data-search-close aria-label="Закрыть поиск"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m6 6 12 12M18 6 6 18"></path></svg></button></div><div class="ob-search__body"><form class="ob-search__form" action="/search/index.php" method="get"><label class="ob-sr-only" for="global-search">Что нужно найти?</label><input id="global-search" name="q" type="search" placeholder="Например, CRM, D7 или события" required><button class="ob-button ob-button--dark" type="submit">Найти</button></form><p class="ob-search__hint">Enter — найти · Esc — закрыть · Ctrl+K — открыть поиск</p></div></dialog>
<main class="ob-main" id="main">
<? if ($isHomePage) { require __DIR__ . '/includes/home-top.php'; } ?>

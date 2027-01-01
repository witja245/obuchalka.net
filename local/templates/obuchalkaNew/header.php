<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;

global $USER, $APPLICATION;
$asset = Asset::getInstance();
$currentPage = $APPLICATION->GetCurPage();

$pageKey = 'home';
if (strpos($currentPage, '/services/') === 0) {
    $pageKey = 'services';
} elseif (strpos($currentPage, '/blog/') === 0) {
    $pageKey = 'blog';
} elseif (strpos($currentPage, '/about/') === 0) {
    $pageKey = 'about';
} elseif (strpos($currentPage, '/contacts/') === 0) {
    $pageKey = 'contacts';
}
?>
<!doctype html>
<html lang="ru">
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
    $asset->addString('<meta name="viewport" content="width=device-width, initial-scale=1.0" />');
    $asset->addString('<meta name="theme-color" content="#2457f5">');
    $asset->addString('<link rel="icon" href="' . SITE_TEMPLATE_PATH . '/assets/img/favicon.svg" type="image/svg+xml">');
    $asset->addString('<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
    $asset->addString('<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">');
    $asset->addCss(SITE_TEMPLATE_PATH . '/assets/css/style.css');
    ?>
    <script>try{var t=localStorage.getItem('obuchalka-theme');if(!t&&matchMedia('(prefers-color-scheme: dark)').matches)t='dark';if(t)document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>
</head>
<body data-page="<?= $pageKey ?>">
<? $APPLICATION->ShowPanel(); ?>
<header class="header">
    <div class="container header__inner">
        <a class="logo" href="/" aria-label="Coderly — на главную">
            <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 8 3 12l4 4"/><path d="m17 8 4 4-4 4"/><path d="m14 5-4 14"/></svg></span>
            <span class="logo__text"><span class="logo__name">coderly<span>.ru</span></span><span class="logo__tag">разработка и автоматизация</span></span>
        </a>
        <nav class="nav" aria-label="Основное меню">
            <a class="nav__link<?= $pageKey === 'home' ? ' is-active' : '' ?>" href="/"<?= $pageKey === 'home' ? ' aria-current="page"' : '' ?>>Главная</a>
            <a class="nav__link<?= $pageKey === 'services' ? ' is-active' : '' ?>" href="/services/"<?= $pageKey === 'services' ? ' aria-current="page"' : '' ?>>Услуги</a>
            <a class="nav__link<?= $pageKey === 'blog' ? ' is-active' : '' ?>" href="/blog/"<?= $pageKey === 'blog' ? ' aria-current="page"' : '' ?>>Блог</a>
            <a class="nav__link<?= $pageKey === 'about' ? ' is-active' : '' ?>" href="/about/"<?= $pageKey === 'about' ? ' aria-current="page"' : '' ?>>Об авторе</a>
            <a class="nav__link<?= $pageKey === 'contacts' ? ' is-active' : '' ?>" href="/contacts/"<?= $pageKey === 'contacts' ? ' aria-current="page"' : '' ?>>Контакты</a>
        </nav>
        <div class="header__cta"><a class="btn btn--primary" href="/contacts/">Обсудить задачу</a></div>
        <button class="search-toggle" type="button" data-search-open aria-label="Открыть поиск">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
        </button>
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Переключить тему">
            <svg class="theme-toggle__sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            <svg class="theme-toggle__moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
        </button>
        <button class="burger" type="button" aria-label="Открыть меню" data-burger>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
</header>
<nav class="mobile-nav" aria-label="Мобильное меню" data-mobile-nav>
    <a class="mobile-nav__link<?= $pageKey === 'home' ? ' is-active' : '' ?>" href="/">Главная</a>
    <a class="mobile-nav__link<?= $pageKey === 'services' ? ' is-active' : '' ?>" href="/services/">Услуги</a>
    <a class="mobile-nav__link<?= $pageKey === 'blog' ? ' is-active' : '' ?>" href="/blog/">Блог</a>
    <a class="mobile-nav__link<?= $pageKey === 'about' ? ' is-active' : '' ?>" href="/about/">Об авторе</a>
    <a class="mobile-nav__link<?= $pageKey === 'contacts' ? ' is-active' : '' ?>" href="/contacts/">Контакты</a>
    <a class="btn btn--primary btn--block" href="/contacts/">Обсудить задачу</a>
</nav>
<main>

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
?>
<div class="article-head">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span class="sep">/</span><a href="/blog/">Блог</a><span class="sep">/</span><span><?= $arResult["NAME"] ?></span></nav>
        <div class="article-head__meta">
            <?php if (!empty($arResult["DISPLAY_ACTIVE_FROM"])): ?><span><?= $arResult["DISPLAY_ACTIVE_FROM"] ?></span><?php endif; ?>
            <?php if (!empty($arResult["TAGS"])): ?><span class="dot"></span><span><?= $arResult["TAGS"] ?></span><?php endif; ?>
        </div>
        <h1><?= $arResult["NAME"] ?></h1>
        <?php if (!empty($arResult["PREVIEW_TEXT"])): ?><p class="article-head__lead"><?= $arResult["PREVIEW_TEXT"] ?></p><?php endif; ?>
    </div>
</div>
<div class="container">
    <div class="article-layout">
        <article class="article-body">
            <?= $arResult["DETAIL_TEXT"] ?>
        </article>
        <aside class="toc" aria-label="Содержание статьи">
            <h2 class="toc__title">В этой статье</h2>
            <ol class="toc__list"></ol>
            <div class="toc__cta">
                <p>Нужна доработка на 1С-Битрикс или Битрикс24?</p>
                <a href="/contacts/">Обсудить задачу →</a>
            </div>
        </aside>
    </div>
</div>

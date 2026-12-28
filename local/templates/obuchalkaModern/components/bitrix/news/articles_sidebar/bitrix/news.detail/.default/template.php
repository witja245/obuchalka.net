<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arResult */
use Obuchalka\Comments\CommentsTable as Comments;
$this->setFrameMode(true);
$countComments = 0;
if (IsModuleInstalled('obuchalka.comments')) {
    CModule::IncludeModule('obuchalka.comments');
    $countComments = (int)Comments::getCount(['ELEMENT_ID' => (int)$arResult['ID']]);
}
$tags = array_filter(array_map('trim', explode(',', (string)$arResult['TAGS'])));
$detailPicSrc = '';
if (!empty($arResult['DETAIL_PICTURE']['SRC'])) {
    $detailPicSrc = $arResult['DETAIL_PICTURE']['SRC'];
} elseif (!empty($arResult['DETAIL_PICTURE']['ID'])) {
    $detailPicSrc = CFile::GetPath((int)$arResult['DETAIL_PICTURE']['ID']);
} elseif (!empty($arResult['DETAIL_PICTURE'])) {
    $detailPicSrc = CFile::GetPath((int)$arResult['DETAIL_PICTURE']);
}
$commentLabel = num_word($countComments, ['комментарий','комментария','комментариев']);
?>
<header class="ob-article-header"><div class="ob-container"><ol class="ob-breadcrumbs"><li><a href="/">Главная</a></li><li><a href="/articles/bitriks/">Блог</a></li><li aria-current="page">Битрикс</li></ol><div class="ob-article-header__inner"><p class="ob-kicker ob-kicker--lime">1С-Битрикс / Битрикс24</p><h1><?= htmlspecialcharsbx($arResult['NAME']) ?></h1><? if ($arResult['PREVIEW_TEXT']): ?><p class="ob-article-header__lead"><?= htmlspecialcharsbx(trim(strip_tags((string)$arResult['PREVIEW_TEXT']))) ?></p><? endif; ?><div class="ob-article-author"><a class="ob-article-author__avatar" href="/about/" aria-label="Об авторе Викторе">В</a><div><a href="/about/"><strong>Виктор · веб-разработчик</strong></a><span><?= htmlspecialcharsbx($arResult['DATE_ACTIVE_FROM']) ?> · <a href="#comments"><?= htmlspecialcharsbx($commentLabel) ?></a></span></div></div></div></div></header>
<div class="ob-article-body" id="article-content"><div class="ob-container ob-article-layout">
    <article class="ob-article-content" data-article-body>
        <? if ($detailPicSrc): ?><figure><img src="<?= htmlspecialcharsbx($detailPicSrc) ?>" alt="<?= htmlspecialcharsbx($arResult['NAME']) ?>" width="745" loading="eager"></figure><? endif; ?>
        <?= $arResult['DETAIL_TEXT'] ?>
        <? if ($tags): ?><div class="ob-article-tags"><? foreach ($tags as $tag): ?><a href="/search/index.php?tags=<?= rawurlencode(htmlspecialcharsback($tag)) ?>" rel="tag nofollow"># <?= htmlspecialcharsbx($tag) ?></a><? endforeach; ?></div><? endif; ?>
    </article>
    <aside class="ob-toc" data-article-toc aria-label="Содержание статьи"><h2 class="ob-toc__title">В этой статье</h2><ol data-article-toc-list></ol><div class="ob-toc__cta"><p>Нужна разработка или доработка на Битрикс?</p><a href="/contacts/">Обсудить задачу →</a></div></aside>
</div></div>

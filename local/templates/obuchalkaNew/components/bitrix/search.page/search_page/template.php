<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { die(); }
/** @var array $arResult */
/** @var array $arParams */
$query = (string)($arResult['REQUEST']['~QUERY'] ?? '');
$navResult = isset($arResult['NAV_RESULT']) ? $arResult['NAV_RESULT'] : null;
?>
<form class="search-bar" action="/search/" method="get">
    <input name="q" type="search" placeholder="Например, D7 ORM, роботы, события" autocomplete="off" value="<?= htmlspecialcharsbx($query) ?>" />
    <button class="btn btn--primary" type="submit">Найти</button>
</form>

<?php if ($query !== ''): ?>
    <p class="search-result-count">Найдено: <strong><?= $navResult ? (int)$navResult->SelectedRowsCount() : 0 ?></strong> результатов</p>
<?php endif; ?>

<?php if (!empty($arResult['SEARCH'])): ?>
<div class="grid grid--2">
    <?php foreach ($arResult['SEARCH'] as $arItem): ?>
        <article class="card blog-card">
            <div class="blog-card__body">
                <?php if (!empty($arItem['DATE_CHANGE'])): ?><div class="blog-card__meta"><?= FormatDate("j M Y", MakeTimeStamp($arItem['DATE_CHANGE'])) ?></div><?php endif; ?>
                <h3 class="blog-card__title"><a href="<?= $arItem['URL'] ?>"><?= $arItem['TITLE_FORMATED'] ?></a></h3>
                <?php if (!empty($arItem['BODY_FORMATED'])): ?><p class="blog-card__excerpt"><?= $arItem['BODY_FORMATED'] ?></p><?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php elseif ($query !== ''): ?>
    <div class="search-empty"><p>По вашему запросу ничего не найдено. Попробуйте другое слово — например, «D7 ORM», «роботы» или «события».</p></div>
<?php endif; ?>

<?php if ($navResult && $navResult->NavPageCount > 1): ?>
<?php
    $params = [];
    if ($query !== '') $params['q'] = $query;
    if (!empty($_GET['where'])) $params['where'] = $_GET['where'];
    $qs = http_build_query($params);
    $sep = $qs !== '' ? '&' : '';
?>
<div class="pagination">
    <?php if ($navResult->NavPageNomer > 1): ?>
        <a class="btn btn--ghost" href="/search/?<?= $qs ?><?= $sep ?>PAGEN_<?= $navResult->NavNum ?>=<?= $navResult->NavPageNomer - 1 ?>">← Назад</a>
    <?php endif; ?>
    <span class="pagination__pages"><?= (int)$navResult->NavPageNomer ?> из <?= (int)$navResult->NavPageCount ?></span>
    <?php if ($navResult->NavPageNomer < $navResult->NavPageCount): ?>
        <a class="btn btn--primary" href="/search/?<?= $qs ?><?= $sep ?>PAGEN_<?= $navResult->NavNum ?>=<?= $navResult->NavPageNomer + 1 ?>">Вперёд →</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
$curPage = (int)$arResult["NavPageNomer"];
$totalPages = (int)$arResult["NavPageCount"];
$navNum = $arResult["NavNum"];
$navQuery = (string)($arResult["NavQueryString"] ?? "");
$navQuery = $navQuery !== "" ? $navQuery . "&amp;" : "";
$sUrlPath = (string)($arResult["sUrlPath"] ?? "");

// Окно страниц вокруг текущей (по 2 с каждой стороны)
$start = max(1, $curPage - 2);
$end = min($totalPages, $curPage + 2);
?>
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($curPage > 1): ?>
        <a class="pagination__arrow" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $curPage - 1 ?>" aria-label="Назад">←</a>
    <?php endif; ?>
    <?php if ($start > 1): ?>
        <a class="pagination__page" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=1">1</a>
        <?php if ($start > 2): ?><span class="pagination__dots">…</span><?php endif; ?>
    <?php endif; ?>
    <?php for ($p = $start; $p <= $end; $p++): ?>
        <?php if ($p == $curPage): ?>
            <span class="pagination__page is-active"><?= $p ?></span>
        <?php else: ?>
            <a class="pagination__page" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $p ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($end < $totalPages): ?>
        <?php if ($end < $totalPages - 1): ?><span class="pagination__dots">…</span><?php endif; ?>
        <a class="pagination__page" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $totalPages ?>"><?= $totalPages ?></a>
    <?php endif; ?>
    <?php if ($curPage < $totalPages): ?>
        <a class="pagination__arrow" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $curPage + 1 ?>" aria-label="Вперёд">→</a>
    <?php endif; ?>
</div>
<?php endif; ?>

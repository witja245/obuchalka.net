<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
$curPage = (int)$arResult["NavPageNomer"];
$totalPages = (int)$arResult["NavPageCount"];
$navNum = $arResult["NavNum"];
$navQuery = (string)($arResult["NavQueryString"] ?? "");
$navQuery = $navQuery !== "" ? $navQuery . "&amp;" : "";
$sUrlPath = (string)($arResult["sUrlPath"] ?? "");
?>
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php if ($curPage > 1): ?>
        <a class="btn btn--ghost" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $curPage - 1 ?>">← Назад</a>
    <?php endif; ?>
    <span class="pagination__pages"><?= $curPage ?> из <?= $totalPages ?></span>
    <?php if ($curPage < $totalPages): ?>
        <a class="btn btn--primary" href="<?= $sUrlPath ?>?<?= $navQuery ?>PAGEN_<?= $navNum ?>=<?= $curPage + 1 ?>">Вперёд →</a>
    <?php endif; ?>
</div>
<?php endif; ?>

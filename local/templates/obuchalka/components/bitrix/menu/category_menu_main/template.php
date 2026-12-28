<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<? if (!empty($arResult)): ?>
    <ul id="v-tab" class="nav nav-pills" role="tablist" aria-orientation="vertical">

        <?
        foreach ($arResult as $key => $arItem):

            $toDelete = 1; // сколько знаков надо убрать
            $Link = substr( $arItem["LINK"], $toDelete); // углу скребёт мышь
      
            if ($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1)
                continue;
            ?>
            <? if ($arItem["SELECTED"]):?>
            <li class="nav-item" role="presentation">
                <button id="<?= $Link ?>-tab" class="nav-link" aria-selected="true"
                        aria-controls="<?= $Link ?>"
                        data-bs-target="#<?= $Link ?>" data-bs-toggle="tab" role="tab">
                    <?= $arItem["TEXT"] ?>
                </button>
            </li>
        <? else:?>
            <li class="nav-item" role="presentation">
                <button id="<?= $Link ?>-tab" class="nav-link <?php if ($key == 0):?>active<?php endif ?>" aria-selected="false"
                        aria-controls="<?= $Link ?>"
                        data-bs-target="#<?= $Link ?>" data-bs-toggle="tab" role="tab" tabindex="-1">
                    <?= $arItem["TEXT"] ?>
                </button>
            </li>

        <? endif ?>

        <? endforeach ?>
    </ul>
<? endif ?>
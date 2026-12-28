<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>


<?php if (!empty($arResult)): ?>
    <div class="sidebar-widget widget_categories wow fadeInUp animated mb-30" data-wow-delay="0.1s">
        <div class="widget-header-2 position-relative mb-30">
            <h5 class="mt-5 mb-30">Категории</h5>
        </div>
        <ul class="font-small">

            <?php
            $previousLevel = 0;
            foreach ($arResult

            as $arItem): ?>

            <?php if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
                <?= str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"])); ?>
            <?php endif ?>

            <?php if ($arItem["IS_PARENT"]): ?>

            <?php if ($arItem["DEPTH_LEVEL"] == 1): ?>
            <li  class="cat-item cat-item-2"><a href="<?= $arItem["LINK"] ?>">
                            <?= $arItem["TEXT"] ?></a>
                <ul>
                    <?php else: ?>
                    <li class="cat-item cat-item-2"><a href="<?= $arItem["LINK"] ?>">><?= $arItem["TEXT"] ?></a>
                        <ul>
                            <?php endif ?>

                            <?php else:?>

                                <?php if ($arItem["PERMISSION"] > "D"):?>

                                    <?php if ($arItem["DEPTH_LEVEL"] == 1):?>
                                        <li class="cat-item cat-item-2"><a href="<?= $arItem["LINK"] ?>"><?= $arItem["TEXT"] ?></a></li>
                                    <?php else:?>
                                        <li class="cat-item cat-item-2"><a class="nav-link" href="<?= $arItem["LINK"] ?>"><?= $arItem["TEXT"] ?></a></li>
                                    <?php endif ?>

                                <?php else:?>

                                    <?php if ($arItem["DEPTH_LEVEL"] == 1):?>
                                        <li cclass="cat-item cat-item-2"><a href=""
                                                                class="<?php if ($arItem["SELECTED"]):?>root-item-selected<?php else:?>root-item<?php endif ?>"
                                                                title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?></a></li>
                                    <?php else:?>
                                        <li class="cat-item cat-item-2"><a href="" class="denied"
                                                                title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?></a></li>
                                    <?php endif ?>

                                <?php endif ?>

                            <?php endif ?>

                            <?php $previousLevel = $arItem["DEPTH_LEVEL"]; ?>

                            <?php endforeach ?>

                            <?php if ($previousLevel > 1)://close last item tags?>
                                <?= str_repeat("</ul></li>", ($previousLevel - 1)); ?>
                            <?php endif ?>

                        </ul>
    </div>
<?php endif ?>
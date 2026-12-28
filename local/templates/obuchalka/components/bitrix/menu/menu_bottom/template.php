<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>


<?php if (!empty($arResult)): ?>
    <div class="footer-item">
        <h6 class="title">Каталог</h6>
        <ul class="nav-list list-unstyled">

            <?php
            $previousLevel = 0;
            foreach ($arResult

            as $arItem): ?>

            <?php if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
                <?= str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"])); ?>
            <?php endif ?>

            <?php if ($arItem["IS_PARENT"]): ?>

            <?php if ($arItem["DEPTH_LEVEL"] == 1): ?>
            <li class="nav-item"><a href="<?= $arItem["LINK"] ?>" class="nav-link"><span
                            class="text"><?= $arItem["TEXT"] ?></span></a>
                <ul>
                    <?php else: ?>
                    <li class="nav-item"><a href="<?= $arItem["LINK"] ?>" class="nav-link"<span
                                class="text">><?= $arItem["TEXT"] ?></span></a>
                        <ul>
                            <?php endif ?>

                            <?php else:?>

                                <?php if ($arItem["PERMISSION"] > "D"):?>

                                    <?php if ($arItem["DEPTH_LEVEL"] == 1):?>
                                        <li class="nav-item"><a href="<?= $arItem["LINK"] ?>" class="nav-link"><span
                                                        class="text"><?= $arItem["TEXT"] ?></span></a></li>
                                    <?php else:?>
                                        <li class="nav-item"><a class="nav-link" href="<?= $arItem["LINK"] ?>"><span
                                                        class="text"><?= $arItem["TEXT"] ?></span></a></li>
                                    <?php endif ?>

                                <?php else:?>

                                    <?php if ($arItem["DEPTH_LEVEL"] == 1):?>
                                        <li class="nav-item"><a href=""
                                                                class="<?php if ($arItem["SELECTED"]):?>root-item-selected<?php else:?>root-item<?php endif ?>"
                                                                title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><span
                                                        class="text"><?= $arItem["TEXT"] ?></span></a></li>
                                    <?php else:?>
                                        <li class="nav-item"><a href="" class="denied"
                                                                title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><span
                                                        class="text"><?= $arItem["TEXT"] ?></span></a></li>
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
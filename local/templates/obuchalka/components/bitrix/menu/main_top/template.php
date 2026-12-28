<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>




<? if (!empty($arResult)): ?>
    <ul class="navbar-nav ms-auto">

    <?
    $previousLevel = 0;
foreach ($arResult

    as $arItem): ?>

    <? if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
        <?= str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"])); ?>
    <? endif ?>

    <? if ($arItem["IS_PARENT"]): ?>

    <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
    <li class="nav-item dropdown hover">
    <a href="<?= $arItem["LINK"] ?>" class="nav-link dropdown-toggle has-icon" data-bs-toggle="dropdown"
       aria-expanded="false">
        <span class="text"><?= $arItem["TEXT"] ?></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"
             class="image-icon dropdown-icon">
            <title>Ionic Icons - Shock Theme 1.0</title>
            <polyline points="112 184 256 328 400 184"
                      style="fill:none;stroke:inherit;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"></polyline>
        </svg>
    </a>
    <ul class="dropdown-menu animate fade-down">
    <? else: ?>
    <li class="nav-item dropdown hover"><a href="<?= $arItem["LINK"] ?>">
    <a href="<?= $arItem["LINK"] ?>" class="nav-link dropdown-toggle has-icon" data-bs-toggle="dropdown"
       aria-expanded="false">
        <span class="text"><?= $arItem["TEXT"] ?></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"
             class="image-icon dropdown-icon">
            <title>Ionic Icons - Shock Theme 1.0</title>
            <polyline points="112 184 256 328 400 184"
                      style="fill:none;stroke:inherit;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"></polyline>
        </svg>
    </a>
    <ul class="dropdown-menu animate fade-down">

    <? endif ?>

    <? else:?>

        <? if ($arItem["PERMISSION"] > "D"):?>

            <? if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="nav-item"><a href="<?= $arItem["LINK"] ?>" class="nav-link"><span
                                class="text"><?= $arItem["TEXT"] ?></span></a></li>
            <? else:?>
                <li class="nav-item"<? if ($arItem["SELECTED"]):?><? endif ?>><a class="nav-link"
                                                                                 href="<?= $arItem["LINK"] ?>"><span
                                class="text"><?= $arItem["TEXT"] ?></span></a></li>
            <? endif ?>

        <? else:?>

            <? if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li><a href="" class="<? if ($arItem["SELECTED"]):?>root-item-selected<? else:?>root-item<? endif ?>"
                       title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?>5555</a></li>
            <? else:?>
                <li><a href="" class="denied"
                       title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?>66666</a></li>
            <? endif ?>

        <? endif ?>

    <? endif ?>

    <? $previousLevel = $arItem["DEPTH_LEVEL"]; ?>

<? endforeach ?>

    <? if ($previousLevel > 1)://close last item tags?>
        <?= str_repeat("</ul></li>", ($previousLevel - 1)); ?>
    <? endif ?>

    </ul>
<? endif ?>
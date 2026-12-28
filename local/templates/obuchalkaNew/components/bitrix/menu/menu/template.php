<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>

<ul class="main-menu d-none d-lg-inline font-small">
    <a href="/"> <i class="elegant-icon icon_house_alt mr-5"></i>Главная</a>
<?
$previousLevel = 0;
foreach($arResult as $arItem):?>

	<?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
		<?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
	<?endif?>

	<?if ($arItem["IS_PARENT"]):?>

		<?if ($arItem["DEPTH_LEVEL"] == 1):?>
    <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>">
    <a href="<?=$arItem["LINK"]?>">
       <?=$arItem["TEXT"]?>
    </a>
				<ul class="sub-menu text-muted font-small">
		<?else:?>
    <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>">
        <a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
				<ul class="sub-menu text-muted font-small">
		<?endif?>

	<?else:?>

		<?if ($arItem["PERMISSION"] > "D"):?>

			<?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>"><a href="<?=$arItem["LINK"]?>" >
                    <?=$arItem["TEXT"]?>
                    </a>
                </li>
			<?else:?>
                <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>">
                    <a href="<?=$arItem["LINK"]?>" ><?=$arItem["TEXT"]?></a></li>
			<?endif?>

		<?else:?>

			<?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>"><a href=""  title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
			<?else:?>
                <li class="<?if ($arItem["SELECTED"]):?>current-item<?else:?>root-item<?endif?>"><a href="" class="denied" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
			<?endif?>

		<?endif?>

	<?endif?>

	<?$previousLevel = $arItem["DEPTH_LEVEL"];?>

<?endforeach?>

<?if ($previousLevel > 1)://close last item tags?>
	<?=str_repeat("</ul></li>", ($previousLevel-1) );?>
<?endif?>

</ul>

<?endif?>
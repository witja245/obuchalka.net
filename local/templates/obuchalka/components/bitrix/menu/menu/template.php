<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>


<ul class="navbar-nav ms-auto">

<?
$previousLevel = 0;
foreach($arResult as $arItem):?>

	<?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
		<?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
	<?endif?>

	<?if ($arItem["IS_PARENT"]):?>

		<?if ($arItem["DEPTH_LEVEL"] == 1):?>
    <li class="nav-item dropdown hover"><a href="<?=$arItem["LINK"]?>" class="nav-link dropdown-toggle has-icon <?if ($arItem["SELECTED"]):?><?else:?><?endif?>" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="text"><?=$arItem["TEXT"]?></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512" class="image-icon dropdown-icon"><title>Ionic Icons - Shock Theme 1.0</title><polyline points="112 184 256 328 400 184" style="fill:none;stroke:inherit;stroke-linecap:round;stroke-linejoin:round;stroke-width:48px"></polyline></svg>
    </a>
				<ul class="dropdown-menu animate fade-down">
		<?else:?>
    <li class="nav-item " <?if ($arItem["SELECTED"]):?><?endif?>>
        <a href="<?=$arItem["LINK"]?>" class="nav-link dropdown-toggle has-icon" data-bs-toggle="dropdown" aria-expanded="false"><span class="text"><?=$arItem["TEXT"]?></span>
            <span class="text">Dropdown</span><img class="image-icon dropdown-icon" src="<?=DEFAULT_TEMPLATE_MAIN_PATH?>/assets/svg/chevron-down-outline.svg" alt="Icon name" data-shock-icon="32" />
        </a>
				<ul class="dropdown-menu animate fade-down">
		<?endif?>

	<?else:?>

		<?if ($arItem["PERMISSION"] > "D"):?>

			<?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="nav-item"><a href="<?=$arItem["LINK"]?>" class="nav-link flutter-underline one-page-link <?if ($arItem["SELECTED"]):?><?else:?><?endif?>"><span class="text"><?=$arItem["TEXT"]?></span>
                        <svg class="flutter-underline-graphic" width="300%" height="100%" viewBox="0 0 1200 60" preserveAspectRatio="none">
                            <path d="M0,56.5c0,0,298.666,0,399.333,0C448.336,56.5,513.994,46,597,46c77.327,0,135,10.5,200.999,10.5c95.996,0,402.001,0,402.001,0"></path>
                        </svg>
                    </a></li>
			<?else:?>
                <li class="nav-item" <?if ($arItem["SELECTED"]):?> class="item-selected"<?endif?>>
                    <a href="<?=$arItem["LINK"]?>" class="nav-link"><span class="text"><?=$arItem["TEXT"]?></span>
                        <svg class="flutter-underline-graphic" width="300%" height="100%" viewBox="0 0 1200 60" preserveAspectRatio="none">
                            <path d="M0,56.5c0,0,298.666,0,399.333,0C448.336,56.5,513.994,46,597,46c77.327,0,135,10.5,200.999,10.5c95.996,0,402.001,0,402.001,0"></path>
                        </svg>
                    </a></li>
			<?endif?>

		<?else:?>

			<?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="nav-item"><a href="" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><span class="text"><?=$arItem["TEXT"]?></span>
                        <svg class="flutter-underline-graphic" width="300%" height="100%" viewBox="0 0 1200 60" preserveAspectRatio="none">
                            <path d="M0,56.5c0,0,298.666,0,399.333,0C448.336,56.5,513.994,46,597,46c77.327,0,135,10.5,200.999,10.5c95.996,0,402.001,0,402.001,0"></path>
                        </svg>
                    </a></li>
			<?else:?>
                <li class="nav-item"><a href="" class="denied" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><span class="text"><?=$arItem["TEXT"]?></span>
                        <svg class="flutter-underline-graphic" width="300%" height="100%" viewBox="0 0 1200 60" preserveAspectRatio="none">
                            <path d="M0,56.5c0,0,298.666,0,399.333,0C448.336,56.5,513.994,46,597,46c77.327,0,135,10.5,200.999,10.5c95.996,0,402.001,0,402.001,0"></path>
                        </svg>
                    </a></li>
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
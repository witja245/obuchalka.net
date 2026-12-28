<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true); ?>


<form class="search-header" action="<?= $arResult['FORM_ACTION'] ?>">
    <div class="input-group w-100">
        <?php if ($arParams['USE_SUGGEST'] === 'Y'): ?>

            <?php $APPLICATION->IncludeComponent(
                'bitrix:search.suggest.input',
                'input_search_header',
                [
                    'NAME' => 'q',
                    'VALUE' => '',
                    'INPUT_SIZE' => 15,
                    'DROPDOWN_SIZE' => 10,
                ],
                $component, ['HIDE_ICONS' => 'Y']
            ); ?><?php else: ?><input type="text" class="form-control" name="q" value="" size="15"
                                      maxlength="50"/><?php endif; ?>

        <button name="s" class="btn btn-search bg-white" type="submit">
            <i class="elegant-icon icon_search"></i>
        </button>

    </div>
</form>


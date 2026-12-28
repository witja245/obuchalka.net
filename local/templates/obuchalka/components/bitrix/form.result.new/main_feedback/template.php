<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

?>
<div class="form-area scheme-1 primary">
    <?php if ($arResult["isFormNote"] === "Y"): ?>
        <div class="alert alert-success" role="alert">
            Спасибо, ваша заявка принята!
        </div>

    <?php else: ?>
        <?= $arResult["FORM_HEADER"] ?>
        <input type="hidden" name="web_form_submit" value="Y">
        <? if ($arResult["isFormErrors"] === "Y"): ?>
            <div class="alert alert-danger" role="alert">
                <?=$arResult["FORM_ERRORS_TEXT"]?>
            </div>
        <? endif; ?>
        <div class="form-row row">
            <div class="form-col form-floating col-12 col-md-6">

                <?= $arResult['funcGetInputHtml']($arResult["QUESTIONS"]['NAME'], $arResult['arrVALUES'], $arResult["isFormErrors"]) ?>

                <label for="InputFloatingName" class="form-label">
                    <?= $arResult["QUESTIONS"]['NAME']['CAPTION'] ?>
                    <?= ($arResult["QUESTIONS"]['NAME']['REQUIRED'] === 'Y' ? ' *' : '') ?>
                </label>
                <div class="invalid-feedback">Please enter your name.</div>
                <div class="valid-feedback">Looks good.</div>
            </div>
            <div class="form-col form-floating col-12 col-md-6">

                <?= $arResult['funcGetInputHtml']($arResult["QUESTIONS"]['EMAIL'], $arResult['arrVALUES'], $arResult["isFormErrors"]) ?>
                <label for="InputFloatingEmail" class="form-label">
                    <?= $arResult["QUESTIONS"]['EMAIL']['CAPTION'] ?>
                    <?= ($arResult["QUESTIONS"]['EMAIL']['REQUIRED'] === 'Y' ? ' *' : '') ?>
                </label>
                <div class="invalid-feedback">Please enter a valid email address.</div>
                <div class="valid-feedback">Looks good.</div>
            </div>
        </div>
        <div class="form-row row">
            <div class="form-col form-floating col-12">
                <?= $arResult['funcGetInputHtml']($arResult["QUESTIONS"]['DESCRIPTION'], $arResult['arrVALUES'], $arResult["isFormErrors"]) ?>
                <label for="InputFloatingTextarea" class="form-label"><font
                            style="vertical-align: inherit;"><font
                                style="vertical-align: inherit;">  <?= $arResult["QUESTIONS"]['DESCRIPTION']['CAPTION'] ?>
                            <?= ($arResult["QUESTIONS"]['DESCRIPTION']['REQUIRED'] === 'Y' ? ' *' : '') ?></font></font></label>
            </div>
        </div>
        <div class="form-row row">
            <div class="form-col form-floating col-12">
                <button type="submit" class="button shadow rounded-3 black primary-hover">
                    <span class="button-text white white-hover">Отправить</span>
                    <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                </button>
                <?= $arResult["FORM_FOOTER"] ?>
            </div>
        </div>

    <?php endif; ?>
</div>


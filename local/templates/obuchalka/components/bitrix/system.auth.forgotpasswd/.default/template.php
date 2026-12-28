<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?><?

use \Bitrix\Main\Localization\Loc;

?>
<section class="shock-section has-holder pt-0 pb-6">
    <div class="container max-w-50">
        <div class="basic-intro mb-2 text-center">
            <h2 class="title gray-50 text-style-5">Восстановление пароля</h2>
            <small><?= Loc::getMessage('sys_forgot_pass_label') ?></small>
            <hr class="gray-25">
        </div>
        <div class="form-area mb-35 scheme-1 primary">
            <?php
            if (!empty($arParams["~AUTH_RESULT"])):
                $text = str_replace(array("<br>", "<br />"), "\n", $arParams["~AUTH_RESULT"]["MESSAGE"]);
                ?>
                <div class="alert <?= ($arParams["~AUTH_RESULT"]["TYPE"] == "OK" ? "alert-success" : "alert-danger") ?>"><?= nl2br(htmlspecialcharsbx($text)) ?></div>
            <?php endif; ?>

            <form name="bform" method="post" target="_top" class="form-fields needs-validation"
                  action="<?= $arResult["AUTH_URL"] ?>">
                <fieldset>
                    <?
                    if (strlen($arResult["BACKURL"]) > 0) {
                        ?>
                        <input type="hidden" name="backurl" value="<?= $arResult["BACKURL"] ?>"/>
                        <?
                    }
                    ?>

                    <input type="hidden" name="AUTH_FORM" value="Y">
                    <input type="hidden" name="TYPE" value="SEND_PWD">
                    <div class="form-row row">
                        <div class="form-col col-12">
                            <label for="USER_LOGIN"
                                   class="form-label"><?= Loc::getMessage('sys_forgot_pass_login1'); ?> </label>
                            <input type="text" name="USER_LOGIN" id="USER_LOGIN" maxlength="255"
                                   value="<?= $arResult["USER_LOGIN"] ?>" class="form-control rounded-3 rounded-3"
                                   aria-describedby="USER_LOGIN_HELP">
                            <input type="hidden" name="USER_EMAIL"/>
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="form-col col-12">
                            <p id="USER_LOGIN_HELP" class="form-text text-muted">
                                <?= Loc::getMessage('sys_forgot_pass_note_email') ?>
                            </p>
                        </div>
                    </div>

                    <? if ($arResult["PHONE_REGISTRATION"]): ?>
                        <div class="form-row row">
                            <div class="form-col col-12">
                                <label for="USER_PHONE_NUMBER"
                                       class="form-label"><?= Loc::getMessage('sys_forgot_pass_phone'); ?> </label>
                                <input type="text" name="USER_PHONE_NUMBER" id="USER_PHONE_NUMBER" value=""
                                       class="form-control rounded-3 rounded-3"
                                       aria-describedby="USER_PHONE_NUMBER_HELP">
                                <input type="hidden" name="USER_EMAIL"/>

                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="form-col col-12">
                                <p id="USER_PHONE_NUMBER_HELP" class="form-text text-muted">
                                    <?= Loc::getMessage('sys_forgot_pass_note_phone') ?>
                                </p>
                            </div>
                        </div>
                    <? endif; ?>

                    <?php if ($arResult['USE_CAPTCHA'] == 'Y'): ?>
                        <div class="d-block captcha-wrap mt-5">
                            <input type="hidden" name="captcha_sid" value="<?= $arResult["CAPTCHA_CODE"] ?>">
                            <label for="<?= $arResult['FORM_NAME'] ?>_captcha_word"
                                   class="small text-extra"><?= Loc::getMessage('system_auth_captcha'); ?> <span
                                        class="text-danger">*</span></label>
                            <div class="d-flex">
                                <div class="d-block flex-grow-1 pr-5">
                                    <input type="hidden" name="captcha_sid" value="<?= $arResult['CAPTCHA_CODE'] ?>">
                                    <span class="bmd-form-group">
							<input class="bmd-form-control" type="text" name="captcha_word"
                                   id="<?= $arResul['FORM_NAME'] ?>_captcha_word" size="30" maxlength="50" value=""
                                   required>
							<div class="invalid-feedback"><?= Loc::getMessage('MSG_CAPTCHA_HINT'); ?></div>
						</span>
                                </div>
                                <div class="d-block">
                                    <img class="mw-none"
                                         src="/bitrix/tools/captcha.php?captcha_sid=<?= $arResult['CAPTCHA_CODE'] ?>"
                                         alt="CAPTCHA">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="form-row row">
                        <div class="form-col col-12">
                            <!-- Button -->
                            <button type="submit" name="send_account_info"
                                    class="button shadow rounded-3 black primary-hover">
                                <span class="button-text white white-hover"><?= Loc::getMessage('AUTH_SEND'); ?></span>
                                <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="form-col col-12">
                            <a class="link black primary-hover"
                               href="<?= $arResult["AUTH_AUTH_URL"] ?>"><?= Loc::getMessage("AUTH_AUTH") ?></a>
                        </div>
                    </div>
                </fieldset>
            </form>
            <script type="text/javascript">
                document.bform.onsubmit = function () {
                    document.bform.USER_EMAIL.value = document.bform.USER_LOGIN.value;
                };
                document.bform.USER_LOGIN.focus();
            </script>
        </div>

    </div>
</section>



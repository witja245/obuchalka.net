<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?><?

use \Bitrix\Main\Localization\Loc;
global $APPLICATION;
?>

<section class="bg-grey pt-80 pb-50">
    <div class="container ">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-md-10">
                <div class="login_wrap widget-taber-content p-30 bg-white border-radius-10">
                    <div class="padding_eight_all bg-white">
                        <div class="heading_s1 text-center">
                            <h3 class="mb-30 font-weight-900">Восстановить доступ к аккаунту</h3>
                        </div>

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
                                <div class="form-group">
                                    <input type="text" name="USER_LOGIN" id="USER_LOGIN" maxlength="255"
                                           value="<?= $arResult["USER_LOGIN"] ?>" class="form-control"
                                           placeholder="Логин или email"
                                           aria-describedby="USER_LOGIN_HELP">
                                    <input type="hidden" name="USER_EMAIL"/>
                                </div>



                                <? if ($arResult["PHONE_REGISTRATION"]): ?>
                                    <div class="form-group">
                                        <input type="text" name="USER_PHONE_NUMBER" id="USER_PHONE_NUMBER" value=""
                                               class="form-control" placeholder="Номер телефона"
                                               aria-describedby="USER_PHONE_NUMBER_HELP">
                                        <input type="hidden" name="USER_EMAIL"/>
                                    </div>
                                    <p class="form-text text-center text-muted">
                                        <cite>На ваш номер телефона будет выслано СМС с кодом для смены пароля.</cite>
                                    </p>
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

                                <div class="form-group">
                                    <button type="submit" name="send_account_info"
                                            class="button button-contactForm btn-block">
                                        <span class="button-text white white-hover">Выслать</span>
                                    </button>
                                </div>

                                <div class="form-row row">
                                    <div class="form-col col-12">
                                        <a class="link black primary-hover"
                                           href="<?= $arResult["AUTH_AUTH_URL"] ?>"><?= Loc::getMessage("AUTH_AUTH") ?></a>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <div class="text-muted text-center text-warning"><cite>Контрольная строка для смены пароля, а также ваши регистрационные данные, будут высланы вам по email.</cite></div>

                        <? if ($arResult["PHONE_REGISTRATION"]): ?>
                            <div class="text-muted text-center">На ваш номер телефона будет выслано СМС с кодом для смены пароля.</div>
                        <? endif; ?>
                        <script type="text/javascript">
                            document.bform.onsubmit = function () {
                                document.bform.USER_EMAIL.value = document.bform.USER_LOGIN.value;
                            };
                            document.bform.USER_LOGIN.focus();
                        </script>
                    </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<?php
$APPLICATION->SetTitle("Восстановить доступ к аккаунту");



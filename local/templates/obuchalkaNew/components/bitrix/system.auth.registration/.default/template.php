<?
/**
 * Bitrix Framework
 * @package bitrix
 * @subpackage main
 * @copyright 2001-2014 Bitrix
 */

/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if ($arResult["SHOW_SMS_FIELD"] == true) {
    CJSCore::Init('phone_auth');
}
?>

    <section class="bg-grey pt-80 pb-50">
        <div class="container ">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-md-10">
                    <div class="login_wrap widget-taber-content p-30 bg-white border-radius-10">
                        <div class="padding_eight_all bg-white">
                            <div class="heading_s1 text-center">
                                <h3 class="mb-30 font-weight-900">Завести аккаунт</h3>
                            </div>
                            <?

                            if ($arParams["~AUTH_RESULT"]['TYPE'] == "ERROR") {

                                ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php ShowMessage($arParams["~AUTH_RESULT"]); ?>
                                </div>
                            <? } elseif ($arParams["~AUTH_RESULT"]['TYPE'] == "OK") { ?>
                                <div class="alert alert-success" role="alert">
                                    <?php ShowMessage($arParams["~AUTH_RESULT"]); ?>
                                </div>
                            <? } ?>
                            <? if ($arResult["SHOW_EMAIL_SENT_CONFIRMATION"]): ?>
                                <div class="alert alert-warning" role="alert">
                                    <p><small>На указанный в форме e-mail было выслано письмо с информацией о подтверждении регистрации.</small></p>
                                </div>
                            <? endif; ?>


                            <noindex>

                                <? if ($arResult["SHOW_SMS_FIELD"] == true): ?>

                                    <form method="post" action="<?= $arResult["AUTH_URL"] ?>" class="form-horizontal"
                                          name="regform">
                                        <input type="hidden" name="SIGNED_DATA"
                                               value="<?= htmlspecialcharsbx($arResult["SIGNED_DATA"]) ?>"/>
                                        <table class="data-table bx-registration-table">
                                            <tbody>
                                            <tr>
                                                <td>
                                                    <span class="starrequired">*</span><? echo GetMessage("main_register_sms_code") ?>
                                                </td>
                                                <td><input size="30" type="text" name="SMS_CODE"
                                                           value="<?= htmlspecialcharsbx($arResult["SMS_CODE"]) ?>"
                                                           autocomplete="off"/></td>
                                            </tr>
                                            </tbody>
                                            <tfoot>
                                            <tr>
                                                <td></td>
                                                <td><input type="submit" name="code_submit_button"
                                                           value="<? echo GetMessage("main_register_sms_send") ?>"/>
                                                </td>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </form>

                                    <script>
                                        new BX.PhoneAuth({
                                            containerId: 'bx_register_resend',
                                            errorContainerId: 'bx_register_error',
                                            interval: <?=$arResult["PHONE_CODE_RESEND_INTERVAL"]?>,
                                            data:
                                                <?=CUtil::PhpToJSObject([
                                                    'signedData' => $arResult["SIGNED_DATA"],
                                                ])?>,
                                            onError: function (response) {
                                                var errorDiv = BX('bx_register_error');
                                                var errorNode = BX.findChildByClassName(errorDiv, 'errortext');
                                                errorNode.innerHTML = '';
                                                for (var i = 0; i < response.errors.length; i++) {
                                                    errorNode.innerHTML = errorNode.innerHTML + BX.util.htmlspecialchars(response.errors[i].message) + '<br>';
                                                }
                                                errorDiv.style.display = '';
                                            }
                                        });
                                    </script>

                                    <div id="bx_register_error" style="display:none"><? ShowError("error") ?></div>

                                    <div id="bx_register_resend"></div>

                                <? elseif (!$arResult["SHOW_EMAIL_SENT_CONFIRMATION"]): ?>

                                    <form method="post" action="<?= $arResult["AUTH_URL"] ?>"
                                          name="form-fields needs-validation"
                                          class="form-fields needs-validation" enctype="multipart/form-data">
                                        <input type="hidden" name="AUTH_FORM" value="Y"/>
                                        <input type="hidden" name="TYPE" value="REGISTRATION"/>
                                        <fieldset>
                                            <div class="form-group">
                                                <input type="text" name="USER_NAME" maxlength="50" value="<?= $arResult["USER_NAME"] ?>" placeholder="Имя" class="form-control"/>
                                            </div>

                                            <div class="form-group">
                                                <input type="text" name="USER_LAST_NAME" maxlength="50" value="<?=$arResult["USER_LAST_NAME"]?>"  placeholder="Фамилия" class="form-control" />
                                            </div>

                                            <div class="form-group">
                                                <input type="text" name="USER_LOGIN" class="form-control " maxlength="50" value="<?= $arResult["USER_LOGIN"] ?>" placeholder="Логин"
                                                />
                                            </div>

                                            <div class="form-group">
                                                <? if ($arResult["EMAIL_REGISTRATION"]): ?>
                                                    <input type="text" name="USER_EMAIL" maxlength="255"
                                                           value="<?= $arResult["USER_EMAIL"] ?>"
                                                           placeholder="Email"
                                                           class="form-control"/>
                                                <? endif ?>
                                                <? if ($arResult["PHONE_REGISTRATION"]): ?>
                                                    <input type="text" name="USER_PHONE_NUMBER" maxlength="255"
                                                           value="<?= $arResult["USER_PHONE_NUMBER"] ?>"
                                                           placeholder="Телефон"
                                                           class="form-control"/>
                                                <? endif ?>
                                            </div>

                                            <div class="form-group">
                                                <input type="password" name="USER_PASSWORD" maxlength="255"
                                                       value="<?= $arResult["USER_PASSWORD"] ?>"
                                                       class="form-control"
                                                       placeholder="Пароль"
                                                       autocomplete="off"/>

                                                <? if ($arResult["SECURE_AUTH"]): ?>
                                                    <span class="bx-auth-secure" id="bx_auth_secure"
                                                          title="<? echo GetMessage("AUTH_SECURE_NOTE") ?>"
                                                          style="display:none">
                                                        <div class="bx-auth-secure-icon"></div>
				                                </span>
                                                    <noscript>
				                                    <span class="bx-auth-secure"
                                                          title="<? echo GetMessage("AUTH_NONSECURE_NOTE") ?>">
					                                    <div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
				                                    </span>
                                                    </noscript>
                                                    <script type="text/javascript">
                                                        document.getElementById('bx_auth_secure').style.display = 'inline-block';
                                                    </script>
                                                <? endif ?>
                                            </div>

                                            <div class="form-group">
                                                <input type="password" name="USER_CONFIRM_PASSWORD" maxlength="255"
                                                       value="<?= $arResult["USER_CONFIRM_PASSWORD"] ?>"
                                                       class="form-control"
                                                       placeholder="Подтверждение пароля"
                                                       autocomplete="off"/>
                                            </div>


                                            <? // ********************* User properties ***************************************************?>

                                            <? if ($arResult["USER_PROPERTIES"]["SHOW"] == "Y"): ?>

                                                <?= trim($arParams["USER_PROPERTY_NAME"]) <> '' ? $arParams["USER_PROPERTY_NAME"] : GetMessage("USER_TYPE_EDIT_TAB") ?>

                                                <? foreach ($arResult["USER_PROPERTIES"]["DATA"] as $FIELD_NAME => $arUserField): ?>

                                                    <? if ($arUserField["MANDATORY"] == "Y"): ?><span
                                                            class="starrequired">*</span><?endif;
                                                    ?><?= $arUserField["EDIT_FORM_LABEL"] ?>:

                                                    <? $APPLICATION->IncludeComponent(
                                                        "bitrix:system.field.edit",
                                                        $arUserField["USER_TYPE"]["USER_TYPE_ID"],
                                                        array("bVarsFromForm" => $arResult["bVarsFromForm"], "arUserField" => $arUserField, "form_name" => "bform"), null, array("HIDE_ICONS" => "Y")); ?>

                                                <? endforeach; ?>
                                            <? endif; ?>
                                            <? // ********************* User properties ***************************************************?>

                                            <? /* CAPTCHA */
                                            if ($arResult["USE_CAPTCHA"] == "Y") { ?>
                                                <div class="form-group">
                                                    <input type="hidden" name="captcha_sid"
                                                           value="<?= $arResult["CAPTCHA_CODE"] ?>"/>
                                                    <img src="/bitrix/tools/captcha.php?captcha_sid=<?= $arResult["CAPTCHA_CODE"] ?>"
                                                         width="180" height="40" alt="CAPTCHA"
                                                    />
                                                </div>

                                            <? } ?>
                                            <? /* CAPTCHA */ ?>
                                            <? $APPLICATION->IncludeComponent("bitrix:main.userconsent.request", "",
                                                array(
                                                    "ID" => COption::getOptionString("main", "new_user_agreement", ""),
                                                    "IS_CHECKED" => "Y",
                                                    "AUTO_SAVE" => "N",
                                                    "IS_LOADED" => "Y",
                                                    "ORIGINATOR_ID" => $arResult["AGREEMENT_ORIGINATOR_ID"],
                                                    "ORIGIN_ID" => $arResult["AGREEMENT_ORIGIN_ID"],
                                                    "INPUT_NAME" => $arResult["AGREEMENT_INPUT_NAME"],
                                                    "REPLACE" => array(
                                                        "button_caption" => GetMessage("AUTH_REGISTER"),
                                                        "fields" => array(
                                                            rtrim(GetMessage("AUTH_NAME"), ":"),
                                                            rtrim(GetMessage("AUTH_LAST_NAME"), ":"),
                                                            rtrim(GetMessage("AUTH_LOGIN_MIN"), ":"),
                                                            rtrim(GetMessage("AUTH_PASSWORD_REQ"), ":"),
                                                            rtrim(GetMessage("AUTH_EMAIL"), ":"),
                                                        )
                                                    ),
                                                )
                                            ); ?>
                                            <div class="form-group">
                                                <button type="submit" name="Register"
                                                        class="button button-contactForm btn-block">
                                                    <span class="button-text white white-hover">Присоединиться</span>
                                                </button>
                                            </div>
                                        </fieldset>
                                    </form>
                                    <div class="text-muted text-center">У вас уже есть аккаунт? <a href="/auth/?login=yes">Войти в свой аккаунт</a></div>
                                    <script type="text/javascript">
                                        document.bform.USER_NAME.focus();
                                    </script>

                                <? endif ?>

                            </noindex>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
<?php
$APPLICATION->SetTitle('Регистрация');
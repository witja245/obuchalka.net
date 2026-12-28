<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<?


?>
<main class="bg-grey pt-80 pb-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-md-10">
                <div class="login_wrap widget-taber-content p-30 bg-white border-radius-10">
                    <div class="padding_eight_all bg-white">
                        <div class="heading_s1 text-center">
                            <h3 class="mb-30 font-weight-900"><?= GetMessage("AUTH_PLEASE_AUTH") ?></h3>
                            <?php
                            if (!empty($arParams["~AUTH_RESULT"])) {
                                ShowMessage($arParams["~AUTH_RESULT"]);
                            }
                            if (!empty($arResult['ERROR_MESSAGE'])) {
                                ShowMessage($arResult['ERROR_MESSAGE']);
                            }
                            ?>
                        </div>
                        <form name="form_auth" method="post" target="_top" action="<?= $arResult["AUTH_URL"] ?>">

                            <input type="hidden" name="AUTH_FORM" value="Y"/>
                            <input type="hidden" name="TYPE" value="AUTH"/>
                            <? if ($arResult["BACKURL"] <> ''): ?>
                                <input type="hidden" name="backurl" value="<?= $arResult["BACKURL"] ?>"/>
                            <? endif ?>
                            <? foreach ($arResult["POST"] as $key => $value): ?>
                                <input type="hidden" name="<?= $key ?>" value="<?= $value ?>"/>
                            <? endforeach ?>
                            <div class="form-group">
                                <input type="text" required="" value="<?= $arResult["LAST_LOGIN"] ?>"
                                       class="form-control" name="USER_LOGIN"
                                       placeholder="<?= GetMessage("AUTH_LOGIN") ?>">
                            </div>
                            <div class="form-group">
                                <input class="form-control" required="" type="password" name="USER_PASSWORD"
                                       placeholder="<?= GetMessage("AUTH_PASSWORD") ?>">
                            </div>
                            <div class="login_footer form-group">
                                <div class="chek-form">
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" id="USER_REMEMBER"
                                               name="USER_REMEMBER" value="Y"/>
                                        <label class="form-check-label"
                                               for="USER_REMEMBER">&nbsp;<span><?= GetMessage("AUTH_REMEMBER_ME") ?></span></label>

                                    </div>
                                </div>
                                <? if ($arParams["NOT_SHOW_LINKS"] != "Y"): ?>
                                    <noindex>
                                        <a class="text-muted" href="<?= $arResult["AUTH_FORGOT_PASSWORD_URL"] ?>"
                                           rel="nofollow"><?= GetMessage("AUTH_FORGOT_PASSWORD_2") ?></a>
                                    </noindex>
                                <? endif ?>
                            </div>
                            <div class="form-group">

                                <button type="submit"
                                        class="button button-contactForm btn-block"><?= GetMessage("AUTH_AUTHORIZE") ?></button>
                            </div>
                        </form>

                        <div class="text-muted text-center">Нет учетной записи? <a
                                    href="<?= $arResult["AUTH_REGISTER_URL"] ?>"><?= GetMessage("AUTH_REGISTER") ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<script>
    <?if ($arResult["LAST_LOGIN"] <> ''):?>
    try {
        document.form_auth.USER_PASSWORD.focus();
    } catch (e) {
    }
    <?else:?>
    try {
        document.form_auth.USER_LOGIN.focus();
    } catch (e) {
    }
    <?endif?>
</script>

<? if ($arResult["AUTH_SERVICES"]): ?>
    <?
    $APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "",
        array(
            "AUTH_SERVICES" => $arResult["AUTH_SERVICES"],
            "CURRENT_SERVICE" => $arResult["CURRENT_SERVICE"],
            "AUTH_URL" => $arResult["AUTH_URL"],
            "POST" => $arResult["POST"],
            "SHOW_TITLES" => $arResult["FOR_INTRANET"] ? 'N' : 'Y',
            "FOR_SPLIT" => $arResult["FOR_INTRANET"] ? 'Y' : 'N',
            "AUTH_LINE" => $arResult["FOR_INTRANET"] ? 'N' : 'Y',
        ),
        $component,
        array("HIDE_ICONS" => "Y")
    );
    ?>
<? endif ?>

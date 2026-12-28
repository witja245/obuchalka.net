<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

CJSCore::Init();
p(1111111);
?>


<? if ($arResult["FORM_TYPE"] == "login"): ?>
    <form class="form-fields needs-validation" novalidate="novalidate" name="system_auth_form<?= $arResult["RND"] ?>" method="post" target="_top" action="<?= $arResult["AUTH_URL"] ?>">
        <? if ($arResult["BACKURL"] <> ''): ?>
            <input type="hidden" name="backurl" value="<?= $arResult["BACKURL"] ?>"/>
        <?endif ?>
        <? foreach ($arResult["POST"] as $key => $value): ?>
            <input type="hidden" name="<?= $key ?>" value="<?= $value ?>"/>
        <?endforeach ?>
        <div class="modal-header pb-0">
            <i class="fa-solid fa-xmark close-button black primary-hover" data-bs-dismiss="modal"
               aria-label="Close"></i>
            <!-- Intro -->
            <div class="basic-intro">
                <h2 class="title text-style-7 text-center black">Авторизация</h2>
                <hr class="gray-25">
                <?
                if ($arResult['SHOW_ERRORS'] === 'Y' && $arResult['ERROR'] && !empty($arResult['ERROR_MESSAGE'])) {?>
                    <div class="alert alert-danger" role="alert">
                        <?php ShowMessage($arResult['ERROR_MESSAGE']); ?>
                    </div>

                <?php } ?>
            </div>
        </div>
        <div class="modal-body pt-0 pb-0">
            <div class="form-area mb-35 scheme-1 primary">
                <input type="hidden" name="AUTH_FORM" value="Y"/>
                <input type="hidden" name="TYPE" value="AUTH"/>
                <div class="form-row row">
                    <div class="form-col form-floating col-12">
                        <input type="text" name="USER_LOGIN"  class="form-control" id="InputFloatingText" placeholder="Text">
                        <label for="InputFloatingText" class="form-label"><?= GetMessage("AUTH_LOGIN") ?><span style="color:red">*</span></label>
                        <script>
                            BX.ready(function () {
                                var loginCookie = BX.getCookie("<?=CUtil::JSEscape($arResult["~LOGIN_COOKIE_NAME"])?>");
                                if (loginCookie) {
                                    var form = document.forms["system_auth_form<?=$arResult["RND"]?>"];
                                    var loginInput = form.elements["USER_LOGIN"];
                                    loginInput.value = loginCookie;
                                }
                            });
                        </script>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="form-col form-floating col-12">
                        <input type="password" name="USER_PASSWORD" class="form-control" id="InputFloatingText" placeholder="Text">
                        <label for="InputFloatingText" class="form-label"><?= GetMessage("AUTH_PASSWORD") ?><span
                                    style="color:red">*</span></label>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="form-col form-floating col-12">
                        <div class="form-check">
                            <input id="InputExampleCheckbox" class="form-check-input" type="checkbox">
                            <label class="form-label form-check-label" for="InputExampleCheckbox">
                                <?= GetMessage("AUTH_REMEMBER_ME") ?>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="form-row row">
                    <div class="form-col form-floating col-12">
                        <!-- Button -->
                        <button class="button simple">
                            <span class="button-text black primary-hover"><?= GetMessage("AUTH_FORGOT_PASSWORD_2") ?></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
        <div class="modal-footer">
            <div class="button-wrapper">

                <!-- Button -->
                <a href="<?=$arResult["AUTH_REGISTER_URL"]?>" class="button simple">
                    <span class="button-text black primary-hover"><?= GetMessage("AUTH_REGISTER") ?></span>
                </a>
                <!-- Button -->
                <button type="submit" class="button shadow rounded-3 black primary-hover">
                    <span class="button-text white white-hover"><?= GetMessage("AUTH_LOGIN_BUTTON") ?></span>
                    <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                </button>
            </div>
        </div>
    </form>
<?php endif ?>


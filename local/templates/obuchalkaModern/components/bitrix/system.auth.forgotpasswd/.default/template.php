<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

global $APPLICATION;

$forgotNotices = [];
$forgotErrors = [];

$collectForgotMessage = static function ($message, string $defaultType = 'ERROR') use (&$forgotNotices, &$forgotErrors) {
    if (empty($message)) {
        return;
    }

    $type = $defaultType;
    if (is_array($message)) {
        $type = $message['TYPE'] ?? $defaultType;
        $message = $message['MESSAGE'] ?? '';
    }

    if (!is_string($message) || $message === '') {
        return;
    }

    $text = nl2br(htmlspecialcharsbx(str_replace(['<br>', '<br />', '<br/>'], "\n", $message)));

    if ($type === 'OK') {
        $forgotNotices[] = $text;
    } else {
        $forgotErrors[] = $text;
    }
};

if (!empty($arParams['~AUTH_RESULT'])) {
    $collectForgotMessage($arParams['~AUTH_RESULT']);
}
if (!empty($arResult['ERROR_MESSAGE'])) {
    $collectForgotMessage($arResult['ERROR_MESSAGE']);
}

$formName = $arResult['FORM_NAME'] ?? 'bform';
$backUrl = (string)($arResult['BACKURL'] ?? '');
$authUrl = (string)($arResult['AUTH_URL'] ?? '');
$authLink = (string)($arResult['AUTH_AUTH_URL'] ?? '/auth/?login=yes');
$captchaId = $formName . '_captcha_word';
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li aria-current="page">Восстановление доступа</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Личный кабинет</p>
            <h1 class="ob-page-title">Вернуть доступ<span>.</span></h1>
            <p class="ob-page-hero__lead">Укажите логин или e-mail, и мы вышлем данные для восстановления пароля.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-auth ob-auth--single">
    <div class="ob-container ob-auth__layout">
        <div class="ob-contact-form ob-auth__form">
            <p class="ob-kicker ob-kicker--lime">Восстановление</p>
            <h2 class="ob-auth__title">Восстановить доступ к аккаунту</h2>
            <p class="ob-auth__hint">Контрольная строка для смены пароля и регистрационные данные будут высланы по e-mail.</p>

            <?php foreach ($forgotErrors as $forgotError): ?>
                <div class="ob-form-errors" role="alert"><?= $forgotError ?></div>
            <?php endforeach; ?>

            <?php foreach ($forgotNotices as $forgotNotice): ?>
                <div class="ob-form-success" role="status"><?= $forgotNotice ?></div>
            <?php endforeach; ?>

            <form name="<?= htmlspecialcharsbx($formName) ?>" id="<?= htmlspecialcharsbx($formName) ?>"
                  method="post" target="_top" action="<?= $authUrl ?>" class="ob-auth__form-inner">
                <?php if ($backUrl !== ''): ?>
                    <input type="hidden" name="backurl" value="<?= $backUrl ?>">
                <?php endif; ?>
                <input type="hidden" name="AUTH_FORM" value="Y">
                <input type="hidden" name="TYPE" value="SEND_PWD">
                <input type="hidden" name="USER_EMAIL">

                <div class="ob-field">
                    <label for="forgot_login">Логин или e-mail</label>
                    <input type="text" name="USER_LOGIN" id="forgot_login" maxlength="255"
                           value="<?= $arResult['USER_LOGIN'] ?? '' ?>"
                           autocomplete="username" placeholder="Логин или email">
                </div>

                <?php if ($arResult['PHONE_REGISTRATION']): ?>
                    <div class="ob-field">
                        <label for="forgot_phone">Номер телефона</label>
                        <input type="tel" name="USER_PHONE_NUMBER" id="forgot_phone" maxlength="255"
                               autocomplete="tel" placeholder="Номер телефона">
                        <small class="ob-auth__note">На ваш номер телефона будет выслано СМС с кодом для смены пароля.</small>
                    </div>
                <?php endif; ?>

                <?php if ($arResult['USE_CAPTCHA'] == 'Y'): ?>
                    <div class="ob-field ob-auth__captcha">
                        <label for="<?= htmlspecialcharsbx($captchaId) ?>">
                            <?= Loc::getMessage('system_auth_captcha') ?> *
                        </label>
                        <div class="ob-auth__captcha-row">
                            <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['CAPTCHA_CODE'] ?? '') ?>">
                            <img src="/bitrix/tools/captcha.php?captcha_sid=<?= urlencode((string)($arResult['CAPTCHA_CODE'] ?? '')) ?>"
                                 width="180" height="40" alt="CAPTCHA">
                            <input type="text" name="captcha_word" id="<?= htmlspecialcharsbx($captchaId) ?>"
                                   maxlength="50" autocomplete="off" placeholder="Слово на картинке">
                        </div>
                    </div>
                <?php endif; ?>

                <button type="submit" name="send_account_info" class="ob-button ob-auth__submit">
                    Выслать
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </button>

                <p class="ob-auth__note">
                    Контрольная строка для смены пароля, а также ваши регистрационные данные, будут высланы вам по email.
                </p>
            </form>

            <div class="ob-auth__alt">
                Вспомнили пароль? <a href="<?= $authLink ?>"><?= Loc::getMessage('AUTH_AUTH') ?></a>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        'use strict';

        var form = document.forms['<?= CUtil::JSEscape($formName) ?>'];
        if (!form) {
            return;
        }

        form.onsubmit = function () {
            try {
                form.USER_EMAIL.value = form.USER_LOGIN.value;
            } catch (e) {
            }
        };

        try {
            if (form.USER_LOGIN) {
                form.USER_LOGIN.focus();
            }
        } catch (e) {
        }
    })();
</script>
<?php
$APPLICATION->SetTitle('Восстановить доступ к аккаунту');

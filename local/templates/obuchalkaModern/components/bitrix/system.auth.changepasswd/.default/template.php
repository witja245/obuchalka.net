<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$changeNotices = [];
$changeErrors = [];

$collectChangeMessage = static function ($message, string $defaultType = 'ERROR') use (&$changeNotices, &$changeErrors) {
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
        $changeNotices[] = $text;
    } else {
        $changeErrors[] = $text;
    }
};

if (!empty($arParams['~AUTH_RESULT'])) {
    $collectChangeMessage($arParams['~AUTH_RESULT']);
}
if (!empty($arResult['ERROR_MESSAGE'])) {
    $collectChangeMessage($arResult['ERROR_MESSAGE']);
}

$formName = 'bform';
$backUrl = (string)($arResult['BACKURL'] ?? '');
$actionUrl = (string)($arResult['AUTH_URL'] ?? '');
if ($actionUrl === '') {
    $actionUrl = htmlspecialcharsbx($APPLICATION->GetCurPageParam());
}
$authLink = (string)($arResult['AUTH_AUTH_URL'] ?? '/auth/?login=yes');
$lastLogin = (string)($arResult['LAST_LOGIN'] ?? ($arResult['USER_LOGIN'] ?? ''));
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li><a href="/auth/">Вход</a></li>
                <li aria-current="page">Смена пароля</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Безопасность аккаунта</p>
            <h1 class="ob-page-title">Новый пароль<span>.</span></h1>
            <p class="ob-page-hero__lead">Введите контрольную строку из письма и придумайте новый пароль для входа на сайт.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-auth ob-auth--single">
    <div class="ob-container ob-auth__layout">
        <div class="ob-contact-form ob-auth__form">
            <p class="ob-kicker ob-kicker--lime">Смена пароля</p>
            <h2 class="ob-auth__title"><?= GetMessage('AUTH_CHANGE_PASSWORD') ?></h2>
            <p class="ob-auth__hint">Контрольная строка находится в письме, которое мы отправили на ваш e-mail.</p>

            <?php foreach ($changeErrors as $changeError): ?>
                <div class="ob-form-errors" role="alert"><?= $changeError ?></div>
            <?php endforeach; ?>

            <?php foreach ($changeNotices as $changeNotice): ?>
                <div class="ob-form-success" role="status"><?= $changeNotice ?></div>
            <?php endforeach; ?>

            <form method="post" action="<?= $actionUrl ?>" name="<?= $formName ?>"
                  id="<?= $formName ?>" class="ob-auth__form-inner">
                <?php if ($backUrl !== ''): ?>
                    <input type="hidden" name="backurl" value="<?= $backUrl ?>">
                <?php endif; ?>
                <input type="hidden" name="AUTH_FORM" value="Y">
                <input type="hidden" name="TYPE" value="CHANGE_PWD">

                <div class="ob-field">
                    <label for="change_login"><?= GetMessage('AUTH_LOGIN') ?></label>
                    <input type="text" name="USER_LOGIN" id="change_login" maxlength="50"
                           value="<?= $lastLogin ?>" autocomplete="username" placeholder="Логин">
                </div>

                <div class="ob-field">
                    <label for="change_checkword"><?= GetMessage('AUTH_CHECKWORD') ?></label>
                    <input type="text" name="USER_CHECKWORD" id="change_checkword" maxlength="50"
                           value="<?= $arResult['USER_CHECKWORD'] ?? '' ?>"
                           autocomplete="off" placeholder="Контрольная строка из письма">
                </div>

                <div class="ob-field">
                    <label for="change_password"><?= GetMessage('AUTH_NEW_PASSWORD_REQ') ?></label>
                    <input type="password" name="USER_PASSWORD" id="change_password" maxlength="255"
                           value="<?= $arResult['USER_PASSWORD'] ?? '' ?>"
                           autocomplete="new-password" placeholder="Новый пароль">
                    <?php if ($arResult['SECURE_AUTH']): ?>
                        <small class="ob-auth__note"><?= GetMessage('AUTH_SECURE_NOTE') ?></small>
                    <?php endif; ?>
                </div>

                <div class="ob-field">
                    <label for="change_confirm_password"><?= GetMessage('AUTH_NEW_PASSWORD_CONFIRM') ?></label>
                    <input type="password" name="USER_CONFIRM_PASSWORD" id="change_confirm_password" maxlength="255"
                           value="<?= $arResult['USER_CONFIRM_PASSWORD'] ?? '' ?>"
                           autocomplete="new-password" placeholder="Повторите новый пароль">
                </div>

                <?php if (($arResult['USE_CAPTCHA'] ?? 'N') === 'Y'): ?>
                    <div class="ob-field ob-auth__captcha">
                        <label for="change_captcha_word"><?= GetMessage('AUTH_CAPTCHA_PROMT') ?></label>
                        <div class="ob-auth__captcha-row">
                            <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['CAPTCHA_CODE'] ?? '') ?>">
                            <img src="/bitrix/tools/captcha.php?captcha_sid=<?= urlencode((string)($arResult['CAPTCHA_CODE'] ?? '')) ?>"
                                 width="180" height="40" alt="CAPTCHA">
                            <input type="text" name="captcha_word" id="change_captcha_word" maxlength="50"
                                   autocomplete="off" placeholder="Код с картинки">
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($arResult['GROUP_POLICY']['PASSWORD_REQUIREMENTS'])): ?>
                    <p class="ob-auth__req"><?= $arResult['GROUP_POLICY']['PASSWORD_REQUIREMENTS'] ?></p>
                <?php endif; ?>

                <button type="submit" name="change_pwd" class="ob-button ob-auth__submit">
                    <?= GetMessage('AUTH_CHANGE') ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </button>

                <p class="ob-auth__note"><?= GetMessage('AUTH_REQ') ?></p>
            </form>

            <div class="ob-auth__alt">
                Нет контрольной строки? <a href="/auth/?forgot_password=yes">Запросить новую</a>
                <br>
                <a href="<?= $authLink ?>"><?= GetMessage('AUTH_AUTH') ?></a>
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

        try {
            if (form.USER_LOGIN) {
                form.USER_LOGIN.focus();
            }
        } catch (e) {
        }
    })();
</script>
<?php
$APPLICATION->SetTitle('Смена пароля');

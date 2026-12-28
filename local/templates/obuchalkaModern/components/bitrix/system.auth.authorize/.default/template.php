<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * Собираем сообщения компонента в единый формат, чтобы показать их
 * в оформлении нового шаблона.
 */
$authNotices = [];
$authErrors = [];

$collectAuthMessage = static function ($message, string $defaultType = 'ERROR') use (&$authNotices, &$authErrors) {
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
        $authNotices[] = $text;
    } else {
        $authErrors[] = $text;
    }
};

if (!empty($arParams['~AUTH_RESULT'])) {
    $collectAuthMessage($arParams['~AUTH_RESULT']);
}
if (!empty($arResult['ERROR_MESSAGE'])) {
    $collectAuthMessage($arResult['ERROR_MESSAGE']);
}

$formName = $arResult['FORM_NAME'] ?? 'form_auth';
$backUrl = (string)($arResult['BACKURL'] ?? '');
$lastLogin = (string)($arResult['LAST_LOGIN'] ?? '');
$registerUrl = (string)($arResult['AUTH_REGISTER_URL'] ?? '');
$forgotPasswordUrl = (string)($arResult['AUTH_FORGOT_PASSWORD_URL'] ?? '');
$showLinks = ($arParams['NOT_SHOW_LINKS'] ?? 'N') !== 'Y';
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li aria-current="page">Вход в аккаунт</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Личный кабинет</p>
            <h1 class="ob-page-title">С возвращением<span>.</span></h1>
            <p class="ob-page-hero__lead">Войдите в аккаунт, чтобы управлять профилем, писать комментарии и возвращаться к сохранённым материалам.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-auth">
    <div class="ob-container ob-auth__layout">
        <div class="ob-auth__copy">
            <p class="ob-kicker">Аккаунт obuchalka.net</p>
            <h2 class="ob-section-title">Всё нужное<br>под рукой.</h2>
            <p class="ob-auth__lead">Один аккаунт для работы с сайтом: профиль, комментарии и история обращений в одном месте.</p>
            <ul class="ob-contact-tips ob-auth__tips">
                <li><strong>Личный кабинет</strong>Редактируйте профиль и контактные данные.</li>
                <li><strong>Комментарии</strong>Обсуждайте статьи и задавайте вопросы от своего имени.</li>
                <li><strong>История</strong>Возвращайтесь к материалам, которые уже читали.</li>
            </ul>
        </div>

        <div class="ob-contact-form ob-auth__form">
            <p class="ob-kicker ob-kicker--lime">Вход</p>
            <h2 class="ob-auth__title"><?= GetMessage('AUTH_TITLE') ?></h2>
            <p class="ob-auth__hint">Введите логин и пароль, указанные при регистрации.</p>

            <?php foreach ($authErrors as $authError): ?>
                <div class="ob-form-errors" role="alert"><?= $authError ?></div>
            <?php endforeach; ?>

            <?php foreach ($authNotices as $authNotice): ?>
                <div class="ob-form-success" role="status"><?= $authNotice ?></div>
            <?php endforeach; ?>

            <form name="<?= htmlspecialcharsbx($formName) ?>" method="post" target="_top"
                  action="<?= $arResult['AUTH_URL'] ?? '' ?>" class="ob-auth__form-inner">
                <input type="hidden" name="AUTH_FORM" value="Y">
                <input type="hidden" name="TYPE" value="AUTH">
                <?php if ($backUrl !== ''): ?>
                    <input type="hidden" name="backurl" value="<?= $backUrl ?>">
                <?php endif; ?>
                <?php foreach (($arResult['POST'] ?? []) as $key => $value): ?>
                    <input type="hidden" name="<?= $key ?>" value="<?= $value ?>">
                <?php endforeach; ?>

                <div class="ob-field">
                    <label for="INPUT_USER_LOGIN"><?= GetMessage('AUTH_LOGIN') ?></label>
                    <input type="text" name="USER_LOGIN" id="INPUT_USER_LOGIN" maxlength="255"
                           value="<?= $lastLogin ?>" autocomplete="username"
                           placeholder="Логин или e-mail" required>
                </div>

                <div class="ob-field">
                    <label for="INPUT_USER_PASSWORD"><?= GetMessage('AUTH_PASSWORD') ?></label>
                    <input type="password" name="USER_PASSWORD" id="INPUT_USER_PASSWORD" maxlength="255"
                           autocomplete="current-password" placeholder="Ваш пароль" required>
                    <?php if (!empty($arResult['SECURE_AUTH'])): ?>
                        <small class="ob-auth__note"><?= GetMessage('AUTH_SECURE_NOTE') ?></small>
                    <?php endif; ?>
                </div>

                <?php if (!empty($arResult['CAPTCHA_CODE'])): ?>
                    <div class="ob-field ob-auth__captcha">
                        <label for="auth_captcha_word"><?= GetMessage('AUTH_CAPTCHA_PROMT') ?></label>
                        <div class="ob-auth__captcha-row">
                            <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['CAPTCHA_CODE'] ?? '') ?>">
                            <img src="/bitrix/tools/captcha.php?captcha_sid=<?= urlencode((string)($arResult['CAPTCHA_CODE'] ?? '')) ?>"
                                 alt="CAPTCHA" width="180" height="40">
                            <input type="text" name="captcha_word" id="auth_captcha_word" maxlength="50"
                                   autocomplete="off" required>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="ob-auth__row">
                    <?php if (($arResult['STORE_PASSWORD'] ?? 'Y') === 'Y'): ?>
                        <label class="ob-auth__remember" for="USER_REMEMBER">
                            <input type="checkbox" id="USER_REMEMBER" name="USER_REMEMBER" value="Y">
                            <span><?= GetMessage('AUTH_REMEMBER_ME') ?></span>
                        </label>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>

                    <?php if ($showLinks && $forgotPasswordUrl !== ''): ?>
                        <noindex>
                            <a class="ob-auth__link" href="<?= $forgotPasswordUrl ?>"
                               rel="nofollow"><?= GetMessage('AUTH_FORGOT_PASSWORD_2') ?></a>
                        </noindex>
                    <?php endif; ?>
                </div>

                <button type="submit" name="Login" value="Y" class="ob-button ob-auth__submit">
                    <?= GetMessage('AUTH_AUTHORIZE') ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </button>

                <p class="ob-auth__note"><?= GetMessage('AUTH_FORM_NOTE') ?></p>
            </form>

            <?php if (!empty($arResult['AUTH_SERVICES'])): ?>
                <div class="ob-auth__social">
                    <span class="ob-auth__divider">или войдите через</span>
                    <?php
                    $APPLICATION->IncludeComponent('bitrix:socserv.auth.form', '', [
                        'AUTH_SERVICES' => $arResult['AUTH_SERVICES'],
                        'AUTH_URL' => $arResult['AUTH_URL'],
                        'POST' => $arResult['POST'],
                    ], $component, ['HIDE_ICONS' => 'Y']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if ($showLinks && $registerUrl !== ''): ?>
                <div class="ob-auth__alt">
                    Нет аккаунта? <a href="<?= $registerUrl ?>"><?= GetMessage('AUTH_REGISTER') ?></a>
                </div>
            <?php endif; ?>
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

        <?php if ($lastLogin !== ''): ?>
        try {
            form.USER_PASSWORD.focus();
        } catch (e) {
        }
        <?php else: ?>
        try {
            form.USER_LOGIN.focus();
        } catch (e) {
        }
        <?php endif; ?>
    })();
</script>

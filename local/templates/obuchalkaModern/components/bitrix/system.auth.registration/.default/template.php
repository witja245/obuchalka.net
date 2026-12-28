<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if ($arResult['SHOW_SMS_FIELD'] == true) {
    CJSCore::Init('phone_auth');
}

$registerNotices = [];
$registerErrors = [];

$collectRegisterMessage = static function ($message, string $defaultType = 'ERROR') use (&$registerNotices, &$registerErrors) {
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
        $registerNotices[] = $text;
    } else {
        $registerErrors[] = $text;
    }
};

if (!empty($arParams['~AUTH_RESULT'])) {
    $collectRegisterMessage($arParams['~AUTH_RESULT']);
}
if (!empty($arResult['ERROR_MESSAGE'])) {
    $collectRegisterMessage($arResult['ERROR_MESSAGE']);
}

$formName = 'bform';
$authUrl = (string)($arResult['AUTH_URL'] ?? '');
$loginUrl = (string)($arResult['AUTH_AUTH_URL'] ?? '/auth/?login=yes');
$loginUrlValue = (string)($arResult['USER_LOGIN'] ?? '');
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li aria-current="page">Регистрация</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Аккаунт obuchalka.net</p>
            <h1 class="ob-page-title">Создайте аккаунт<span>.</span></h1>
            <p class="ob-page-hero__lead">Профиль, комментарии и история обращений — один аккаунт для всех разделов сайта.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-auth">
    <div class="ob-container ob-auth__layout">
        <div class="ob-auth__copy">
            <p class="ob-kicker">Зачем регистрироваться</p>
            <h2 class="ob-section-title">Меньше<br>лишних шагов.</h2>
            <p class="ob-auth__lead">Создайте аккаунт, чтобы не заполнять контактные данные при каждом обращении и держать историю в одном месте.</p>
            <ul class="ob-contact-tips ob-auth__tips">
                <li><strong>Профиль</strong>Храните контактные данные и настройки аккаунта.</li>
                <li><strong>Комментарии</strong>Обсуждайте статьи и задавайте вопросы от своего имени.</li>
                <li><strong>История</strong>Возвращайтесь к материалам и обращениям без поиска.</li>
            </ul>
        </div>

        <div class="ob-contact-form ob-auth__form">
            <p class="ob-kicker ob-kicker--lime">Регистрация</p>
            <h2 class="ob-auth__title">Завести аккаунт</h2>
            <p class="ob-auth__hint">Заполните форму — это займёт пару минут.</p>

            <?php foreach ($registerErrors as $registerError): ?>
                <div class="ob-form-errors" role="alert"><?= $registerError ?></div>
            <?php endforeach; ?>

            <?php foreach ($registerNotices as $registerNotice): ?>
                <div class="ob-form-success" role="status"><?= $registerNotice ?></div>
            <?php endforeach; ?>

            <?php if ($arResult['SHOW_EMAIL_SENT_CONFIRMATION']): ?>
                <div class="ob-form-success" role="status">
                    На указанный в форме e-mail было выслано письмо с информацией о подтверждении регистрации.
                </div>
            <?php endif; ?>

            <noindex>
                <?php if ($arResult['SHOW_SMS_FIELD'] == true): ?>
                    <form method="post" action="<?= $authUrl ?>" name="<?= $formName ?>"
                          id="<?= $formName ?>" class="ob-auth__form-inner">
                        <input type="hidden" name="SIGNED_DATA" value="<?= htmlspecialcharsbx($arResult['SIGNED_DATA'] ?? '') ?>">

                        <div class="ob-field">
                            <label for="reg_sms_code"><?= GetMessage('main_register_sms_code') ?> *</label>
                            <input type="text" name="SMS_CODE" id="reg_sms_code"
                                   value="<?= htmlspecialcharsbx($arResult['SMS_CODE'] ?? '') ?>"
                                   autocomplete="one-time-code" inputmode="numeric" placeholder="Код из СМС">
                        </div>

                        <button type="submit" name="code_submit_button" class="ob-button ob-auth__submit">
                            <?= GetMessage('main_register_sms_send') ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </button>

                        <div id="bx_register_error" class="ob-form-errors" style="display:none"><? ShowError('error') ?></div>
                        <div id="bx_register_resend" class="ob-auth__resend"></div>
                    </form>

                    <script>
                        new BX.PhoneAuth({
                            containerId: 'bx_register_resend',
                            errorContainerId: 'bx_register_error',
                            interval: <?= (int)($arResult['PHONE_CODE_RESEND_INTERVAL'] ?? 60) ?>,
                            data: <?= CUtil::PhpToJSObject(['signedData' => $arResult['SIGNED_DATA'] ?? '']) ?>,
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
                <?php elseif (!$arResult['SHOW_EMAIL_SENT_CONFIRMATION']): ?>
                    <form method="post" action="<?= $authUrl ?>" name="<?= $formName ?>"
                          id="<?= $formName ?>" class="ob-auth__form-inner" enctype="multipart/form-data">
                        <input type="hidden" name="AUTH_FORM" value="Y">
                        <input type="hidden" name="TYPE" value="REGISTRATION">

                        <div class="ob-auth__grid">
                            <div class="ob-field">
                                <label for="reg_name">Имя</label>
                                <input type="text" name="USER_NAME" id="reg_name" maxlength="50"
                                       value="<?= $arResult['USER_NAME'] ?? '' ?>"
                                       autocomplete="given-name" placeholder="Имя">
                            </div>
                            <div class="ob-field">
                                <label for="reg_last_name">Фамилия</label>
                                <input type="text" name="USER_LAST_NAME" id="reg_last_name" maxlength="50"
                                       value="<?= $arResult['USER_LAST_NAME'] ?? '' ?>"
                                       autocomplete="family-name" placeholder="Фамилия">
                            </div>
                        </div>

                        <div class="ob-field">
                            <label for="reg_login">Логин</label>
                            <input type="text" name="USER_LOGIN" id="reg_login" maxlength="50"
                                   value="<?= $loginUrlValue ?>"
                                   autocomplete="username" placeholder="Логин">
                        </div>

                        <?php if ($arResult['EMAIL_REGISTRATION']): ?>
                            <div class="ob-field">
                                <label for="reg_email">Email</label>
                                <input type="email" name="USER_EMAIL" id="reg_email" maxlength="255"
                                       value="<?= $arResult['USER_EMAIL'] ?? '' ?>"
                                       autocomplete="email" placeholder="name@example.com">
                            </div>
                        <?php endif; ?>

                        <?php if ($arResult['PHONE_REGISTRATION']): ?>
                            <div class="ob-field">
                                <label for="reg_phone">Телефон</label>
                                <input type="tel" name="USER_PHONE_NUMBER" id="reg_phone" maxlength="255"
                                       value="<?= htmlspecialcharsbx($arResult['USER_PHONE_NUMBER'] ?? '') ?>"
                                       autocomplete="tel" placeholder="+7 (___) ___-__-__">
                            </div>
                        <?php endif; ?>

                        <div class="ob-field">
                            <label for="reg_password">Пароль</label>
                            <input type="password" name="USER_PASSWORD" id="reg_password" maxlength="255"
                                   autocomplete="new-password" placeholder="Придумайте пароль">
                            <?php if ($arResult['SECURE_AUTH']): ?>
                                <small class="ob-auth__note"><?= GetMessage('AUTH_SECURE_NOTE') ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="ob-field">
                            <label for="reg_confirm_password">Подтверждение пароля</label>
                            <input type="password" name="USER_CONFIRM_PASSWORD" id="reg_confirm_password" maxlength="255"
                                   autocomplete="new-password" placeholder="Повторите пароль">
                        </div>

                        <?php if ($arResult['USER_PROPERTIES']['SHOW'] == 'Y'): ?>
                            <div class="ob-auth__extra">
                                <p class="ob-auth__extra-title">
                                    <?= trim((string)($arParams['USER_PROPERTY_NAME'] ?? '')) !== ''
                                        ? htmlspecialcharsbx($arParams['USER_PROPERTY_NAME'])
                                        : GetMessage('USER_TYPE_EDIT_TAB') ?>
                                </p>
                                <?php foreach ($arResult['USER_PROPERTIES']['DATA'] as $FIELD_NAME => $arUserField): ?>
                                    <div class="ob-auth__field">
                                        <?php if ($arUserField['MANDATORY'] == 'Y'): ?>
                                            <span class="ob-auth__required">*</span>
                                        <?php endif; ?>
                                        <?php $APPLICATION->IncludeComponent(
                                            'bitrix:system.field.edit',
                                            $arUserField['USER_TYPE']['USER_TYPE_ID'],
                                            [
                                                'bVarsFromForm' => $arResult['bVarsFromForm'],
                                                'arUserField' => $arUserField,
                                                'form_name' => $formName,
                                            ],
                                            null,
                                            ['HIDE_ICONS' => 'Y']
                                        ); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($arResult['USE_CAPTCHA'] == 'Y'): ?>
                            <div class="ob-field ob-auth__captcha">
                                <label for="reg_captcha_word"><?= GetMessage('AUTH_CAPTCHA_PROMT') ?></label>
                                <div class="ob-auth__captcha-row">
                                    <input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult['CAPTCHA_CODE'] ?? '') ?>">
                                    <img src="/bitrix/tools/captcha.php?captcha_sid=<?= urlencode((string)($arResult['CAPTCHA_CODE'] ?? '')) ?>"
                                         width="180" height="40" alt="CAPTCHA">
                                    <input type="text" name="captcha_word" id="reg_captcha_word" maxlength="50"
                                           autocomplete="off" placeholder="Слово на картинке">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="ob-auth__agree">
                            <?php $APPLICATION->IncludeComponent('bitrix:main.userconsent.request', '', [
                                'ID' => COption::getOptionString('main', 'new_user_agreement', ''),
                                'IS_CHECKED' => 'Y',
                                'AUTO_SAVE' => 'N',
                                'IS_LOADED' => 'Y',
                                'ORIGINATOR_ID' => $arResult['AGREEMENT_ORIGINATOR_ID'],
                                'ORIGIN_ID' => $arResult['AGREEMENT_ORIGIN_ID'],
                                'INPUT_NAME' => $arResult['AGREEMENT_INPUT_NAME'],
                                'REPLACE' => [
                                    'button_caption' => GetMessage('AUTH_REGISTER'),
                                    'fields' => [
                                        rtrim(GetMessage('AUTH_NAME'), ':'),
                                        rtrim(GetMessage('AUTH_LAST_NAME'), ':'),
                                        rtrim(GetMessage('AUTH_LOGIN_MIN'), ':'),
                                        rtrim(GetMessage('AUTH_PASSWORD_REQ'), ':'),
                                        rtrim(GetMessage('AUTH_EMAIL'), ':'),
                                    ],
                                ],
                            ]); ?>
                        </div>

                        <button type="submit" name="Register" class="ob-button ob-auth__submit">
                            Присоединиться
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </button>

                        <p class="ob-auth__note"><?= GetMessage('AUTH_FORM_NOTE') ?></p>
                    </form>

                    <div class="ob-auth__alt">
                        Уже есть аккаунт? <a href="<?= $loginUrl ?>">Войти в свой аккаунт</a>
                    </div>
                <?php endif; ?>
            </noindex>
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
            if (form.USER_NAME) {
                form.USER_NAME.focus();
            }
        } catch (e) {
        }
    })();
</script>
<?php
$APPLICATION->SetTitle('Регистрация');

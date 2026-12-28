<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<form class="ob-brief" action="<?= htmlspecialcharsbx(POST_FORM_ACTION_URI) ?>" method="post"<? if ($arParams['SHOW_SERVICE_FIELDS'] === 'Y'): ?> data-contact-form<? endif; ?>>
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="PARAMS_HASH" value="<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">
    <? if (!empty($arResult['ERROR_MESSAGE'])): ?><div class="ob-form-errors" role="alert"><? foreach ($arResult['ERROR_MESSAGE'] as $error): ?><div><?= htmlspecialcharsbx($error) ?></div><? endforeach; ?></div><? endif; ?>
    <? if (!empty($arResult['OK_MESSAGE'])): ?><div class="ob-form-success" role="status"><?= htmlspecialcharsbx($arResult['OK_MESSAGE']) ?></div><? endif; ?>
    <div class="ob-brief__row">
        <div class="ob-field"><label for="feedback-name-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">Ваше имя *</label><input id="feedback-name-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>" name="user_name" type="text" maxlength="100" value="<?= htmlspecialcharsbx($arResult['AUTHOR_NAME']) ?>" placeholder="Как к вам обращаться" required></div>
        <div class="ob-field"><label for="feedback-email-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">E-mail для ответа *</label><input id="feedback-email-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>" name="user_email" type="email" maxlength="190" value="<?= htmlspecialcharsbx($arResult['AUTHOR_EMAIL']) ?>" placeholder="name@example.ru" required></div>
    </div>
    <? if ($arParams['SHOW_SERVICE_FIELDS'] === 'Y'): ?>
    <div class="ob-field"><label for="feedback-service">Какая услуга нужна?</label><select id="feedback-service" name="service"><option value="unknown">Пока не знаю / нужна консультация</option><option value="bitrix24">Модуль или разработка для Битрикс24</option><option value="integration">Интеграция и обмен данными</option><option value="bitrix">Доработка сайта на 1С-Битрикс</option></select></div>
    <div class="ob-field"><label for="feedback-site">Ссылка на сайт, если есть</label><input id="feedback-site" name="site" type="url" placeholder="https://example.ru"></div>
    <? endif; ?>
    <div class="ob-field"><label for="feedback-message-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>">Что нужно сделать? *</label><textarea id="feedback-message-<?= htmlspecialcharsbx($arResult['PARAMS_HASH']) ?>" name="MESSAGE" maxlength="5000" placeholder="Опишите задачу по 1С-Битрикс или Битрикс24" required><?= htmlspecialcharsbx($arResult['MESSAGE']) ?></textarea></div>
    <label class="ob-consent"><input type="checkbox" required><span>Согласен с <a href="/threads/privacy-policy/" target="_blank">политикой обработки персональных данных</a> *</span></label>
    <button class="ob-button" type="submit">Отправить задачу →</button>
</form>

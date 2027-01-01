<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
/**
 * Шаблон формы обратной связи в новом дизайне obuchalkaNew.
 * Компонент bitrix:main.feedback ожидает поля: user_name, user_email, MESSAGE, submit, PARAMS_HASH.
 *
 * @var array $arParams
 * @var array $arResult
 */
?>
<?php if (!empty($arResult["ERROR_MESSAGE"])): ?>
    <div class="form-alerts">
        <?php foreach ($arResult["ERROR_MESSAGE"] as $v): ?>
            <div class="form-error"><?= $v ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($arResult["OK_MESSAGE"] <> ''): ?>
    <div class="form-success"><?= $arResult["OK_MESSAGE"] ?></div>
<?php else: ?>
    <form class="form" action="<?= POST_FORM_ACTION_URI ?>" method="POST">
        <?= bitrix_sessid_post() ?>
        <div class="form-row">
            <div class="field">
                <label for="mf_name">Имя *</label>
                <input id="mf_name" name="user_name" type="text" placeholder="Как к вам обращаться" value="<?= $arResult["AUTHOR_NAME"] ?>" required />
            </div>
            <div class="field">
                <label for="mf_email">E-mail *</label>
                <input id="mf_email" name="user_email" type="email" placeholder="you@company.ru" value="<?= $arResult["AUTHOR_EMAIL"] ?>" required />
            </div>
        </div>
        <div class="field">
            <label for="mf_message">Описание задачи *</label>
            <textarea id="mf_message" name="MESSAGE" placeholder="Что хотите автоматизировать или изменить? Что уже пробовали?" required><?= $arResult["MESSAGE"] ?></textarea>
        </div>
        <?php if ($arParams["USE_CAPTCHA"] == "Y"): ?>
            <div class="field">
                <label for="mf_captcha">Код с картинки *</label>
                <input id="mf_captcha" type="text" name="captcha_word" maxlength="50" required />
                <input type="hidden" name="captcha_sid" value="<?= $arResult["capCode"] ?>" />
                <img src="/bitrix/tools/captcha.php?captcha_sid=<?= $arResult["capCode"] ?>" width="180" height="38" alt="CAPTCHA" />
            </div>
        <?php endif; ?>
        <input type="hidden" name="PARAMS_HASH" value="<?= $arResult["PARAMS_HASH"] ?>" />
        <div>
            <button class="btn btn--primary btn--lg" type="submit" name="submit" value="Y">Отправить заявку</button>
        </div>
        <p class="form-hint">Нажимая кнопку, вы соглашаетесь с политикой конфиденциальности.</p>
    </form>
<?php endif; ?>

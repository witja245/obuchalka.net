<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arResult */
/** @var array $arParams */
global $USER;

// Строим дерево комментариев по PARENT_ID
$roots = [];
$children = [];
foreach ($arResult['ITEMS'] as $item) {
    $pid = (int)$item['PARENT_ID'];
    if ($pid > 0) {
        $children[$pid][] = $item;
    } else {
        $roots[] = $item;
    }
}
$commentCount = count($arResult['ITEMS']);

$formatDate = function ($item) {
    $d = $item['CREATED_DATE'];
    if ($d instanceof \Bitrix\Main\Type\DateTime || $d instanceof \DateTime) {
        return $d->format('d.m.Y H:i');
    }
    return '';
};

$commentAuthor = function ($item) {
    if (!empty($item['AUTHOR_ID'])) {
        $parts = array_filter([
            trim((string)($item['AUTHOR_NAME'] ?? '')),
            trim((string)($item['AUTHOR_LAST_NAME'] ?? '')),
        ]);
        $name = implode(' ', $parts);
        return $name !== '' ? $name : 'Пользователь';
    }
    return trim((string)($item['AUTHOR'] ?? '')) !== '' ? $item['AUTHOR'] : 'Гость';
};

$commentInitial = function ($item) use ($commentAuthor) {
    return mb_strtoupper(mb_substr($commentAuthor($item), 0, 1, 'UTF-8'), 'UTF-8');
};

$isAdmin = $USER->IsAdmin();
$elementId = (int)$arParams['ELEMENT_ID'];

$recaptchaSiteKey = '';
if (!empty($arResult['USE_CAPTCHA']) && class_exists('\Obuchalka\Comments\Main')) {
    $recaptchaSiteKey = (string)\Obuchalka\Comments\Main::get_recaptcha_public_key();
}

$renderComment = null;
$renderComment = function ($item) use (&$renderComment, $children, $formatDate, $commentAuthor, $commentInitial, $isAdmin, $elementId) {
    $isReply = (int)$item['PARENT_ID'] > 0;
    $authorName = $commentAuthor($item);
    ?>
    <div class="comment<?= $isReply ? ' comment--reply' : '' ?>" id="comment-<?= (int)$item['ID'] ?>">
        <div class="comment__avatar<?= !empty($item['AUTHOR_ID']) ? ' comment__avatar--author' : '' ?>"><?= htmlspecialcharsbx($commentInitial($item)) ?></div>
        <div class="comment__body">
            <div class="comment__head">
                <span class="comment__author"><?= htmlspecialcharsbx($authorName) ?></span>
                <?php if (!empty($item['AUTHOR_ID'])): ?><span class="comment__badge">Автор</span><?php endif; ?>
                <span class="comment__time"><?= htmlspecialcharsbx($formatDate($item)) ?></span>
            </div>
            <div class="comment__text"><?= nl2br(htmlspecialcharsbx((string)$item['MESSAGE'])) ?></div>
            <div class="comment__actions">
                <button class="comment__action comment__reply" type="button" data-reply-to="<?= (int)$item['ID'] ?>" data-reply-author="<?= htmlspecialcharsbx($authorName) ?>">Ответить</button>
                <?php if ($isAdmin): ?>
                <form method="post" action="#comments" style="display:inline-flex;" onsubmit="return confirm('Удалить комментарий?');">
                    <?= bitrix_sessid_post() ?>
                    <input type="hidden" name="DELETE_COMMENT_ID" value="<?= (int)$item['ID'] ?>">
                    <input type="hidden" name="ELEMENT_ID" value="<?= $elementId ?>">
                    <button class="comment__action" type="submit">Удалить</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php if (isset($children[(int)$item['ID']])): ?>
        <div class="comment__replies">
            <?php foreach ($children[(int)$item['ID']] as $child): ?>
                <?php $renderComment($child); ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php
};
?>
<section class="comments" id="comments">
    <div class="comments__head">
        <h2 class="comments__title">Комментарии</h2>
        <span class="comments__count"><?= $commentCount ?></span>
    </div>

    <?php if ($commentCount > 0): ?>
    <div class="comment-list">
        <?php foreach ($roots as $item): ?>
            <?php $renderComment($item); ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="comment-form">
        <h3 class="comment-form__title">Оставить комментарий</h3>
        <p class="comment-form__hint">Обсудим? Пишите по делу — про 1С-Битрикс и Битрикс24.</p>

        <?php if (!empty($arResult['SEND_SUCCESS_COMMENTS'])): ?>
            <div class="comment-form__msg" role="status"><?= htmlspecialcharsbx($arResult['SEND_SUCCESS_COMMENTS']) ?></div>
        <?php endif; ?>

        <?php if (!empty($arResult['SEND_ERRORS_COMMENTS'])): ?>
            <div class="comment-form__msg" style="color:#e5484d;">
                <?php foreach ((array)$arResult['SEND_ERRORS_COMMENTS'] as $err): ?>
                    <?= htmlspecialcharsbx($err) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="#comments" class="form" id="send-comment-form">
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="ELEMENT_ID" value="<?= $elementId ?>">
            <input type="hidden" name="PARENT_ID" id="comment-parent-id" value="0">
            <p class="form-hint" id="comment-reply-note" style="display:none;margin:0;"></p>

            <?php if (!$USER->IsAuthorized()): ?>
            <div class="form-row">
                <div class="field">
                    <label for="comment-author">Имя</label>
                    <input id="comment-author" name="AUTHOR" type="text" placeholder="Как вас зовут" value="<?= htmlspecialcharsbx((string)($_REQUEST['AUTHOR'] ?? '')) ?>" required>
                </div>
                <div class="field">
                    <label for="comment-email">E-mail</label>
                    <input id="comment-email" name="EMAIL" type="email" placeholder="you@example.com" value="<?= htmlspecialcharsbx((string)($_REQUEST['EMAIL'] ?? '')) ?>" required>
                </div>
            </div>
            <?php else: ?>
            <input type="hidden" name="AUTHOR_ID" value="<?= (int)$USER->GetID() ?>">
            <?php endif; ?>

            <div class="field">
                <label for="comment-message">Комментарий</label>
                <textarea id="comment-message" name="MESSAGE" placeholder="Ваш комментарий..." required><?= htmlspecialcharsbx((string)($_REQUEST['MESSAGE'] ?? '')) ?></textarea>
            </div>

            <?php if ($recaptchaSiteKey !== ''): ?>
            <div class="g-recaptcha" data-sitekey="<?= htmlspecialcharsbx($recaptchaSiteKey) ?>"></div>
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            <?php endif; ?>

            <button class="btn btn--primary" type="submit">Отправить</button>
        </form>
    </div>
</section>

<script>
(function () {
    'use strict';
    var form = document.getElementById('send-comment-form');
    var parentInput = document.getElementById('comment-parent-id');
    var note = document.getElementById('comment-reply-note');
    if (!form || !parentInput || !note) return;

    document.querySelectorAll('.comment__reply').forEach(function (btn) {
        btn.addEventListener('click', function () {
            parentInput.value = btn.getAttribute('data-reply-to') || '0';
            note.textContent = 'Отвечаете на комментарий: ' + (btn.getAttribute('data-reply-author') || '');
            note.style.display = '';
            var ta = form.querySelector('textarea[name="MESSAGE"]');
            if (ta) ta.focus();
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
})();
</script>

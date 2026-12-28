<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
global $USER;
use Obuchalka\Comments\Main as CommentsMain;
if (!empty($arResult['USE_CAPTCHA'])) {
    \Bitrix\Main\Page\Asset::getInstance()->addJs('https://www.google.com/recaptcha/api.js');
}
$items = $arResult['ITEMS'] ?? [];
$count = count($items);
$elementId = (int)$arParams['ELEMENT_ID'];
$isAdmin = $USER->IsAdmin();

$itemsById = [];
foreach ($items as $item) {
    $itemsById[(int)$item['ID']] = $item;
}

$itemsByParent = [];
foreach ($items as $item) {
    $itemId = (int)$item['ID'];
    $parentId = (int)($item['PARENT_ID'] ?? 0);
    if ($parentId === $itemId || ($parentId > 0 && !isset($itemsById[$parentId]))) {
        $parentId = 0;
    }
    $itemsByParent[$parentId][] = $item;
}

$resolveAuthorName = function (array $item): string {
    $authorId = (int)($item['AUTHOR_ID'] ?? 0);
    $name = $authorId
        ? trim(($item['AUTHOR_LAST_NAME'] ?? '') . ' ' . ($item['AUTHOR_NAME'] ?? '') . ' ' . ($item['AUTHOR_SECOND_NAME'] ?? ''))
        : trim((string)($item['AUTHOR'] ?? ''));
    return $name !== '' ? $name : 'Пользователь';
};

$renderedComments = [];
$renderComment = function (array $item) use (&$renderComment, &$renderedComments, $itemsByParent, $resolveAuthorName, $USER, $arResult, $elementId, $isAdmin) {
    $id = (int)$item['ID'];
    if (isset($renderedComments[$id])) {
        return;
    }
    $renderedComments[$id] = true;

    $name = $resolveAuthorName($item);
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $children = $itemsByParent[$id] ?? [];
    $replyFormId = 'reply-' . $id;
    $replyOpen = (int)($arResult['REPLY_PARENT_ID'] ?? 0) === $id;
    $replyMessage = $replyOpen ? (string)($arResult['REPLY_MESSAGE'] ?? '') : '';
    ?>
    <li class="ob-comment" id="comment-<?= $id ?>">
        <div class="ob-comment__head">
            <? if (!empty($item['AUTHOR_PHOTO'])): ?><img class="ob-comment__avatar" src="<?= htmlspecialcharsbx(CFile::GetPath((int)$item['AUTHOR_PHOTO'])) ?>" alt=""><? else: ?><span class="ob-comment__avatar" aria-hidden="true"><?= htmlspecialcharsbx($initial) ?></span><? endif; ?>
            <div class="ob-comment__author"><strong><?= htmlspecialcharsbx($name) ?></strong><time datetime="<?= htmlspecialcharsbx((string)$item['CREATED_DATE']) ?>"><?= htmlspecialcharsbx(FormatDate('x', MakeTimeStamp($item['CREATED_DATE']))) ?></time></div>
        </div>
        <p class="ob-comment__text"><?= nl2br(htmlspecialcharsbx((string)$item['MESSAGE'])) ?></p>
        <div class="ob-comment__actions">
            <button class="ob-comment__reply-toggle" type="button" data-comment-reply-toggle="<?= $replyFormId ?>" aria-expanded="<?= $replyOpen ? 'true' : 'false' ?>" aria-controls="<?= $replyFormId ?>">Ответить</button>
            <? if ($isAdmin): ?>
                <form class="ob-comment__delete-form" data-comment-delete-form method="post" action="#comments">
                    <?= bitrix_sessid_post() ?>
                    <input type="hidden" name="ELEMENT_ID" value="<?= $elementId ?>">
                    <input type="hidden" name="DELETE_COMMENT_ID" value="<?= $id ?>">
                    <button class="ob-comment__delete" type="submit">Удалить</button>
                </form>
            <? endif; ?>
        </div>
        <form class="ob-comment-reply" id="<?= $replyFormId ?>" action="#comment-<?= $id ?>" method="post"<?= $replyOpen ? '' : ' hidden' ?>>
            <?= bitrix_sessid_post() ?>
            <input type="hidden" name="ELEMENT_ID" value="<?= $elementId ?>">
            <input type="hidden" name="PARENT_ID" value="<?= $id ?>">
            <? if ($USER->IsAuthorized()): ?>
                <input type="hidden" name="AUTHOR_ID" value="<?= (int)$USER->GetID() ?>">
            <? else: ?>
                <div class="ob-brief__row">
                    <div class="ob-field"><label for="reply-name-<?= $id ?>">Ваше имя *</label><input id="reply-name-<?= $id ?>" name="AUTHOR" type="text" maxlength="100" required></div>
                    <div class="ob-field"><label for="reply-email-<?= $id ?>">E-mail *</label><input id="reply-email-<?= $id ?>" name="EMAIL" type="email" maxlength="190" required></div>
                </div>
            <? endif; ?>
            <div class="ob-field"><label for="reply-message-<?= $id ?>">Ответ *</label><textarea id="reply-message-<?= $id ?>" name="MESSAGE" minlength="3" maxlength="255" placeholder="Напишите ответ..." required><?= htmlspecialcharsbx($replyMessage) ?></textarea></div>
            <? if (!empty($arResult['USE_CAPTCHA'])): ?><div class="g-recaptcha" data-sitekey="<?= htmlspecialcharsbx(CommentsMain::get_recaptcha_public_key()) ?>"></div><? endif; ?>
            <label class="ob-consent"><input type="checkbox" required><span>Согласен с <a href="/threads/privacy-policy/" target="_blank">политикой обработки персональных данных</a> *</span></label>
            <div class="ob-comment-reply__actions">
                <button class="ob-button" type="submit">Отправить ответ</button>
                <button class="ob-comment-reply__cancel" type="button" data-comment-reply-cancel="<?= $replyFormId ?>">Отмена</button>
            </div>
        </form>
        <? if ($children): ?>
            <ol class="ob-comment__replies">
                <? foreach ($children as $child) { $renderComment($child); } ?>
            </ol>
        <? endif; ?>
    </li>
    <?
};
?>
<section class="ob-comments" id="comments"><div class="ob-container">
    <div class="ob-comments__header ob-reveal"><div><p class="ob-kicker">Обсуждение статьи</p><h2 class="ob-section-title">Комментарии <span><?= $count ?></span></h2></div><p>Вопрос по коду, уточнение или свой вариант решения — можно обсудить здесь.</p></div>
    <div class="ob-comments__layout"><div class="ob-comments__feed">
        <? if (!empty($arResult['SEND_SUCCESS_COMMENTS']) || !empty($arResult['SEND_ERRORS_COMMENTS'])): ?>
            <div class="ob-comments__messages">
                <? if (!empty($arResult['SEND_SUCCESS_COMMENTS'])): ?><div class="ob-form-success" role="status"><?= htmlspecialcharsbx($arResult['SEND_SUCCESS_COMMENTS']) ?></div><? endif; ?>
                <? if (!empty($arResult['SEND_ERRORS_COMMENTS'])): ?><div class="ob-form-errors" role="alert"><? foreach ((array)$arResult['SEND_ERRORS_COMMENTS'] as $error): ?><div><?= htmlspecialcharsbx($error) ?></div><? endforeach; ?></div><? endif; ?>
            </div>
        <? endif; ?>
        <? if (!$items): ?><div class="ob-comments__empty"><span aria-hidden="true">{ … }</span><h3>Комментариев пока нет</h3><p>Первым задайте вопрос или поделитесь своим опытом по этой теме.</p></div><? endif; ?>
        <ol class="ob-comment-list">
        <? foreach (($itemsByParent[0] ?? []) as $item) { $renderComment($item); } ?>
        </ol>
    </div>
    <form class="ob-comment-form" action="#comments" method="post">
        <?= bitrix_sessid_post() ?><input type="hidden" name="ELEMENT_ID" value="<?= $elementId ?>">
        <h3>Оставить комментарий</h3><p>Комментарий сохраняется на сайте. Пожалуйста, не публикуйте пароли и другие конфиденциальные данные.</p>
        <? if ($USER->IsAuthorized()): ?><input type="hidden" name="AUTHOR_ID" value="<?= (int)$USER->GetID() ?>"><? else: ?>
        <div class="ob-brief__row"><div class="ob-field"><label for="comment-author">Ваше имя *</label><input id="comment-author" name="AUTHOR" type="text" maxlength="100" required></div><div class="ob-field"><label for="comment-email">E-mail *</label><input id="comment-email" name="EMAIL" type="email" maxlength="190" required></div></div>
        <? endif; ?>
        <div class="ob-field"><label for="comment-message">Комментарий *</label><textarea id="comment-message" name="MESSAGE" minlength="3" maxlength="255" placeholder="Напишите вопрос или замечание по статье..." required></textarea></div>
        <? if (!empty($arResult['USE_CAPTCHA'])): ?><div class="g-recaptcha" data-sitekey="<?= htmlspecialcharsbx(CommentsMain::get_recaptcha_public_key()) ?>" style="margin-bottom:16px"></div><? endif; ?>
        <label class="ob-consent"><input type="checkbox" required><span>Согласен с <a href="/threads/privacy-policy/" target="_blank">политикой обработки персональных данных</a> *</span></label>
        <button class="ob-button" type="submit">Добавить комментарий</button>
    </form></div>
</div></section>

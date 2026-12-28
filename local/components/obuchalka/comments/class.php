<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Request;
use Bitrix\Main\Type;
use Obuchalka\Comments\CommentsTable as Comments;
use Obuchalka\Comments\Main as CommentsMain;

class CCheckUpdateAnketsFields extends CBitrixComponent
{
    private const MODULE_ID = 'obuchalka.comments';

    public function onIncludeComponentLang()
    {
        Loc::loadMessages(__FILE__);
    }

    public function onPrepareComponentParams($arParams)
    {
        $arParams['CACHE_TIME'] = isset($arParams['CACHE_TIME']) ? (int)$arParams['CACHE_TIME'] : 3600;
        $arParams['ELEMENT_ID'] = isset($arParams['ELEMENT_ID']) ? (int)$arParams['ELEMENT_ID'] : 0;
        return $arParams;
    }

    public function executeComponent()
    {
        if (!Loader::includeModule(self::MODULE_ID)) {
            ShowError('Module ' . self::MODULE_ID . ' is not installed');
            return;
        }
        $request = Context::getCurrent()->getRequest();
        $this->arResult['USE_CAPTCHA'] = $this->shouldUseCaptcha();
        if ($request->isPost() && $request->get('DELETE_COMMENT_ID') !== null && $this->arParams['ELEMENT_ID']) {
            $this->processCommentDelete($request);
        }
        if ($request->isPost() && $request->get('MESSAGE') !== null && $this->arParams['ELEMENT_ID']) {
            $this->processCommentSubmit($request);
        }
        $this->arResult['ITEMS'] = $this->getComments();
        $this->includeComponentTemplate();
    }

    private function shouldUseCaptcha(): bool
    {
        global $USER;
        return !$USER->IsAuthorized()
            && CommentsMain::get_recaptcha_public_key() !== ''
            && CommentsMain::get_recaptcha_secret_key() !== '';
    }

    private function processCommentSubmit(Request $request): void
    {
        global $USER;
        if (!check_bitrix_sessid()) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Сессия формы устарела. Обновите страницу и попробуйте снова.'];
            return;
        }
        if ((int)$request->get('ELEMENT_ID') !== $this->arParams['ELEMENT_ID']) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Некорректный идентификатор статьи.'];
            return;
        }

        $parentId = max(0, (int)$request->get('PARENT_ID'));
        $this->arResult['REPLY_PARENT_ID'] = $parentId;
        if ($parentId > 0) {
            $parent = Comments::getByPrimary($parentId, [
                'select' => ['ID', 'ELEMENT_ID'],
            ])->fetch();
            if (!$parent || (int)$parent['ELEMENT_ID'] !== $this->arParams['ELEMENT_ID']) {
                $this->arResult['SEND_ERRORS_COMMENTS'] = ['Комментарий, на который вы отвечаете, не найден.'];
                return;
            }
        }

        $name = trim((string)$request->get('AUTHOR'));
        $email = trim((string)$request->get('EMAIL'));
        $message = trim((string)$request->get('MESSAGE'));
        $this->arResult['REPLY_MESSAGE'] = $message;
        if (mb_strlen($message) < 3 || mb_strlen($message) > 255) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Комментарий должен содержать от 3 до 255 символов.'];
            return;
        }
        if (!$USER->IsAuthorized() && ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Укажите имя и корректный e-mail.'];
            return;
        }
        if ($this->arResult['USE_CAPTCHA'] && !CommentsMain::checkRecaptcha((string)$request->getPost('g-recaptcha-response'), $request->getRemoteAddress())) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Проверка капчи не пройдена, попробуйте ещё раз.'];
            return;
        }

        $result = Comments::add([
            'ELEMENT_ID' => $this->arParams['ELEMENT_ID'],
            'AUTHOR_ID' => $USER->IsAuthorized() ? (int)$USER->GetID() : null,
            'PARENT_ID' => $parentId > 0 ? $parentId : null,
            'AUTHOR' => $name,
            'EMAIL' => $email,
            'MESSAGE' => $message,
            'SORT' => 100,
            'CREATED_DATE' => new Type\DateTime(),
        ]);
        if ($result->isSuccess()) {
            $this->arResult['SEND_SUCCESS_COMMENTS'] = $parentId > 0
                ? 'Ответ опубликован.'
                : 'Спасибо за ваш комментарий!';
            unset($this->arResult['REPLY_PARENT_ID'], $this->arResult['REPLY_MESSAGE']);
        } else {
            $this->arResult['SEND_ERRORS_COMMENTS'] = $result->getErrorMessages();
        }
    }

    private function processCommentDelete(Request $request): void
    {
        global $USER, $APPLICATION;
        $deleteId = max(0, (int)$request->get('DELETE_COMMENT_ID'));
        if ($deleteId <= 0) {
            return;
        }
        if (!$USER->IsAdmin()) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Удалять комментарии может только администратор.'];
            return;
        }
        if (!check_bitrix_sessid()) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Сессия формы устарела. Обновите страницу и попробуйте снова.'];
            return;
        }
        $comment = Comments::getByPrimary($deleteId, [
            'select' => ['ID', 'ELEMENT_ID', 'PARENT_ID'],
        ])->fetch();
        if (!$comment || (int)$comment['ELEMENT_ID'] !== $this->arParams['ELEMENT_ID']) {
            $this->arResult['SEND_ERRORS_COMMENTS'] = ['Комментарий не найден.'];
            return;
        }
        $newParentId = (int)$comment['PARENT_ID'] > 0 ? (int)$comment['PARENT_ID'] : null;
        $children = Comments::getList([
            'filter' => ['PARENT_ID' => $deleteId],
            'select' => ['ID'],
        ])->fetchAll();
        foreach ($children as $child) {
            Comments::update((int)$child['ID'], ['PARENT_ID' => $newParentId]);
        }
        $result = Comments::delete($deleteId);
        if ($result->isSuccess()) {
            LocalRedirect($APPLICATION->GetCurPageParam('', ['DELETE_COMMENT_ID']) . '#comments');
            return;
        }
        $this->arResult['SEND_ERRORS_COMMENTS'] = $result->getErrorMessages();
    }

    private function getComments(): array
    {
        return Comments::getList([
            'select' => ['*','AUTHOR_LAST_NAME' => 'USER.LAST_NAME','AUTHOR_NAME' => 'USER.NAME','AUTHOR_SECOND_NAME' => 'USER.SECOND_NAME','AUTHOR_PHOTO' => 'USER.PERSONAL_PHOTO'],
            'filter' => ['ELEMENT_ID' => $this->arParams['ELEMENT_ID']],
            'order' => ['CREATED_DATE' => 'ASC'],
            'runtime' => ['USER' => ['data_type' => \Bitrix\Main\UserTable::class,'reference' => ['=this.AUTHOR_ID' => 'ref.ID']]],
        ])->fetchAll();
    }
}

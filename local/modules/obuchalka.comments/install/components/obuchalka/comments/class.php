<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Type;
use Bitrix\Main\Context;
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
        $arParams['CACHE_TIME'] = isset($arParams['CACHE_TIME'])
            ? intval($arParams['CACHE_TIME'])
            : 3600;

        $arParams['ELEMENT_ID'] = isset($arParams['ELEMENT_ID'])
            ? intval($arParams['ELEMENT_ID'])
            : 0;

        return $arParams;
    }

    public function executeComponent()
    {
        if (!Loader::includeModule(self::MODULE_ID)) {
            ShowError('Module ' . self::MODULE_ID . ' is not installed');
            return;
        }

        $request = Context::getCurrent()->getRequest();

        if ($request->isPost() && $request->get('MESSAGE') && $this->arParams['ELEMENT_ID']) {
            $this->processCommentSubmit($request);
        }

        $this->arResult['ITEMS'] = $this->getComments();

        $this->includeComponentTemplate();
    }

    /**
     * Обработка отправки формы комментария: проверка капчи и сохранение записи
     */
    private function processCommentSubmit(\Bitrix\Main\Request $request): void
    {
        global $USER;

        if (!$USER->IsAuthorized()) {
            $captchaResponse = $request->getPost('g-recaptcha-response');
            $remoteIp = $request->getRemoteAddress();

            if (!CommentsMain::checkRecaptcha($captchaResponse, $remoteIp)) {
                $this->arResult['SEND_ERRORS_COMMENTS'] = ['Проверка капчи не пройдена, попробуйте ещё раз.'];
                return;
            }
        }

        $result = Comments::add([
            'ELEMENT_ID'   => $this->arParams['ELEMENT_ID'],
            'AUTHOR_ID'    => $request->get('AUTHOR_ID') ?: null,
            'AUTHOR'       => $request->get('AUTHOR'),
            'EMAIL'        => $request->get('EMAIL'),
            'MESSAGE'      => $request->get('MESSAGE'),
            'SORT'         => 100,
            'CREATED_DATE' => new Type\DateTime(),
        ]);

        if ($result->isSuccess()) {
            $this->arResult['SEND_SUCCESS_COMMENTS'] = 'Спасибо за ваш комментарий!';
        } else {
            $this->arResult['SEND_ERRORS_COMMENTS'] = $result->getErrorMessages();
        }
    }

    /**
     * Получение списка комментариев по элементу с данными автора
     */
    private function getComments(): array
    {
        return Comments::getList([
            'select' => [
                '*',
                'AUTHOR_LAST_NAME'   => 'USER.LAST_NAME',
                'AUTHOR_NAME'        => 'USER.NAME',
                'AUTHOR_SECOND_NAME' => 'USER.SECOND_NAME',
                'AUTHOR_PHOTO'       => 'USER.PERSONAL_PHOTO',
            ],
            'filter' => [
                'ELEMENT_ID' => $this->arParams['ELEMENT_ID'],
            ],
            'order' => [
                'CREATED_DATE' => 'ASC',
            ],
            'runtime' => [
                'USER' => [
                    'data_type' => \Bitrix\Main\UserTable::class,
                    'reference' => [
                        '=this.AUTHOR_ID' => 'ref.ID',
                    ],
                ],
            ],
        ])->fetchAll();
    }
}
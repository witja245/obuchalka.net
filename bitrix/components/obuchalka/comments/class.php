<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use \Bitrix\Main\UserTable;
use Obuchalka\Comments\CommentsTable as Comments;
use Bitrix\Main\Type;

use CBitrixComponent;
use Bitrix\Main\Application,
    Bitrix\Main\Context,
    Bitrix\Main\Request,
    Bitrix\Main\Server;
class CCheckUpdateAnketsFields extends CBitrixComponent
{
    protected ErrorCollection $errorCollection;
    public function onIncludeComponentLang()
    {
        Loc::loadMessages(__FILE__);
    }

    public function onPrepareComponentParams($arParams)
    {
        // время кеширования
        if (!isset($arParams['CACHE_TIME'])) {
            $arParams['CACHE_TIME'] = 3600;
        } else {
            $arParams['CACHE_TIME'] = intval($arParams['CACHE_TIME']);
        }
        // возвращаем в метод новый массив $arParams

        return $arParams;
    }

    public function executeComponent()
    {
        CModule::IncludeModule('obuchalka.comments');
        $context = Context::getCurrent();
        $request = $context->getRequest();
        $date = date('Y-m-d H:i:s');

        if (!empty($request->get("MESSAGE")) && !empty($request->get("ELEMENT_ID"))) {
            $res = Comments::add(array(
                'ELEMENT_ID' => $request->get("ELEMENT_ID"),
                'AUTHOR_ID' => $request->get("AUTHOR_ID"),
                'AUTHOR' => $request->get("AUTHOR"),
                'EMAIL' => $request->get("EMAIL"),
                'MESSAGE' => $request->get("MESSAGE"),
                'SORT' => '100',
                'CREATED_DATE' => new Type\Date($date, 'Y-m-d H:i:s'),
            ));
            if(!$res->isSuccess()){
                $this->arResult['SEND_ERRORS_COMMENTS'] = $res->getErrorMessages();
            }else{
                $this->arResult['SEND_SUCCESS_COMMENTS'] = 'Спасибо за ваш комментарий!';
            }
        }
        
        $comments = Comments::getList([
            'select' => [
                "*",
                'AUTHOR_LAST_NAME'=> 'USER.LAST_NAME',
                'AUTHOR_NAME'=> 'USER.NAME',
                'AUTHOR_SECOND_NAME'=> 'USER.SECOND_NAME',
                'AUTHOR_PHOTO' => 'USER.PERSONAL_PHOTO'
            ],
            'filter' => [
                'ELEMENT_ID' => $this->arParams["ELEMENT_ID"],
            ],
            'order' => array('CREATED_DATE' => 'ASC'),
            'runtime' => [
                'USER' => [
                    'data_type' => Bitrix\Main\UserTable::class,
                    'reference' => [
                        '=this.AUTHOR_ID' => 'ref.ID',
                    ]
                ],
            ],

            // 'limit'=>3
        ])->fetchAll();

        $this->arResult['ITEMS'] = $comments;

        $this->includeComponentTemplate();
    }




}
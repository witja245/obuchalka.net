<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;

class CCheckUpdateAnketsFields extends CBitrixComponent
{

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
//        p($this->arParams['ELEMENT_ID']);
        p(11111111111);
        CModule::IncludeModule('obuchalka.comments');
        $res = Obuchalka\Comments\CommentsTable::getList([
            'select' => [
                '*',
            ],
            'filter'=>[
                'ELEMENT_ID'=>$this->arParams['ELEMENT_ID']
            ]
        ])->fetchAll();;


        $this->arResult['elements'] = $res;

        $this->includeComponentTemplate();
    }
}
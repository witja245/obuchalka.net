<?php

namespace HighloadBlock;

// пространства имен highloadblock
use Bitrix\Highloadblock\HighloadBlockTable;

// подключаем модуль highloadblock
\Bitrix\Main\Loader::includeModule("highloadblock");

class HighloadClass
{

    /**
     * Список всех highload блоков
     * @return void
     */
    public static function getListHighload()
    {
        $arHlData = \HighloadBlockTable::getList(array(
            'select' => array("*"),
            'order' => array('ID' => 'ASC'),
        ));
        while ($arHlbk = $arHlData->Fetch()) {
            $arrHlblocks[] = $arHlbk;
        }

        return $arrHlblocks;
    }

    /**
     * Выборка записей по фильтру из highload блоков
     * @param $hlId
     * @param $params
     * @return array
     */
    public static function getElementFilterHighload($hlId, $params){
        $arHLBlock = \Bitrix\Highloadblock\HighloadBlockTable::getById(intval($hlId))->fetch();

        $obEntity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($arHLBlock);

        $strEntityDataClass = $obEntity->getDataClass();

        $rsData = $strEntityDataClass::getList($params);

        while ($arItem = $rsData->Fetch()) {
            $arItems[] = $arItem;
        }

        return $arItems;
    }

    /**
     * Добавление записи в highload блок
     * @param $hlId
     * @param $arFields
     * @return mixed
     */
    public static function addHighload($hlId , $arFields){
        $arHLBlock = \Bitrix\Highloadblock\HighloadBlockTable::getById(intval($hlId))->fetch();

        $obEntity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($arHLBlock);

        $strEntityDataClass = $obEntity->getDataClass();
        $obResult = $strEntityDataClass::add($arFields);
        $ID = $obResult->getID();
        $bSuccess = $obResult->isSuccess();

        return $ID;
    }

    /**
     * Обновление записи в highload блоке
     * @param $hlId
     * @param $id
     * @param $arFields
     * @return mixed
     * @throws \Bitrix\Main\SystemException
     */
    public static function updateHighload($hlId, $id, $arFields){
        $arHLBlock = \Bitrix\Highloadblock\HighloadBlockTable::getById(intval($hlId))->fetch();
        $obEntity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($arHLBlock);
        $strEntityDataClass = $obEntity->getDataClass();

        $result = $strEntityDataClass::update(intval($id), $arFields);

        return $result;
    }

    /**
     * Удаление записи из highload блока
     * @param $hlId
     * @param $id
     * @return mixed
     * @throws \Bitrix\Main\SystemException
     */
    public static function del($hlId, $id){
        $arHLBlock = \Bitrix\Highloadblock\HighloadBlockTable::getById(intval($hlId))->fetch();
        $obEntity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($arHLBlock);
        $strEntityDataClass = $obEntity->getDataClass();

        $result = $strEntityDataClass::Delete(intval($id));

        return $result;
    }
}
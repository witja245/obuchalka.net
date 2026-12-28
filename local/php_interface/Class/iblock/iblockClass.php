<?php

namespace iblock;
\Bitrix\Main\Loader::includeModule('iblock');
class iblockClass
{
    /**
     * Получение списка разделов инфоблока по фильтру
     * @param $arFilter
     * @param $select
     * @param $order
     * @return array
     */
    public static function GetSectionFilter($arFilter, $select = ['*', 'UF_*'], $order = ['ID'=>'DESC']){
        \Bitrix\Main\Loader::includeModule('iblock');

        $res = \CIBlockSection::GetList(
            array(),
            $arFilter,
            false,
            $select
        );
        $sectionList = [];
        while ($section = $res->GetNext()) {
            $sectionList[] = $section;

        }

        return $sectionList;
    }

    /**
     * получить элемент Инфоблока
     * @param $iblockId
     * @param $elementId
     * @return void
     */
    public static function getElementIblock($elementId)
    {
        $res = \CIBlockElement::GetByID($elementId);
        $ar_res = $res->GetNext();
        return $ar_res;
    }

}
<?php
namespace tags;
\CModule::IncludeModule('search');
class TagsClass {

    public static function getListTags ($arSelect, $arFilter, $arOrder, $limit = false){

        $rsTags = \CSearchTags::GetList(
            $arSelect,
            $arFilter,
            $arOrder,
            $limit
        );
        while($arTag = $rsTags->Fetch()){
            $arTags[] = $arTag;
        }

        return $arTags;
    }

}
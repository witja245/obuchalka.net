<?php
namespace Obuchalka\Comments;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\Entity\Query\Join;;
/**
 * Class CommentsTable
 *
 * Fields:
 * <ul>
 * <li> ID int mandatory
 * <li> ELEMENT_ID int mandatory
 * <li> AUTHOR_ID int mandatory
 * <li> PARENT_ID int mandatory
 * <li> AUTHOR string(255) mandatory
 * <li> EMAIL string(255) mandatory
 * <li> MESSAGE text optional
 * <li> SORT int optional default 100
 * <li> CREATED_DATE datetime optional default current datetime
 * </ul>
 *
 * @package Bitrix\Iblock
 **/

class CommentsTable extends DataManager
{
    /**
     * Returns DB table name for entity.
     *
     * @return string
     */
    public static function getTableName()
    {
        return 'obuchalka_iblock_comments';
    }

    /**
     * Returns entity map definition.
     *
     * @return array
     */
    public static function getMap()
    {
        return [
            new IntegerField(
                'ID',
                [
                    'primary' => true,
                    'autocomplete' => true,
                    'title' => Loc::getMessage('COMMENTS_ENTITY_ID_FIELD'),
                ]
            ),
            new IntegerField(
                'ELEMENT_ID',
                [
                    'required' => true,
                    'title' => Loc::getMessage('COMMENTS_ENTITY_ELEMENT_ID_FIELD'),
                ]
            ),
            new IntegerField(
                'AUTHOR_ID',
                [
                    'required' => false,
                    'title' => Loc::getMessage('COMMENTS_ENTITY_AUTHOR_ID_FIELD'),
                ]
            ),
            new IntegerField(
                'PARENT_ID',
                [
                    'required' => false,
                    'title' => Loc::getMessage('COMMENTS_ENTITY_PARENT_ID_FIELD'),
                ]
            ),
            new StringField(
                'AUTHOR',
                [
                    'required' => false,
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('COMMENTS_ENTITY_AUTHOR_FIELD'),
                ]
            ),
            new StringField(
                'EMAIL',
                [
                    'required' => false,
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('COMMENTS_ENTITY_EMAIL_FIELD'),
                ]
            ),
            new TextField(
                'MESSAGE',
                [
                    'required' => true,
                    'validation' => function()
                    {
                        return[
                            new LengthValidator(null, 255),
                        ];
                    },
                    'title' => Loc::getMessage('COMMENTS_ENTITY_MESSAGE_FIELD'),
                ]
            ),
            new IntegerField(
                'SORT',
                [
                    'default' => 100,
                    'title' => Loc::getMessage('COMMENTS_ENTITY_SORT_FIELD'),
                ]
            ),
            new DatetimeField(
                'CREATED_DATE',
                [
                    'default' => function()
                    {
                        return new DateTime();
                    },
                    'title' => Loc::getMessage('COMMENTS_ENTITY_CREATED_DATE_FIELD'),
                ]
            ),

        ];
    }


}
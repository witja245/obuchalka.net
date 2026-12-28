<?php

namespace crm;

use Bitrix\Main\Loader;
use Bitrix\Main\SystemException;

class ContactClass
{
    /**
     * Получение всех контактов CRM по фильтру
     *
     * @param array $filter
     * @param array $select
     * @param array $order
     * @param array|false $navStartParams
     * @param array $options
     * @return array
     * @throws SystemException
     */
    public static function getAllByFilter(
        array $filter = [],
        array $select = ['*', 'EMAIL', 'PHONE', 'WEB', 'IM'],
        array $order = ['ID' => 'DESC'],
        $navStartParams = false,
        array $options = []
    ): array {
        self::includeCrm();

        $result = \CCrmContact::GetListEx(
            $order,
            $filter,
            false,
            $navStartParams,
            $select,
            $options
        );

        $contacts = [];
        while ($contact = $result->Fetch()) {
            $contacts[] = $contact;
        }

        return $contacts;
    }

    /**
     * Получение контакта по ID
     *
     * @param int $id
     * @param array $select
     * @return array|null
     * @throws SystemException
     */
    public static function getById(
        int $id,
        array $select = ['*', 'EMAIL', 'PHONE', 'WEB', 'IM']
    ): ?array {
        $contacts = self::getAllByFilter(
            ['=ID' => $id],
            $select,
            [],
            ['nTopCount' => 1]
        );

        return $contacts[0] ?? null;
    }

    /**
     * Количество контактов по фильтру
     *
     * @param array $filter
     * @return int
     * @throws SystemException
     */
    public static function getCount(array $filter = []): int
    {
        self::includeCrm();

        return (int)\Bitrix\Crm\ContactTable::getCount($filter);
    }

    /**
     * @return void
     * @throws SystemException
     */
    private static function includeCrm(): void
    {
        if (!Loader::includeModule('crm')) {
            throw new SystemException('Модуль CRM не установлен');
        }
    }
}

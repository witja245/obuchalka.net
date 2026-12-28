<?php
// local/php_interface/autoload.php
Bitrix\Main\Loader::registerAutoLoadClasses(null, [
    // ключ - имя класса с простанством имен, значение - путь относительно корня сайта к файлу
    'iblock\iblockClass' => '/local/php_interface/Class/iblock/iblockClass.php',
    'HighloadBlock\HighloadClass' => '/local/php_interface/Class/HighloadBlock/HighloadClass.php',
    'tags\TagsClass' => '/local/php_interface/Class/tags/TagsClass.php',
]);
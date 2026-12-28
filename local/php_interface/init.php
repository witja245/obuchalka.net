<?php

require_once($_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/defines.php"); // константы
require_once($_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/functions.php"); // функции
require_once($_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/agents.php"); // агенты
require_once($_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/events.php"); // события
require_once($_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/seo.php"); // SEO: canonical, OG, JSON-LD, 301 со старых URL
require_once($_SERVER["DOCUMENT_ROOT"]."/local/php_interface/autoload.php");// Файл с подключенными классами
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/wsrubi.smtp/classes/general/wsrubismtp.php");
?>
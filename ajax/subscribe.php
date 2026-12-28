<?php
// bitrix api include
define("NO_KEEP_STATISTIC", true);
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");

header('Content-Type: application/json; charset=utf-8');

global $USER;
$arResult = array('status' => 'error');

$email = isset($_REQUEST['email']) ? trim((string)$_REQUEST['email']) : '';
$agree = isset($_REQUEST['agree']) && $_REQUEST['agree'] !== '' && $_REQUEST['agree'] !== '0';

if (!check_bitrix_sessid()) {
    $arResult['msg'] = 'Сессия устарела, обновите страницу.';
} elseif (!$agree) {
    $arResult['msg'] = 'Необходимо согласие на обработку персональных данных.';
} elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $arResult['msg'] = 'Введите корректный e-mail.';
} elseif (!CModule::IncludeModule('subscribe')) {
    $arResult['msg'] = 'Подписка временно недоступна.';
} else {
    // формируем массив с полями для создания подписки
    $arFields = array(
        "USER_ID" => ($USER->IsAuthorized() ? $USER->GetID() : false),
        "FORMAT" => "html",
        "EMAIL" => $email,
        "ACTIVE" => "N",
        "RUB_ID" => array(1),
        "SEND_CONFIRM" => 'Y'
    );

    $subscr = new CSubscription;

    // создаем подписку
    $ID = $subscr->Add($arFields);
    if ($ID > 0) {
        $arResult['status'] = 'ok';
        $arResult['msg'] = 'Спасибо! Проверьте почту и подтвердите подписку.';
    } else {
        $arResult['msg'] = str_replace("<br>", "", $subscr->LAST_ERROR);
    }
}

echo json_encode($arResult, JSON_UNESCAPED_UNICODE);

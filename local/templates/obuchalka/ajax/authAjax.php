<?php
global $USER;
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
header('Content-Type: application/json');
if ($_REQUEST['method'] == 'register'){

    $login = true;
    $email = true;
    $password = true;
    $confirmPassword = true;
    $errorCaptha = true;

    if (empty($_REQUEST['USER_LOGIN'])){
        $login = 'Логин должен быть не менее 3 символов';
    }
    if (empty($_REQUEST['USER_EMAIL'])){
        $email = 'Поле обязательно для заполнения';
    }
    if (empty($_REQUEST['USER_PASSWORD'])){
        $password = 'Поле обязательно для заполнения';
    }

    if ($_REQUEST['USER_PASSWORD'] != $_REQUEST['USER_CONFIRM_PASSWORD']){
        $confirmPassword = 'пароли не совпадают';
    }
    $result = array();
    $secret = '6LfrdDEqAAAAAA209nAgZYIuvfziBx72AGLTzSnF';

    if (!empty($_POST['g-recaptcha-response'])) {
        $curl = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, 'secret=' . $secret . '&response=' . $_POST['g-recaptcha-response']);
        $out = curl_exec($curl);
        curl_close($curl);

        $out = json_decode($out, true);


        if ($out->success == true) {
            $errorCaptha = false;
        }
    }

    tl ($login, 'lofin');
    if ($login === true && $email === true && $password === true && $confirmPassword === true && $errorCaptha === true ){
        $user = new CUser;
        $arFields = Array(
            "NAME"              => $_REQUEST['USER_NAME'],
            "LAST_NAME"         => $_REQUEST['USER_LAST_NAME'],
            "EMAIL"             => $_REQUEST['USER_EMAIL'],
            "LOGIN"             => $_REQUEST['USER_LOGIN'],
            "LID"               => "ru",
            "ACTIVE"            => "Y",
            "GROUP_ID"          => array(3,4,6),
            "PASSWORD"          => $_REQUEST['USER_PASSWORD'],
            "CONFIRM_PASSWORD"  => $_REQUEST['USER_CONFIRM_PASSWORD'],
        );
        $ID = $user->Add($arFields);
        if (intval($ID) > 0)
            $result['success'] =  1;
        else
            $result['error'] =  1;
            $result['message'] =  $user->LAST_ERROR;

    }else{
        $result = [
            'error' => 1,
            'login' => $login,
            'email' => $email,
            'password' => $password,
            'confirmPassword' => $confirmPassword,
            'Captha' => $errorCaptha,
        ];
    }
    tl ($result, '$result');
    echo json_encode($result);



}
if ($_REQUEST['method'] == 'auth') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $authResult = $USER->Login($login, $password, 'Y');
    if ($authResult === true) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $authResult['MESSAGE']]);
    }
}
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_after.php');
?>
<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
$arResult['funcGetInputHtml'] = function ($question, $arrVALUES, $isFormErrors) {
    // ID поля формы
    $id = $question['STRUCTURE'][0]['ID'];
    // тип поля формы
    $type = $question['STRUCTURE'][0]['FIELD_TYPE'];
    // имя поля формы
    $name = "form_{$type}_{$id}";
    // значение введенное пользователем
    $value = isset($arrVALUES[$name]) ? 'value="' . htmlentities($arrVALUES[$name]) . '"' : '';
    // проверка на обязательное поле
    $required = $question['REQUIRED'] === 'Y' ? 'required' : '';
    // параметры из админки
    $parameters = $question['STRUCTURE'][0]['FIELD_PARAM'];
    // плейсхолдер поля формы
    $placeholder = $question['CAPTION'] ? 'placeholder=' . '"' . $question['CAPTION'] . '"' : "";
    // если поле обязательное, значение value введенное пользователем пустое, при отправке форма вернула ошибку
    if ($question['REQUIRED'] == 'Y' && empty($arrVALUES[$name]) && $isFormErrors == 'Y') {
        // добавляем класс для подсветки input
        $danger = true;
    }
    switch ($danger) {
        // если импут имеет ошибку
        case 'true':
            $input = "<input type=\"{$type}\" class='form-control' name=\"{$name}\" {$value} {$placeholder} {$parameters} style=\"border-color: red;\" > ";
            break;
        // если импут без ошибок
        default:
            $input = "<input type=\"{$type}\" class='form-control' name=\"{$name}\" {$value} {$placeholder} {$parameters} >";
            break;
    }
    return $input;
};
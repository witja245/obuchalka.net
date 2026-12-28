<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Контактная информация');
if (SITE_TEMPLATE_ID === 'obuchalkaModern') {
    $APPLICATION->SetTitle('Обсудить разработку на Битрикс');
    $APPLICATION->SetPageProperty('title', 'Обсудить разработку на 1С-Битрикс или Битрикс24 | obuchalka.net');
    $APPLICATION->SetPageProperty('description', 'Обсудить модуль, интеграцию или доработку на 1С-Битрикс и Битрикс24 с веб-разработчиком Виктором.');
    require dirname(__DIR__) . '/local/templates/obuchalkaModern/pages/contacts.php';
} elseif (SITE_TEMPLATE_ID === 'obuchalkaNew') {
    $APPLICATION->SetTitle('Обсудить задачу');
    require dirname(__DIR__) . '/local/templates/obuchalkaNew/pages/contacts.php';
} else {
    $APPLICATION->IncludeComponent(
        'bitrix:main.feedback',
        'feedback',
        [
            'EMAIL_TO' => 'witja245@yandex.ru',
            'EVENT_MESSAGE_ID' => [7],
            'OK_TEXT' => 'Спасибо, ваше сообщение принято.',
            'REQUIRED_FIELDS' => ['NAME', 'EMAIL'],
            'USE_CAPTCHA' => 'N',
            'COMPONENT_TEMPLATE' => 'feedback',
        ],
        false
    );
}
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>

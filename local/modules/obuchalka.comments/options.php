<?php

use \Bitrix\Main\Localization\Loc,
    \Bitrix\Main\Loader,
    \Bitrix\Main\Context,
    \Bitrix\Iblock\IblockTable;

use Obuchalka\Comments\Main as CObuchalkaMain;

Loc::loadMessages(__FILE__);
Loc::loadMessages($_SERVER["DOCUMENT_ROOT"] . BX_ROOT . "/modules/main/options.php");

global $USER, $APPLICATION;

$moduleId = basename(__DIR__);
Loader::includeModule($moduleId);


/**
 * Массив полей для вывода в первой вкладке
 */
$quickOptionsDefault = [
    "Настройка google reCAPTCHA v2",
    [
        CObuchalkaMain::RECAPTCHA_PUBLIC_KEY,
        "Публичный ключ google reCAPTCHA v2",
        '',
        [
            'text',
            30
        ]
    ],
    [
        CObuchalkaMain::RECAPTCHA_SECRET_KEY,
        "Секртеный ключ google reCAPTCHA v2",
        '',
        [
            'password',
            30
        ]
    ],

];

/**
 * Массив полей для вывода во второй вкладке
 */


/**
 * Вкладки
 */
$tabs = [
    [
        "DIV" => 'default',
        "TAB" =>  "Настройка google reCAPTCHA v2",
        "ICON" => "",
        "TITLE" => "Настройка google reCAPTCHA v2",
        "OPTIONS" => $quickOptionsDefault,
    ],
];


/**
 * Обработка сохранения данных
 */

$request = Context::getCurrent()->getRequest();

// проверяем текущий POST запрос и сохраняем выбранные пользователем настройки
if ($request->isPost() && check_bitrix_sessid()) {
    /**
     * Публичный ключ
     */
    COption::SetOptionString($moduleId, CObuchalkaMain::RECAPTCHA_PUBLIC_KEY, $request->get(CObuchalkaMain::RECAPTCHA_PUBLIC_KEY));


    /**
     * Секретный ключ
     */
    if (!empty($request->get(CObuchalkaMain::RECAPTCHA_SECRET_KEY)))
        COption::SetOptionString($moduleId, CObuchalkaMain::RECAPTCHA_SECRET_KEY, $request->get(CObuchalkaMain::RECAPTCHA_SECRET_KEY));
    /**
     * Сброс пароля: если пришло с формы "Удалить", то сбрасываем
     */
    if ($request->get(CObuchalkaMain::RECAPTCHA_SECRET_KEY . '_delete') == 'Y')
        COption::SetOptionString($moduleId, CObuchalkaMain::RECAPTCHA_SECRET_KEY, '');

}


/**
 * Табы
 */
$tabControl = new CAdminTabControl(
    "tabControl",
    $tabs
);
// отображаем заголовки закладок
$tabControl->Begin();
?>
    <form action="<?php echo($APPLICATION->GetCurPage()); ?>?mid=<?php echo($moduleId); ?>&lang=<?php echo(LANG); ?>"
          method="post">
        <?php foreach ($tabs as $aTab) {

            if ($aTab["OPTIONS"]) {
                // завершает предыдущую закладку, если она есть, начинает следующую
                $tabControl->BeginNextTab();
                // отрисовываем форму из массива
                __AdmSettingsDrawList($moduleId, $aTab["OPTIONS"]);
            }
        }
        // завершает предыдущую закладку, если она есть, начинает следующую
        $tabControl->BeginNextTab();

        // подключаем кнопки отправки формы
        $tabControl->Buttons();
        // выводим скрытый input с идентификатором сессии
        echo(bitrix_sessid_post());
        // выводим стандартные кнопки отправки формы
        ?>
        <input class="adm-btn-save" type="submit" name="Update" value="Применить"/>
        <input type="submit" name="default" value="По умолчанию"/>
    </form>
<?php
// обозначаем конец отрисовки формы
$tabControl->End();
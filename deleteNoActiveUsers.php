<?
// Скрипт предназначен только для запуска по cron из командной строки
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$_SERVER["DOCUMENT_ROOT"] = "/home/users/witja245_bx2/site"; // или можно еще так: realpath(dirname(__FILE__)."/../..");
$DOCUMENT_ROOT = $_SERVER["DOCUMENT_ROOT"];

define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
set_time_limit(0);
$filter = Array
(
  "ACTIVE"              => "N"
);
$rsUsers = CUser::GetList(($by="ID"), ($order="desc"), $filter); // выбираем пользователей
while($arUser = $rsUsers->Fetch()){
    $result[]=$arUser;
};
$date_new = date('d.m.y h:i:s');

foreach($result as $user){
    $data_register = $user['DATE_REGISTER'];
    
    $seconds = abs(strtotime($date_new) - strtotime($data_register));
    $count_day = round($seconds / 86400, 1); // 6
    if($count_day >= 1){
       $id = CUser::Delete($user['ID']);
       if($id == 1){
             echo "Пользователи не активные и не подтвердившие свой email в течение одного дня были успешно удалены<br/>";
       }
     
    }
}

?>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_after.php"); ?>
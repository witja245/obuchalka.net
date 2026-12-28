<?php
use Bitrix\Main\Diag;


function debug($ar, $file_name = 'debug.log')
{
    $info = debug_backtrace();
    $file = $info[0]['file'];
    $line = $info[0]['line'];
    if (isset($info[1]['function'])) {
        //Отображение функции с которой был вызов
        $function = "FUNC: " . $info[1]['function'] . "()";
    }

    if (!empty($file) && !empty($line)) {
        $f = fopen($_SERVER['DOCUMENT_ROOT'] . "/upload/" . $file_name, "a");
        //if($utf_8!==false)	fwrite($f,'<meta http-equiv="Content-Type" content="text/html; charset='.$utf_8.'" />\n');
        fwrite($f, date("d.m.Y H:i:s") . "\n");
        /*      fwrite($f,"FILE: ".$file."\n");
                fwrite($f,"LINE: ".$line."\n");
                fwrite($f,$function."\n");*/
        if (is_bool($ar) === true) {
            fwrite($f, "bool(" . var_export($ar, true) . ")\n\n");
        } else {
            fwrite($f, print_r($ar, true) . "\n\n");
        }
        fclose($f);
    } else {
        die("debug: не указан файл или строка");
    }
}

/**
 * Функция вывода массива
 * @param $array
 * @return bool
 */
function p($arr)
{
    echo "<pre>";
    print_r($arr);
    echo "</pre>";
}

/**
 * функция записи в лог
 * @param $loginfo
 * @param $file
 * @return void
 */
function tl($loginfo, $file = "main",){
    file_put_contents($_SERVER['DOCUMENT_ROOT'].'/log/'.$file.'.txt', print_r($loginfo, true));
}

/**
 * Склонение существительных после числительных.
 *
 * @param string $value Значение
 * @param array $words Массив вариантов, например: array('товар', 'товара', 'товаров')
 * @param bool $show Включает значение $value в результирующею строку
 * @return string
 */
function num_word($value, $words, $show = true)
{
    $num = $value % 100;
    if ($num > 19) {
        $num = $num % 10;
    }

    $out = ($show) ?  $value . ' ' : '';
    switch ($num) {
        case 1:  $out .= $words[0]; break;
        case 2:
        case 3:
        case 4:  $out .= $words[1]; break;
        default: $out .= $words[2]; break;
    }

    return $out;
}

function showDate( $date ) // $date --> время в формате Unix time
{
    $stf = 0;
    $cur_time = time();
    $diff = $cur_time - $date;

    $seconds = array( 'секунда', 'секунды', 'секунд' );
    $minutes = array( 'минута', 'минуты', 'минут' );
    $hours = array( 'час', 'часа', 'часов' );
    $days = array( 'день', 'дня', 'дней' );
    $weeks = array( 'неделя', 'недели', 'недель' );
    $months = array( 'месяц', 'месяца', 'месяцев' );
    $years = array( 'год', 'года', 'лет' );
    $decades = array( 'десятилетие', 'десятилетия', 'десятилетий' );

    $phrase = array( $seconds, $minutes, $hours, $days, $weeks, $months, $years, $decades );
    $length = array( 1, 60, 3600, 86400, 604800, 2630880, 31570560, 315705600 );

    for ( $i = sizeof( $length ) - 1; ( $i >= 0 ) && ( ( $no = $diff / $length[ $i ] ) <= 1 ); $i -- ) {
        ;
    }
    if ( $i < 0 ) {
        $i = 0;
    }
    $_time = $cur_time - ( $diff % $length[ $i ] );
    $no = floor( $no );
    $value = sprintf( "%d %s ", $no, getPhrase( $no, $phrase[ $i ] ) );

    if ( ( $stf == 1 ) && ( $i >= 1 ) && ( ( $cur_time - $_time ) > 0 ) ) {
        $value .= time_ago( $_time );
    }

    return $value . ' назад';
}

function getPhrase($number, $titles ) {
    $cases = array( 2, 0, 1, 1, 1, 2 );

    return $titles[ ( $number % 100 > 4 && $number % 100 < 20 ) ? 2 : $cases[ min( $number % 10, 5 ) ] ];
}

/**
 * Функция для определения IP-адреса клиента:
 * @return mixed|string
 */
function get_ip()
{
    $value = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $value = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $value = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        $value = $_SERVER['REMOTE_ADDR'];
    }

    return $value;
}

/**
 * функция получения содержимого между двумя тегами в строке
 * @param $tags
 * @param $string
 * @return string
 */
function pull_text($tags, $string){
    if (preg_match_all('|<'.$tags.'>(.+)</'.$tags.'>|isU', $string, $result)) {
        return $result['0']['0'];
    }else{
        return  '';
    }

}

/**
 * функция удаления тегов с содержимым из строки
 * @param $tags
 * @param $string
 * @return array|string|string[]|null
 */
function remove_tags_content($tags, $string){
    $result = preg_replace('/<'.$tags.'[^>]*>([\s\S]*?)<\/'.$tags.'[^>]*>/', '', $string);

    return $result;
}

/**
 * все скобки, кавычки и тому подобные знаки преобразовать в спецсимволы
 * @param $text
 * @return array|false|mixed|string|string[]
 */
function get_hand_text($text){

    if($text){

        preg_match_all("/<pre rel=\".+?\"><code>(.+?)<\/code><\/pre>/s", $text, $match);
        if($match[1]){

            foreach($match[1] as $val){

                $text = str_replace($val, htmlspecialchars(trim($val), ENT_QUOTES), $text);
            }
        }

        return $text;
    }

    return false;
}

/**
 * Разбирает массив ввиде дерева
 * @param $arItems
 * @param $section_id
 * @param $element_id
 * @return array|mixed
 */
function getTree($dataset) {
    $tree = array();

    foreach ($dataset as $id => &$node) {
        //Если нет вложений
        if (!$node['IBLOCK_SECTION_ID']){
            $tree[$id] = &$node;
        }else{
            //Если есть потомки то перебераем массив
            $dataset[$node['IBLOCK_SECTION_ID']]['childs'][$id] = &$node;
        }
    }
    return $tree;
}

/**
 * Обрезает строку до определённого количества символов
 * @param $input
 * @param $length
 * @param $ellipses
 * @param $strip_html
 * @return mixed|string
 */
function limitStrlen($input, $length, $ellipses = true, $strip_html = true) {
    if ($strip_html) {
        $input = strip_tags($input);
    }

    if (strlen($input) <= $length) {
        return $input;
    }

    $last_space = strrpos(substr($input, 0, $length), ' ');

    if($last_space !== false) {
        $trimmed_text = substr($input, 0, $last_space);
    } else {
        $trimmed_text = substr($input, 0, $length);
    }

    if ($ellipses) {
        $trimmed_text .= '...';
    }

    return $trimmed_text;
}

/**
 * вывести число если больше 1000 то сокращённо
 * @param $number
 * @param $precision
 * @return mixed|string
 */
function shortNumber($number) {

    if ($number >= 1000000000) {
        return round($number / 1000000000, 1) . ' млрд';
    } elseif ($number >= 1000000) {
        return round($number / 1000000, 1) . ' млн';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . ' тыс';
    }
    return $number;
}

/**
 * ID инфоблока по типу и символьному коду напрямую из БД.
 * Нужен, т.к. CIBlock::GetList кеширует список и не видит инфоблоки,
 * созданные из CLI-миграций (до сброса кеша через админку).
 */
function obuchalka_get_iblock_id($type, $code)
{
    global $DB;
    if (!is_object($DB)) {
        return 0;
    }
    $type = $DB->ForSql((string)$type);
    $code = $DB->ForSql((string)$code);
    $res = $DB->Query("SELECT ID FROM b_iblock WHERE IBLOCK_TYPE_ID='" . $type . "' AND CODE='" . $code . "'");
    $row = $res ? $res->Fetch() : false;
    return $row ? (int)$row['ID'] : 0;
}
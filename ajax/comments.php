<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use HighloadBlock\HighloadClass;

$secret = secret_key;
if (isset($_POST["captcha"])){
    $response = $_POST["captcha"];

    file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/log/logupd' . time() . '.log', print_r($response, true));

    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$response}");
    $captcha_success = json_decode($verify);
    if ($captcha_success->success == false) {
        echo 'Пользователь не прошел вирфикацию';
    } else if ($captcha_success->success == true) {
        if ($_REQUEST['method'] == 'add') {
            $arFields = [];
            if (!empty($_REQUEST['user_id'])) {
                $arFields['UF_AUTHOR_ID'] = $_REQUEST['user_id'];
            }
            $text = $_REQUEST['message'];

            $quote = pull_text('quote', $text);
            $message_quote = $message = remove_tags_content('comments',$quote);

            $commentId = pull_text('comments', $quote);

            $message_comments = remove_tags_content('quote',$text);

            $comments = '<a href="comment-'.$commentId.'" class="quote_comments">'.$message_quote.'</a><p>'.$message_comments.'</p>';


            $arFields = array(
                "UF_POST_MESSAGE" => $comments,
                "UF_AUTHOR_NAME" => $_REQUEST['name'],
                "UF_POST_ID" => $_REQUEST['POST_ID'],
                "UF_POST_DATE" => date('d.m.Y H:i:s'),
                "UF_AUTHOR_IP" => $_REQUEST['IP_CLIENTS']

            );
            $res = HighloadClass::addHighload(CommentsDef::$comments, $arFields);
        }
        echo 'Пользователь прошел вирфикацию';
    }
}else{

    if ($_REQUEST['method'] == 'add') {
        $arFields = [];
        if (!empty($_REQUEST['user_id'])) {
            $arFields['UF_AUTHOR_ID'] = $_REQUEST['user_id'];
        }
        $text = $_REQUEST['message'];
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/log/$text' . time() . '.log', print_r($text, true));
        $quote = pull_text('quote', $text);
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/log/$quote' . time() . '.log', print_r($quote, true));
        $message_quote = $message = remove_tags_content('comments', $quote);

        $commentId = pull_text('comments', $quote);

        $message_comments = remove_tags_content('quote', $text);
        if (!empty($quote)){
            $comments = '<a href="comment-'.$commentId.'" class="quote_comments">'.$message_quote.'</a><p>'.$message_comments.'</p>';
        }else{
            $comments = $_REQUEST['message'];
        }



        $arFields = array(
            "UF_POST_MESSAGE" => $comments,
            "UF_AUTHOR_NAME" => $_REQUEST['name'],
            "UF_POST_ID" => $_REQUEST['postId'],
            "UF_POST_DATE" => date('d.m.Y H:i:s'),
            "UF_AUTHOR_IP" => $_REQUEST['IP_CLIENTS']

        );

        $res = HighloadClass::addHighload(CommentsDef::$comments, $arFields);

        echo  $res;
    }
}

?>

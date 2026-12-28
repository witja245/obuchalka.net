<? define("NEED_AUTH", true);
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Вход на сайт");
?>

    <script>
        <?if (isset($_REQUEST["backurl"]) && strlen($_REQUEST["backurl"]) > 0 && preg_match('#^/\w#', $_REQUEST["backurl"])):?>
        document.location.href = "<?=CUtil::JSEscape($_REQUEST["backurl"])?>";
        <?endif?>
    </script>
<?
if (is_string($_REQUEST["backurl"]) && strpos($_REQUEST["backurl"], SITE_DIR) === 0) {
    LocalRedirect($_REQUEST["backurl"]);
}
?>
    <section class="shock-section has-holder pt-0 pb-6">
        <div class="container  max-w-50 text-center">
            <div class="alert alert-success" role="alert">
                <p class="notetext">Вы зарегистрированы и успешно авторизовались.</p>
                <p><a class="link black primary-hover" href="/">Вернуться на главную страницу</a></p>
            </div>
        </div>
    </section>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
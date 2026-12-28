<?php
define('NEED_AUTH', true);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Вход на сайт');
?>
<script>
    <?php if (isset($_REQUEST['backurl']) && strlen($_REQUEST['backurl']) > 0 && preg_match('#^/\w#', $_REQUEST['backurl'])): ?>
    document.location.href = "<?= CUtil::JSEscape($_REQUEST['backurl']) ?>";
    <?php endif ?>
</script>
<?php
if (is_string($_REQUEST['backurl']) && strpos($_REQUEST['backurl'], SITE_DIR) === 0) {
    LocalRedirect($_REQUEST['backurl']);
}
?>

<main class="bg-grey pt-80 pb-50">
    <div class="container  max-w-50 text-center">
        <div class="alert alert-success" role="alert">
            <p class="notetext">Вы зарегистрированы и успешно авторизовались.</p>
            <p><a class="link black primary-hover" href="/">Вернуться на главную страницу</a></p>
        </div>
    </div>
</main>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>

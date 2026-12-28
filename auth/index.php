<?php
define('NEED_AUTH', true);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Вход на сайт');

$isModernTemplate = defined('SITE_TEMPLATE_ID') && SITE_TEMPLATE_ID === 'obuchalkaModern';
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

<?php if ($isModernTemplate): ?>
    <section class="ob-page-hero ob-page-hero--dark">
        <div class="ob-container">
            <div class="ob-page-hero__frame">
                <ol class="ob-breadcrumbs">
                    <li><a href="/">Главная</a></li>
                    <li aria-current="page">Вход в аккаунт</li>
                </ol>
                <p class="ob-kicker ob-kicker--lime">Готово</p>
                <h1 class="ob-page-title">Вы в аккаунте<span>.</span></h1>
                <p class="ob-page-hero__lead">Авторизация прошла успешно. Теперь доступны личный кабинет, комментарии и другие разделы сайта.</p>
            </div>
        </div>
    </section>

    <section class="ob-section ob-auth ob-auth--success">
        <div class="ob-container">
            <div class="ob-contact-form ob-auth__form ob-auth__success">
                <p class="ob-kicker ob-kicker--lime">Личный кабинет</p>
                <h2 class="ob-auth__title">Добро пожаловать!</h2>
                <div class="ob-form-success" role="status">Вы зарегистрированы и успешно авторизовались.</div>
                <a class="ob-button ob-auth__submit" href="/personal/">Перейти в личный кабинет</a>
                <div class="ob-auth__alt"><a href="/">Вернуться на главную страницу</a></div>
            </div>
        </div>
    </section>
<?php else: ?>
    <main class="bg-grey pt-80 pb-50">
        <div class="container  max-w-50 text-center">
            <div class="alert alert-success" role="alert">
                <p class="notetext">Вы зарегистрированы и успешно авторизовались.</p>
                <p><a class="link black primary-hover" href="/">Вернуться на главную страницу</a></p>
            </div>
        </div>
    </main>
<?php endif; ?>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>

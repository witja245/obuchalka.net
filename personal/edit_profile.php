<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Редактирование профиля');
?>
<section class="ob-page-hero ob-page-hero--dark">
    <div class="ob-container">
        <div class="ob-page-hero__frame">
            <ol class="ob-breadcrumbs">
                <li><a href="/">Главная</a></li>
                <li><a href="/personal/">Личный кабинет</a></li>
                <li aria-current="page">Редактирование профиля</li>
            </ol>
            <p class="ob-kicker ob-kicker--lime">Настройки аккаунта</p>
            <h1 class="ob-page-title">Редактирование<br>профиля<span>.</span></h1>
            <p class="ob-page-hero__lead">Обновите личные данные, контакты и пароль. Изменения сохраняются сразу после отправки формы.</p>
        </div>
    </div>
</section>

<section class="ob-section ob-profile-edit-section">
    <div class="ob-container">
        <div class="ob-profile-edit">
            <div class="ob-profile-edit__head">
                <p class="ob-kicker">Профиль</p>
                <h2>Данные аккаунта</h2>
                <p>Раскройте нужный раздел, чтобы изменить поля. Пароль можно оставить пустым, если менять его не нужно.</p>
            </div>

            <?php $APPLICATION->IncludeComponent(
                'bitrix:main.profile',
                '.default',
                [
                    'CHECK_RIGHTS' => 'Y',
                    'SEND_INFO' => 'Y',
                    'SET_TITLE' => 'Y',
                    'USER_PROPERTY' => [],
                    'USER_PROPERTY_NAME' => '',
                    'COMPONENT_TEMPLATE' => '.default',
                ],
                false
            ); ?>

            <div class="ob-profile-edit__back">
                <a class="ob-text-link" href="/personal/">← Вернуться в личный кабинет</a>
            </div>
        </div>
    </div>
</section>

<?php require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>

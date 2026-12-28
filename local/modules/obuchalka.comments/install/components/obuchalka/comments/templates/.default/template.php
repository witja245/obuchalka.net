<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
global $DB;
global $USER;
use Obuchalka\Comments\Main;
// Подключаем скрипт reCAPTCHA только для неавторизованных пользователей
if (!$USER->IsAuthorized()) {
    \Bitrix\Main\Page\Asset::getInstance()->addJs('https://www.google.com/recaptcha/api.js');
}
$publick_key = Main::get_recaptcha_public_key();
?>

<div class="comments-area">
    <div class="widget-header-2 position-relative mb-30">
        <h5 class="mt-5 mb-30">Комментрии</h5>
    </div>
    <?php if (count($arResult['ITEMS']) > 0) { ?>
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <div class="comment-list wow fadeIn animated">
                <div class="single-comment justify-content-between d-flex">
                    <div class="user justify-content-between d-flex">
                        <div class="thumb">
                            <?php if (!empty($item['AUTHOR_PHOTO'])) { ?>
                                <img src="<?= CFile::GetPath($item['AUTHOR_PHOTO']) ?>">
                            <?php } else { ?>
                                <img src="<?php echo $this->getComponent()->getPath() ?>/templates/.default/img/no_avatar.jpg"
                                     alt="">
                            <?php } ?>

                        </div>
                        <div class="desc">
                            <p class="comment">
                                <?= $item['MESSAGE'] ?>
                            </p>
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center">
                                    <h5>
                                        <?php if (!empty($item['AUTHOR_ID'])) { ?>
                                            <?= $item['AUTHOR_LAST_NAME'] ?> <?= $item['AUTHOR_NAME'] ?> <?= $item['AUTHOR_SECOND_NAME'] ?>
                                        <?php } else { ?>
                                            <?= $item['AUTHOR'] ?>
                                        <?php } ?>
                                    </h5>
                                    <p class="date"><?= FormatDate("x", MakeTimeStamp($item['CREATED_DATE'])) ?></p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php } else { ?>
        <code>Комементариев нет, будьте первыми....</code>
    <?php } ?>
</div>
<!--comment form-->
<div class="comment-form wow fadeIn animated">
    <div class="widget-header-2 position-relative mb-30">
        <h5 class="mt-5 mb-30">Оставить комментарий</h5>
    </div>
    <?php if ($arResult['SEND_SUCCESS_COMMENTS']):?>
        <div class="alert alert-success" role="alert">
            <?=$arResult['SEND_SUCCESS_COMMENTS']?>
        </div>
    <?php endif;?>
    <?php if ($arResult['SEND_ERRORS_COMMENTS']):?>
        <div class="alert alert-danger" role="alert">
            <?=$arResult['SEND_ERRORS_COMMENTS']?>
        </div>
    <?php endif;?>
    <form class="form-contact comment_form needs-validation" action="#" id="commentForm" method="post" novalidate>
        <input type="hidden" name="ELEMENT_ID" value="<?=$arParams['ELEMENT_ID'];?>">
        <div class="row">
            <?php if (!$USER->IsAuthorized()): ?>
                <div class="col-sm-6">
                    <div class="form-group">
                        <input class="form-control" name="AUTHOR" id="AUTHOR" type="text" placeholder="Имя" required>
                        <div class="invalid-feedback">
                            Пожалуйста, введите ваше Имя.
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <input class="form-control" name="EMAIL" id="email" type="email" placeholder="Email" required>
                        <div class="invalid-feedback">
                            Пожалуйста, введите ваш Email.
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <input type="hidden" name="AUTHOR_ID" value="<?=$USER->GetID();?>">
            <?php endif;?>

            <div class="col-12">
                <div class="form-group">
                    <textarea class="form-control w-100" name="MESSAGE" id="comment" cols="30" rows="9"
                              placeholder="Написать комментарий" required></textarea>
                    <div class="invalid-feedback">
                        Пожалуйста, напишите комментарий.
                    </div>

                </div>
            </div>

            <?php if (!$USER->IsAuthorized()): ?>
                <div class="col-12">
                    <div class="form-group">
                        <div class="g-recaptcha"
                             data-sitekey="<?=$publick_key?>"
                             data-callback="onRecaptchaSuccess"></div>
                        <!-- Скрытое поле нужно, чтобы HTML5-валидация needs-validation блокировала отправку без капчи -->
                        <textarea name="g-recaptcha-response-check" id="g-recaptcha-response-check"
                                  style="display:none;" required></textarea>
                        <div class="invalid-feedback">
                            Пожалуйста, подтвердите, что вы не робот.
                        </div>
                    </div>
                </div>
            <?php endif;?>

        </div>
        <div class="form-group">
            <button id="message" type="submit" class="btn button button-contactForm">Оставить комментарий</button>

        </div>
    </form>
</div>

<script>
    // Callback, вызываемый Google после успешного прохождения капчи
    function onRecaptchaSuccess(token) {
        const hiddenField = document.getElementById('g-recaptcha-response-check');
        if (hiddenField) {
            hiddenField.value = token;
        }
    }

    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (() => {
        'use strict'

        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                // На случай если callback не сработал (например, старая версия виджета) — берём ответ напрямую
                const hiddenField = form.querySelector('#g-recaptcha-response-check');
                if (hiddenField && typeof grecaptcha !== 'undefined' && grecaptcha.getResponse) {
                    const response = grecaptcha.getResponse();
                    if (response) {
                        hiddenField.value = response;
                    }
                }

                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
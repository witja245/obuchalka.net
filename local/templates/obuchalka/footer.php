<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
    die();

use Bitrix\Main\Page\Asset;
use tags\TagsClass;

$arSelect = array();
$arfilter = array("MODULE_ID" => "iblock");
$arOrder = array("CNT" => "DESC");
$limit = 10;

$tags = TagsClass::getListTags($arSelect, $arfilter, $arOrder, $limit);
?>
</main>
<!-- Scroll to Top -->
<div class="side-widget to-right invert-color mix-blend-difference">
    <div class="item align-v-bottom">
        <a href="#" class="link hover-up">
          <span class="widget float-icon">
            <i class="fa-solid fa-arrow-up-long icon"></i>
          </span>
        </a>
    </div>
</div>
<!-- Footer -->
<footer id="footer" class="shock-footer scheme-2 primary">
    <div class="footer-content focus-trigger">
        <div class="container">
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="footer-item">
                        <!-- Brand -->
                        <a href="/" class="footer-brand">
                            <!-- <div class="site-title">Site Title</div> -->
                            <img src="<?= DEFAULT_TEMPLATE_MAIN_PATH ?>/assets/images/logo.png" alt="obuchalka.net"
                                 class="logo"/>
                            <span class="logo-after-text">OBUCHALKA</span>
                        </a>
                        <!-- Text -->
                        <div class="footer-text">
                            <p>Дневник web-разработчика.</p>
                            <p>Заметки программиста, мысли и полезные ссылки.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <?php $APPLICATION->IncludeComponent("bitrix:menu", "menu_bottom", array(
                        "ALLOW_MULTI_SELECT" => "N",    // Разрешить несколько активных пунктов одновременно
                        "CHILD_MENU_TYPE" => "bottom",    // Тип меню для остальных уровней
                        "DELAY" => "N",    // Откладывать выполнение шаблона меню
                        "MAX_LEVEL" => "1",    // Уровень вложенности меню
                        "MENU_CACHE_GET_VARS" => "",    // Значимые переменные запроса
                        "MENU_CACHE_TIME" => "3600",    // Время кеширования (сек.)
                        "MENU_CACHE_TYPE" => "N",    // Тип кеширования
                        "MENU_CACHE_USE_GROUPS" => "Y",    // Учитывать права доступа
                        "ROOT_MENU_TYPE" => "bottom",    // Тип меню для первого уровня
                        "USE_EXT" => "Y",    // Подключать файлы с именами вида .тип_меню.menu_ext.php
                        "COMPONENT_TEMPLATE" => "horizontal_multilevel"
                    ),
                        false
                    ); ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <noindex>
                        <div class="footer-item">
                            <h6 class="title">Популярные теги</h6>
                            <div class="tag-cloud"><?php
                                foreach ($tags as $key => $tag) { ?>
                                    <a class="link" href="/search/index.php?tags=<?= $tag["NAME"] ?>" rel="nofollow">
                                        <span class="badge outline gray-50 primary-hover">
                                            <span class="badge-text gray white-hover">  <?= $tag["NAME"] ?></span>
                                         </span>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    </noindex>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="footer-item">
                        <h6 class="title">Подписка</h6>
                        <!-- Text -->
                        <div class="footer-text">
                            <p>Подпишитесь на нашу рассылку и будьте в курсе новых заметок.</p>
                            <p>Отправляя эту форму, вы соглашаетесь с <a href="#" class="link gray primary-hover"><u>условиями
                                        использования</u>.</a></p>
                        </div>
                        <!-- Form -->
                        <div class="form-area scheme-1">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                array(
                                    "AREA_FILE_SHOW" => "file",
                                    "AREA_FILE_SUFFIX" => "inc",
                                    "EDIT_TEMPLATE" => "",
                                    "PATH" => "/include/subscribe/index.php"
                                )
                            ); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-bar">
        <div class="text">© 2021 - Все права защищены. <a href="https://obuchalka.net"
                                                          class="link gray primary-hover"><u>obuchalka.net</u></a>.
        </div>
    </div>
</footer>

<!----------------- Modal   ---------------------->
<!----- modal auth ---------->
<div id="modal-1" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog max-w-20">
        <div class="modal-content shadow rounded-3">

            <form id="auth" class="form-fields needs-validation" novalidate="novalidate" name="system_auth_form6zOYVN"
                  method="post" target="_top" action="/?login=yes">
                <input type="hidden" name="backurl" value="/">
                <div class="modal-header pb-0">
                    <i class="fa-solid fa-xmark close-button black primary-hover" data-bs-dismiss="modal"
                       aria-label="Close"></i>
                    <!-- Intro -->
                    <div class="basic-intro">
                        <h2 class="title text-style-7 text-center black">Авторизация</h2>
                        <hr class="gray-25">
                    </div>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="form-area mb-35 scheme-1 primary">
                        <input type="hidden" name="AUTH_FORM" value="Y">
                        <input type="hidden" name="TYPE" value="AUTH">
                        <div class="form-row row">
                            <div class="form-col form-floating col-12">
                                <input type="text" name="USER_LOGIN" class="form-control" id="InputFloatingText"
                                       placeholder="Text">
                                <label for="InputFloatingText" class="form-label">Логин<span style="color:red">*</span></label>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="form-col form-floating col-12">
                                <input type="password" name="USER_PASSWORD" class="form-control" id="InputFloatingText"
                                       placeholder="Text">
                                <label for="InputFloatingText" class="form-label">Пароль<span style="color:red">*</span></label>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="form-col form-floating col-12">
                                <div class="form-check">
                                    <input id="InputExampleCheckbox" class="form-check-input" type="checkbox">
                                    <label class="form-label form-check-label" for="InputExampleCheckbox">
                                        Запомнить меня на этом компьютере </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="form-col form-floating col-12">
                                <a href="/auth/?forgot_password=yes&backurl=%2F" class="button simple">
                                    <span class="button-text black primary-hover">Забыли свой пароль?</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <div class="button-wrapper">

                        <!-- Button -->
                        <a href="" class="button simple" data-bs-target="#registration" data-bs-toggle="modal">
                            <span class="button-text black primary-hover">Регистрация</span>
                        </a>
                        <!-- Button -->

                        <button type="submit" class="button shadow rounded-3 black primary-hover">
                            <span class="button-text white white-hover">Войти</span>
                            <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!----- modal registration ---------->
<!-- Modal 1 -->
<div id="registration" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog max-w-20">
        <div class="modal-content shadow rounded-3">

            <form id="registr" class="form-fields needs-validation" novalidate="novalidate"
                  method="post">
                <input type="hidden" name="method" value="register">
                <div class="modal-header pb-0">
                    <i class="fa-solid fa-xmark close-button black primary-hover" data-bs-dismiss="modal"
                       aria-label="Close"></i>
                    <!-- Intro -->
                    <div class="basic-intro">
                        <h2 class="title text-style-7 text-center black">Регистрация</h2>
                        <hr class="gray-25">
                        <!-- элемент для вывода ошибок -->
                        <div class="text-danger" id="recaptchaError"></div>
                    </div>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="form-area mb-35 scheme-1 primary">
                        <div class="form-row row">
                            <div class="form-col form-floating col-12">
                                <input type="text" name="USER_NAME" class="form-control" id="USER_NAME"
                                       placeholder="Имя">
                                <label for="USER_NAME" class="form-label">Имя</label>
                            </div>
                        </div>
                        <div class="form-area mb-35 scheme-1 primary">
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <input type="text" name="USER_LAST_NAME" class="form-control"
                                           id="USER_LAST_NAME"
                                           placeholder="Фамилия">
                                    <label for="USER_LAST_NAME" class="form-label">Фамилия</label>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <input type="text" name="USER_LOGIN" class="form-control" id="USER_LOGIN"
                                           placeholder="Логин (мин. 3 символа)" required="required">
                                    <label for="USER_LOGIN" class="form-label">Логин (мин. 3 символа)<span
                                                style="color:red">*</span></label>
                                    <div class="text-danger" id="MESSAGE_USER_LOGIN"></div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <input type="email" name="USER_EMAIL" class="form-control" id="USER_EMAIL"
                                           placeholder="E-mail" required="required">
                                    <label for="USER_EMAIL" class="form-label">E-mail<span
                                                style="color:red">*</span></label>
                                    <div class="text-danger" id="MESSAGE_USER_EMAIL"></div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <input type="password" name="USER_PASSWORD" class="form-control"
                                           id="USER_PASSWORD"
                                           placeholder="Пароль" required="required">
                                    <label for="USER_PASSWORD" class="form-label">Пароль<span style="color:red">*</span></label>
                                    <div class="text-danger" id="MESSAGE_USER_PASSWORD"></div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <input type="password" name="USER_CONFIRM_PASSWORD" class="form-control"
                                           id="USER_CONFIRM_PASSWORD"
                                           placeholder="Подтверждение пароля" required="required">
                                    <label for="USER_CONFIRM_PASSWORD" class="form-label"><span
                                                style="color:red">*</span></label>
                                    <div class="text-danger" id="MESSAGE_USER_CONFIRM_PASSWORD"></div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <!-- добавление элемента div -->
                                    <div class="g-recaptcha" data-sitekey="6LfrdDEqAAAAAA4Aa1eDiC9TOIcMkraMdSVWQKWP"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="button-wrapper">

                            <!-- Button -->
                            <a href="" class="button simple" data-bs-target="#modal-1" data-bs-toggle="modal">
                                <span class="button-text black primary-hover">Авторизация</span>
                            </a>
                            <!-- Button -->

                            <button type="submit" class="button shadow rounded-3 black primary-hover">
                                <span class="button-text white white-hover">Зарегистрироваться</span>
                                <i class="fa-solid fa-arrow-right button-icon white white-hover"></i>
                            </button>
                        </div>
                    </div>
            </form>
        </div>
    </div>
</div>
<script>
    function onloadFunction() {
        if (window.smartCaptcha) {
            const container = document.getElementById('captacha_reg');

            const widgetId = window.smartCaptcha.render(container, {
                sitekey: 'ysc1_wE1LqjKUJWDYjOo2dwWHNQKdbHcivrAQlvznrplF763e1dd6',
                hl: 'ru',
            });
        }
    }
</script>
<script>
    $('#registr').on('submit', function(event) {
        event.preventDefault();
        var $form = $(this);
        var $inputs = $form.find('input, select, button, textarea');
        var serializedData = $form.serialize();

        $.ajax({
            url: '/local/templates/obuchalka/ajax/authAjax.php',
            data: serializedData,
            type: 'POST',
            dataType: 'json',
            success: function (response) {
               if (response['success'] == 1){
                   console.log(111111)
               }
                if (response['error'] == 1){
                    console.log(response)
                    if(response['login'] != true){
                        $('#USER_LOGIN').removeClass('error');
                        $('#USER_LOGIN').addClass('error');
						$('#MESSAGE_USER_LOGIN').append(response['login']);
                    }
					if(response['email'] != true){
                        $('#USER_EMAIL').removeClass('error');
                        $('#USER_EMAIL').addClass('error');
						$('#MESSAGE_USER_EMAIL').append(response['email']);
                    }
					if(response['password'] != true){
                        $('#USER_PASSWORD').removeClass('error');
                        $('#USER_PASSWORD').addClass('error');
						$('#MESSAGE_USER_PASSWORD').append(response['password']);
                    }
					if(response['confirmPassword'] != true){
                        $('#USER_CONFIRM_PASSWORD').removeClass('error');
                        $('#USER_CONFIRM_PASSWORD').addClass('error');
						$('#MESSAGE_USER_CONFIRM_PASSWORD').append(response['confirmPassword']);
                    }
					

                }
            },
            error: function () {
                // сообщаем об ошибке при выполнении Ajax-запроса
                alert('Ошибка при выполнении запроса');
            }
        });
    });
</script>

<?php
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/jquery.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/imagesloaded.pkgd.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/preloader.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/inview.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/menu-engine.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/menu-grid.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/bootstrap.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/swiper.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/anime.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/dynamic-slider.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/shuffle.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/stickybits.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/bricklayer.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/lightbox.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/typed.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/progressbar.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/map-styles.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/magnetic-effect.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/gsap.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/aos.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/lax.min.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/vendor/cursor-effect.min.js');

Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/main.js');
Asset::getInstance()->addJs(DEFAULT_TEMPLATE_MAIN_PATH . '/assets/js/prism.js');
//Asset::getInstance()->addJs(DEFAULT_PLUGIN_PATH.'/highlight/highlight.js');


?>
<noindex>
<!--    <script>-->
<!--        //инциализация плагина подсветки кода highlightjs-->
<!--        hljs.highlightAll();-->
<!--        !function (e, n) {-->
<!--            "use strict";-->
<!---->
<!--            function t(e) {-->
<!--                for (var n = e; n;) {-->
<!--                    if (n.className && n.className.indexOf("hljs-ln-code") !== -1) return !0;-->
<!--                    n = n.parentNode-->
<!--                }-->
<!--                return !1-->
<!--            }-->
<!---->
<!--            function r(e) {-->
<!--                for (var n = e; "TABLE" !== n.nodeName;) n = n.parentNode;-->
<!--                return n-->
<!--            }-->
<!---->
<!--            function o(e) {-->
<!--                for (var n = e.toString(), t = e.anchorNode; "TD" !== t.nodeName;) t = t.parentNode;-->
<!--                for (var o = e.focusNode; "TD" !== o.nodeName;) o = o.parentNode;-->
<!--                var a = parseInt(t.dataset.lineNumber), i = parseInt(o.dataset.lineNumber);-->
<!--                if (a != i) {-->
<!--                    var l = t.textContent, s = o.textContent;-->
<!--                    if (a > i) {-->
<!--                        var c = a;-->
<!--                        a = i, i = c, c = l, l = s, s = c-->
<!--                    }-->
<!--                    for (; 0 !== n.indexOf(l);) l = l.slice(1);-->
<!--                    for (; n.lastIndexOf(s) === -1;) s = s.slice(0, -1);-->
<!--                    for (var d = l, u = r(t), f = a + 1; f < i; ++f) {-->
<!--                        var h = m('.{0}[{1}="{2}"]', [b, T, f]), v = u.querySelector(h);-->
<!--                        d += "\n" + v.textContent-->
<!--                    }-->
<!--                    return d += "\n" + s-->
<!--                }-->
<!--                return n-->
<!--            }-->
<!---->
<!--            function a() {-->
<!--                var e = n.createElement("style");-->
<!--                e.type = "text/css", e.innerHTML = m(".{0}{border-collapse:collapse}.{0} td{padding:0}.{1}:before{content:attr({2})}", [N, y, T]), n.getElementsByTagName("head")[0].appendChild(e)-->
<!--            }-->
<!---->
<!--            function i(t) {-->
<!--                "interactive" === n.readyState || "complete" === n.readyState ? l(t) : e.addEventListener("DOMContentLoaded", function () {-->
<!--                    l(t)-->
<!--                })-->
<!--            }-->
<!---->
<!--            function l(t) {-->
<!--                try {-->
<!--                    var r = n.querySelectorAll("code.hljs,code.nohighlight");-->
<!--                    for (var o in r) r.hasOwnProperty(o) && s(r[o], t)-->
<!--                } catch (a) {-->
<!--                    e.console.error("LineNumbers error: ", a)-->
<!--                }-->
<!--            }-->
<!---->
<!--            function s(e, n) {-->
<!--                "object" == typeof e && g(function () {-->
<!--                    e.innerHTML = d(e, n)-->
<!--                })-->
<!--            }-->
<!---->
<!--            function c(e, n) {-->
<!--                if ("string" == typeof e) {-->
<!--                    var t = document.createElement("code");-->
<!--                    return t.innerHTML = e, d(t, n)-->
<!--                }-->
<!--            }-->
<!---->
<!--            function d(e, n) {-->
<!--                n = n || {singleLine: !1};-->
<!--                var t = n.singleLine ? 0 : 1;-->
<!--                return f(e), u(e.innerHTML, t)-->
<!--            }-->
<!---->
<!--            function u(e, n) {-->
<!--                var t = v(e);-->
<!--                if ("" === t[t.length - 1].trim() && t.pop(), t.length > n) {-->
<!--                    for (var r = "", o = 0, a = t.length; o < a; o++) r += m('<tr><td class="{0} {1}" {3}="{5}"><div class="{2}" {3}="{5}"></div></td><td class="{0} {4}" {3}="{5}">{6}</td></tr>', [L, j, y, T, b, o + 1, t[o].length > 0 ? t[o] : " "]);-->
<!--                    return m('<table class="{0}">{1}</table>', [N, r])-->
<!--                }-->
<!--                return e-->
<!--            }-->
<!---->
<!--            function f(e) {-->
<!--                var n = e.childNodes;-->
<!--                for (var t in n) if (n.hasOwnProperty(t)) {-->
<!--                    var r = n[t];-->
<!--                    p(r.textContent) > 0 && (r.childNodes.length > 0 ? f(r) : h(r.parentNode))-->
<!--                }-->
<!--            }-->
<!---->
<!--            function h(e) {-->
<!--                var n = e.className;-->
<!--                if (/hljs-/.test(n)) {-->
<!--                    for (var t = v(e.innerHTML), r = 0, o = ""; r < t.length; r++) {-->
<!--                        var a = t[r].length > 0 ? t[r] : " ";-->
<!--                        o += m('<span class="{0}">{1}</span>\n', [n, a])-->
<!--                    }-->
<!--                    e.innerHTML = o.trim()-->
<!--                }-->
<!--            }-->
<!---->
<!--            function v(e) {-->
<!--                return 0 === e.length ? [] : e.split(x)-->
<!--            }-->
<!---->
<!--            function p(e) {-->
<!--                return (e.trim().match(x) || []).length-->
<!--            }-->
<!---->
<!--            function g(n) {-->
<!--                e.setTimeout(n, 0)-->
<!--            }-->
<!---->
<!--            function m(e, n) {-->
<!--                return e.replace(/\{(\d+)\}/g, function (e, t) {-->
<!--                    return n[t] ? n[t] : e-->
<!--                })-->
<!--            }-->
<!---->
<!--            var N = "hljs-ln", L = "hljs-ln-line", b = "hljs-ln-code", j = "hljs-ln-numbers", y = "hljs-ln-n",-->
<!--                T = "data-line-number", x = /\r\n|\r|\n/g;-->
<!--            e.hljs ? (e.hljs.initLineNumbersOnLoad = i, e.hljs.lineNumbersBlock = s, e.hljs.lineNumbersValue = c, a()) : e.console.error("highlight.js not detected!"), document.addEventListener("copy", function (e) {-->
<!--                var n = window.getSelection();-->
<!--                if (t(n.anchorNode)) {-->
<!--                    var r;-->
<!--                    r = window.navigator.userAgent.indexOf("Edge") !== -1 ? o(n) : n.toString(), e.clipboardData.setData("text/plain", r), e.preventDefault()-->
<!--                }-->
<!--            })-->
<!--        }(window, document);-->
<!--        hljs.initHighlightingOnLoad();-->
<!--        hljs.initLineNumbersOnLoad();-->
<!--    </script>-->
</noindex>

<!-- js-скрипт гугл капчи -->
<script src='https://www.google.com/recaptcha/api.js'></script>

</body>
</html>

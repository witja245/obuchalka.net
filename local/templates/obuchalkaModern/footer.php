<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Page\Asset;
?>
</main>
<? if ($isHomePage): ?>
<section class="ob-contact" id="contact"><div class="ob-container"><div class="ob-contact__frame ob-reveal"><div class="ob-contact__copy"><p class="ob-kicker ob-kicker--lime">Есть задача?</p><h2 class="ob-section-title">Давайте сделаем Битрикс полезнее.</h2><p>Расскажите, что хотите автоматизировать или изменить. Я посмотрю задачу и предложу следующий шаг.</p><ul class="ob-contact__facts"><li>Модули и разработка под Битрикс24</li><li>Доработка сайтов на 1С-Битрикс</li><li>Оценка сроков и стоимости до старта</li></ul></div><? $APPLICATION->IncludeComponent('bitrix:main.feedback','modern',[
    'EMAIL_TO' => 'witja245@yandex.ru',
    'EVENT_MESSAGE_ID' => [7],
    'OK_TEXT' => 'Спасибо, сообщение получено. Отвечу на указанный e-mail.',
    'REQUIRED_FIELDS' => ['NAME','EMAIL','MESSAGE'],
    'USE_CAPTCHA' => 'N',
],false); ?></div></div></section>
<? endif; ?>
<footer class="ob-footer"><div class="ob-container"><div class="ob-footer__top">
    <div class="ob-footer__about"><a class="ob-logo" href="/"><span class="ob-logo__mark">о_</span><span class="ob-logo__text">обучалка<span style="color:#849087">.net</span><small>1С-Битрикс / Битрикс24</small></span></a><p>Разработка на 1С-Битрикс и Битрикс24. Статьи только о платформе Битрикс.</p></div>
    <div><h3 class="ob-footer__title">Навигация</h3><ul class="ob-footer__nav"><li><a href="/services/">Услуги</a></li><li><a href="/services/bitrix24/">Битрикс24</a></li><li><a href="/services/1c-bitrix/">1С-Битрикс</a></li><li><a href="/about/">Об авторе</a></li></ul></div>
    <div><h3 class="ob-footer__title">Блог о Битрикс</h3><ul class="ob-footer__nav"><li><a href="/articles/bitriks/">Все материалы</a></li><li><a href="/search/index.php?tags=%D0%91%D0%B8%D1%82%D1%80%D0%B8%D0%BA%D1%8124">Битрикс24</a></li></ul></div>
    <div class="ob-subscribe"><h3 class="ob-footer__title">Новые статьи о Битрикс</h3><p>Только материалы по 1С-Битрикс и Битрикс24.</p><form class="js-subscribe-form" action="/ajax/subscribe.php" method="post"><?= bitrix_sessid_post() ?><div class="ob-subscribe__fields"><label class="ob-sr-only" for="subscribe-email">Ваш e-mail</label><input id="subscribe-email" name="email" type="email" placeholder="Ваш e-mail" required><button class="ob-button" type="submit">Подписаться</button></div><label class="ob-consent"><input name="agree" type="checkbox" value="1" required><span>Согласен с <a href="/threads/privacy-policy/">политикой конфиденциальности</a></span></label><div class="js-subscribe-msg" aria-live="polite"></div></form></div>
</div><div class="ob-footer__bottom"><p>© 2021–<?= date('Y') ?> / ОБУЧАЛКА.NET</p><div class="ob-footer__bottom-links"><a href="/services/">Услуги</a><a href="/contacts/">Контакты</a><a href="/threads/privacy-policy/">Конфиденциальность</a></div></div></div></footer>
<?
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/modernizr-3.6.0.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery-3.6.0.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/popper.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/bootstrap.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.slicknav.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/slick.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/wow.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.scrollUp.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.nice-select.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.magnific-popup.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.sticky.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/perfect-scrollbar.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/waypoints.min.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/jquery.theia.sticky.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/main.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/subscribe.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/modern.js');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/vendor/prism.js');
?>
</body></html>

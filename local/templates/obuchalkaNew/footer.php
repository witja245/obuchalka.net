<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;
?>
</main>
<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__about">
                <a class="logo" href="/">
                    <span class="logo__mark" aria-hidden="true">о_</span>
                    <span class="logo__text"><span class="logo__name">обучалка<span>.net</span></span><span class="logo__tag">1С-Битрикс / Битрикс24</span></span>
                </a>
                <p>Разработка и доработка на 1С-Битрикс и Битрикс24: модули, интеграции, автоматизация бизнес-процессов. Статьи только о платформе Битрикс.</p>
            </div>
            <div>
                <div class="footer__title">Навигация</div>
                <nav class="footer__nav" aria-label="Навигация">
                    <a href="/services/">Услуги</a>
                    <a href="/articles/bitriks/">Блог</a>
                    <a href="/about/">Об авторе</a>
                    <a href="/contacts/">Контакты</a>
                </nav>
            </div>
            <div>
                <div class="footer__title">Блог</div>
                <nav class="footer__nav" aria-label="Блог">
                    <a href="/articles/bitriks/">Все материалы</a>
                    <a href="/search/">Поиск</a>
                </nav>
            </div>
            <div>
                <div class="footer__title">Контакты</div>
                <div class="footer__contact">
                    <a href="mailto:witja245@yandex.ru">witja245@yandex.ru</a>
                    <a href="/contacts/">Связаться по форме →</a>
                </div>
                <div class="footer__social">
                    <a href="#" aria-label="Telegram"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.04 15.51 8.7 20.2c.5 0 .72-.22.98-.47l2.35-2.24 4.87 3.55c.9.5 1.54.24 1.78-.84l3.23-15.05c.29-1.33-.48-1.85-1.34-1.52L2.98 9.7c-1.3.5-1.28 1.22-.22 1.55l4.95 1.54L18.2 5.9c.54-.32 1.03-.14.63.2L9.04 15.5Z"/></svg></a>
                    <a href="#" aria-label="ВКонтакте"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.16 18.5c-5.6 0-8.8-3.84-8.94-10.22h2.81c.1 4.69 2.16 6.68 3.8 7.08V8.28h2.65v4.04c1.61-.17 3.31-2.02 3.88-4.04h2.65c-.44 2.5-2.28 4.34-3.59 5.1 1.31.62 3.41 2.23 4.21 5.12h-2.91c-.63-1.95-2.19-3.46-4.24-3.66v3.66h-.32Z"/></svg></a>
                    <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.5s-.22-1.55-.9-2.23c-.86-.9-1.82-.9-2.26-.96C16.7 4.08 12 4.08 12 4.08h-.01s-4.7 0-7.84.23c-.44.05-1.4.05-2.26.96-.68.68-.9 2.23-.9 2.23S.88 9.32.88 11.14v1.71c0 1.82.23 3.64.23 3.64s.22 1.55.9 2.23c.86.9 1.99.87 2.5.97 1.8.17 7.49.23 7.49.23s4.71-.01 7.85-.24c.44-.05 1.4-.06 2.26-.96.68-.68.9-2.23.9-2.23s.22-1.82.22-3.64v-1.71c0-1.82-.22-3.64-.22-3.64ZM9.71 15.1V8.54l6.07 3.3-6.07 3.26Z"/></svg></a>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div>© 2021–<?= date('Y') ?> / ОБУЧАЛКА.NET</div>
            <div><a href="/about/">Об авторе</a> · <a href="/contacts/">Контакты</a></div>
        </div>
    </div>
</footer>
<?
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/main.js');
?>
</body>
</html>

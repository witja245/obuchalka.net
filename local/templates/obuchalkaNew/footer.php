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
                    <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 8 3 12l4 4"/><path d="m17 8 4 4-4 4"/><path d="m14 5-4 14"/></svg></span>
                    <span class="logo__text"><span class="logo__name">coderly<span>.ru</span></span><span class="logo__tag">разработка и автоматизация</span></span>
                </a>
                <p>Разработка и доработка на 1С-Битрикс и Битрикс24: модули, интеграции, автоматизация бизнес-процессов. Статьи только о платформе Битрикс.</p>
            </div>
            <div>
                <div class="footer__title">Навигация</div>
                <nav class="footer__nav" aria-label="Навигация">
                    <a href="/services/">Услуги</a>
                    <a href="/blog/">Блог</a>
                    <a href="/about/">Об авторе</a>
                    <a href="/contacts/">Контакты</a>
                </nav>
            </div>
            <div>
                <div class="footer__title">Блог</div>
                <nav class="footer__nav" aria-label="Блог">
                    <a href="/blog/">Все материалы</a>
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
                    <a href="https://t.me/witja245" target="_blank" rel="noopener" aria-label="Telegram"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.04 15.51 8.7 20.2c.5 0 .72-.22.98-.47l2.35-2.24 4.87 3.55c.9.5 1.54.24 1.78-.84l3.23-15.05c.29-1.33-.48-1.85-1.34-1.52L2.98 9.7c-1.3.5-1.28 1.22-.22 1.55l4.95 1.54L18.2 5.9c.54-.32 1.03-.14.63.2L9.04 15.5Z"/></svg></a>
                    <a href="https://vk.com/viktorfeed245" target="_blank" rel="noopener" aria-label="ВКонтакте"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.16 18.5c-5.6 0-8.8-3.84-8.94-10.22h2.81c.1 4.69 2.16 6.68 3.8 7.08V8.28h2.65v4.04c1.61-.17 3.31-2.02 3.88-4.04h2.65c-.44 2.5-2.28 4.34-3.59 5.1 1.31.62 3.41 2.23 4.21 5.12h-2.91c-.63-1.95-2.19-3.46-4.24-3.66v3.66h-.32Z"/></svg></a>
                    <a href="https://max.ru/u/f9LHodD0cOKsByvgHmgRNxK2CEQekVAThoHhxGhZtZ5EB4L46RVGjbXsk8w" target="_blank" rel="noopener" aria-label="MAX"><svg viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12.17 1.5C17.77 1.5 22.17 6.05 22.17 11.65C22.17 17.26 17.63 21.7 12.22 21.7C10.3 21.7 9.37 21.43 7.87 20.37C7.77 20.29 7.62 20.31 7.54 20.41C6.38 21.64 3.43 22.5 3.3 20.82C3.3 17.89 1.83 15.99 1.83 11.6C1.83 5.83 6.56 1.5 12.17 1.5ZM12.32 6.5C9.66 6.36 7.59 8.2 7.13 11.09C6.75 13.48 7.42 16.4 8 16.55C8.24 16.61 8.83 16.16 9.25 15.76C9.33 15.68 9.46 15.67 9.55 15.73C10.22 16.13 10.97 16.44 11.8 16.48C14.53 16.62 16.95 14.49 17.09 11.76C17.24 9.03 15.05 6.64 12.32 6.5Z"/></svg></a>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div>© 2021–<?= date('Y') ?> / CODERLY</div>
            <div><a href="/about/">Об авторе</a> · <a href="/contacts/">Контакты</a></div>
        </div>
    </div>
</footer>
<?
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/main.js');
?>
</body>
</html>

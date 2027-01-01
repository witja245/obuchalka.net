/* obuchalka-zc — общий JS: шапка, футер, меню, аккордеон, reveal,
   подсветка кода, копирование, оглавление, комментарии */
(function () {
    'use strict';

    var NAV = [
        { href: 'index.html', key: 'home', label: 'Главная' },
        { href: 'services.html', key: 'services', label: 'Услуги' },
        { href: 'blog.html', key: 'blog', label: 'Блог' },
        { href: 'about.html', key: 'about', label: 'Об авторе' },
        { href: 'contacts.html', key: 'contacts', label: 'Контакты' }
    ];

    var page = document.body.getAttribute('data-page') || '';

    function escapeHtml(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    /* ------------------------- Шапка / футер ------------------------- */
    function headerHTML() {
        var nav = NAV.map(function (item) {
            var active = item.key === page ? ' is-active' : '';
            var aria = item.key === page ? ' aria-current="page"' : '';
            return '<a class="nav__link' + active + '"' + aria + ' href="' + item.href + '">' + item.label + '</a>';
        }).join('');

        return '' +
        '<header class="header">' +
        '  <div class="container header__inner">' +
        '    <a class="logo" href="index.html" aria-label="Coderly — на главную">' +
        '      <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 8 3 12l4 4"/><path d="m17 8 4 4-4 4"/><path d="m14 5-4 14"/></svg></span>' +
        '      <span class="logo__text"><span class="logo__name">coderly<span>.ru</span></span><span class="logo__tag">разработка и автоматизация</span></span>' +
        '    </a>' +
        '    <nav class="nav" aria-label="Основное меню">' + nav + '</nav>' +
        '    <div class="header__cta"><a class="btn btn--primary" href="contacts.html">Обсудить задачу</a></div>' +
        '    <button class="search-toggle" type="button" data-search-open aria-label="Открыть поиск">' +
        '      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>' +
        '    </button>' +
        '    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Переключить тему">' +
        '      <svg class="theme-toggle__sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>' +
        '      <svg class="theme-toggle__moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>' +
        '    </button>' +
        '    <button class="burger" type="button" aria-label="Открыть меню" data-burger>' +
        '      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>' +
        '    </button>' +
        '  </div>' +
        '</header>' +
        '<nav class="mobile-nav" aria-label="Мобильное меню" data-mobile-nav>' +
        NAV.map(function (item) {
            return '<a class="mobile-nav__link' + (item.key === page ? ' is-active' : '') + '" href="' + item.href + '">' + item.label + '</a>';
        }).join('') +
        '  <a class="btn btn--primary btn--block" href="contacts.html">Обсудить задачу</a>' +
        '</nav>';
    }

    function footerHTML() {
        return '' +
        '<footer class="footer">' +
        '  <div class="container">' +
        '    <div class="footer__grid">' +
        '      <div class="footer__about">' +
        '        <a class="logo" href="index.html">' +
        '          <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 8 3 12l4 4"/><path d="m17 8 4 4-4 4"/><path d="m14 5-4 14"/></svg></span>' +
        '          <span class="logo__text"><span class="logo__name">coderly<span>.ru</span></span><span class="logo__tag">разработка и автоматизация</span></span>' +
        '        </a>' +
        '        <p>Разработка и доработка на 1С-Битрикс и Битрикс24: модули, интеграции, автоматизация бизнес-процессов. Статьи только о платформе Битрикс.</p>' +
        '      </div>' +
        '      <div>' +
        '        <div class="footer__title">Навигация</div>' +
        '        <nav class="footer__nav" aria-label="Навигация">' +
        '          <a href="services.html">Услуги</a>' +
        '          <a href="blog.html">Блог</a>' +
        '          <a href="about.html">Об авторе</a>' +
        '          <a href="contacts.html">Контакты</a>' +
        '        </nav>' +
        '      </div>' +
        '      <div>' +
        '        <div class="footer__title">Блог</div>' +
        '        <nav class="footer__nav" aria-label="Блог">' +
        '          <a href="blog.html">Все материалы</a>' +
        '          <a href="/search/">Поиск</a>' +
        '          <a href="article.html">Пример статьи</a>' +
        '        </nav>' +
        '      </div>' +
        '      <div>' +
        '        <div class="footer__title">Контакты</div>' +
        '        <div class="footer__contact">' +
        '          <a href="mailto:witja245@yandex.ru">witja245@yandex.ru</a>' +
        '          <a href="contacts.html">Связаться по форме →</a>' +
        '        </div>' +
        '        <div class="footer__social">' +
        '          <a href="https://t.me/witja245" target="_blank" rel="noopener" aria-label="Telegram"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.04 15.51 8.7 20.2c.5 0 .72-.22.98-.47l2.35-2.24 4.87 3.55c.9.5 1.54.24 1.78-.84l3.23-15.05c.29-1.33-.48-1.85-1.34-1.52L2.98 9.7c-1.3.5-1.28 1.22-.22 1.55l4.95 1.54L18.2 5.9c.54-.32 1.03-.14.63.2L9.04 15.5Z"/></svg></a>' +
        '          <a href="https://vk.com/viktorfeed245" target="_blank" rel="noopener" aria-label="ВКонтакте"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.16 18.5c-5.6 0-8.8-3.84-8.94-10.22h2.81c.1 4.69 2.16 6.68 3.8 7.08V8.28h2.65v4.04c1.61-.17 3.31-2.02 3.88-4.04h2.65c-.44 2.5-2.28 4.34-3.59 5.1 1.31.62 3.41 2.23 4.21 5.12h-2.91c-.63-1.95-2.19-3.46-4.24-3.66v3.66h-.32Z"/></svg></a>' +
        '          <a href="https://max.ru/u/f9LHodD0cOKsByvgHmgRNxK2CEQekVAThoHhxGhZtZ5EB4L46RVGjbXsk8w" target="_blank" rel="noopener" aria-label="MAX"><svg viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12.17 1.5C17.77 1.5 22.17 6.05 22.17 11.65C22.17 17.26 17.63 21.7 12.22 21.7C10.3 21.7 9.37 21.43 7.87 20.37C7.77 20.29 7.62 20.31 7.54 20.41C6.38 21.64 3.43 22.5 3.3 20.82C3.3 17.89 1.83 15.99 1.83 11.6C1.83 5.83 6.56 1.5 12.17 1.5ZM12.32 6.5C9.66 6.36 7.59 8.2 7.13 11.09C6.75 13.48 7.42 16.4 8 16.55C8.24 16.61 8.83 16.16 9.25 15.76C9.33 15.68 9.46 15.67 9.55 15.73C10.22 16.13 10.97 16.44 11.8 16.48C14.53 16.62 16.95 14.49 17.09 11.76C17.24 9.03 15.05 6.64 12.32 6.5Z"/></svg></a>' +
        '        </div>' +
        '      </div>' +
        '    </div>' +
        '    <div class="footer__bottom">' +
        '      <div>© 2021–' + new Date().getFullYear() + ' / CODERLY</div>' +
        '      <div><a href="about.html">Об авторе</a> · <a href="contacts.html">Контакты</a></div>' +
        '    </div>' +
        '  </div>' +
        '</footer>';
    }

    /* ------------------------- Подсветка PHP ------------------------- */
    var PHP_KEYWORDS = 'abstract|and|array|as|break|callable|case|catch|class|clone|const|continue|declare|default|die|do|echo|else|elseif|empty|enddeclare|endfor|endforeach|endif|endswitch|endwhile|exit|extends|final|finally|fn|for|foreach|function|global|goto|if|implements|include|include_once|instanceof|insteadof|interface|isset|list|match|namespace|new|or|print|private|protected|public|readonly|require|require_once|return|static|switch|throw|trait|try|unset|use|var|while|xor|true|false|null|parent|self|int|float|string|bool|void|object|mixed';

    function highlightPHP(code) {
        var esc = escapeHtml(code);
        var re = new RegExp(
            '(\\/\\*[\\s\\S]*?\\*\\/|\\/\\/[^\\n]*|#(?!\\[)[^\\n]*)' +     // 1 комментарии
            '|(\'(?:[^\'\\\\]|\\\\.)*\'|"(?:[^"\\\\]|\\\\.)*")' +        // 2 строки
            '|(\\$\\w+)' +                                                // 3 переменные
            '|\\b(\\d+(?:\\.\\d+)?)\\b' +                                 // 4 числа
            '|\\b(' + PHP_KEYWORDS + ')\\b' +                             // 5 ключевые слова
            '|([A-Za-z_\\\\][A-Za-z0-9_\\\\]*(?=\\s*\\())',              // 6 функции
            'g'
        );
        return esc.replace(re, function (m, cm, str, v, num, kw, fn) {
            if (cm) return '<span class="tok-cm">' + m + '</span>';
            if (str) return '<span class="tok-str">' + m + '</span>';
            if (v) return '<span class="tok-var">' + m + '</span>';
            if (num) return '<span class="tok-num">' + m + '</span>';
            if (kw) return '<span class="tok-kw">' + m + '</span>';
            if (fn) return '<span class="tok-fn">' + m + '</span>';
            return m;
        });
    }

    /* ------------------------- Копирование ------------------------- */
    function copyText(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.top = '-9999px';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try { document.execCommand('copy'); resolve(); } catch (e) { reject(e); }
            document.body.removeChild(ta);
        });
    }

    var COPY_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';

    function initCodeBlocks() {
        document.querySelectorAll('.article-body pre').forEach(function (pre) {
            var code = pre.querySelector('code');
            if (!code) return;
            var raw = code.textContent;
            var lang = pre.getAttribute('data-lang') || 'PHP';

            var wrap = document.createElement('div');
            wrap.className = 'code-block';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(pre);

            var bar = document.createElement('div');
            bar.className = 'code-block__bar';
            var langEl = document.createElement('span');
            langEl.className = 'code-block__lang';
            langEl.textContent = lang;
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'code-copy';
            btn.innerHTML = COPY_ICON + '<span>Копировать</span>';
            bar.appendChild(langEl);
            bar.appendChild(btn);
            wrap.insertBefore(bar, pre);

            code.innerHTML = highlightPHP(raw);

            btn.addEventListener('click', function () {
                copyText(raw).then(function () {
                    var s = btn.querySelector('span');
                    btn.classList.add('is-done');
                    if (s) s.textContent = 'Скопировано';
                    setTimeout(function () {
                        btn.classList.remove('is-done');
                        if (s) s.textContent = 'Копировать';
                    }, 1600);
                });
            });
        });
    }

    /* ------------------------- Оглавление ------------------------- */
    function initToc() {
        var list = document.querySelector('.toc__list');
        if (!list) return;
        var headings = Array.prototype.slice.call(document.querySelectorAll('.article-body h2'));
        if (!headings.length) {
            var aside = list.closest('.toc');
            if (aside) aside.style.display = 'none';
            return;
        }
        headings.forEach(function (h, i) {
            if (!h.id) h.id = 'section-' + (i + 1);
            var li = document.createElement('li');
            var a = document.createElement('a');
            a.href = '#' + h.id;
            a.textContent = h.textContent;
            li.appendChild(a);
            list.appendChild(li);
        });
        var links = Array.prototype.slice.call(list.querySelectorAll('a[href^="#"]'));
        function setActive() {
            var current = headings[0].getAttribute('id');
            for (var i = 0; i < headings.length; i++) {
                if (headings[i].getBoundingClientRect().top <= 120) {
                    current = headings[i].getAttribute('id');
                }
            }
            links.forEach(function (link) {
                link.classList.toggle('is-active', link.getAttribute('href') === '#' + current);
            });
        }
        document.addEventListener('scroll', function () { requestAnimationFrame(setActive); }, { passive: true });
        setActive();
    }

    /* ------------------------- Комментарии ------------------------- */
    var LIKE_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3z"/><path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>';

    function buildReply(text) {
        var reply = document.createElement('div');
        reply.className = 'comment comment--reply';
        reply.innerHTML =
            '<div class="comment__avatar comment__avatar--author">В</div>' +
            '<div class="comment__body">' +
            '<div class="comment__head"><span class="comment__author">Виктор</span><span class="comment__badge">Автор</span><span class="comment__time">только что</span></div>' +
            '<div class="comment__text">' + escapeHtml(text) + '</div>' +
            '<div class="comment__actions">' +
            '<button class="comment__action comment__like" type="button">' + LIKE_ICON + '<span>0</span></button>' +
            '<button class="comment__action comment__reply" type="button">Ответить</button>' +
            '</div>' +
            '</div>';
        bindCommentActions(reply);
        return reply;
    }

    function openReplyForm(comment) {
        var existing = comment.querySelector('.comment__reply-form');
        if (existing) { existing.querySelector('textarea').focus(); return; }
        var replies = comment.querySelector(':scope > .comment__replies');
        if (!replies) {
            replies = document.createElement('div');
            replies.className = 'comment__replies';
            comment.appendChild(replies);
        }
        var form = document.createElement('form');
        form.className = 'comment__reply-form';
        form.innerHTML =
            '<textarea placeholder="Ответ администратора..." required></textarea>' +
            '<div class="comment__reply-actions">' +
            '<button class="btn btn--primary btn--sm" type="submit">Ответить</button>' +
            '<button class="btn btn--ghost btn--sm" type="button" data-cancel>Отмена</button>' +
            '</div>';
        replies.appendChild(form);
        var ta = form.querySelector('textarea');
        ta.focus();
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var text = ta.value.trim();
            if (!text) return;
            form.replaceWith(buildReply(text));
        });
        form.querySelector('[data-cancel]').addEventListener('click', function () { form.remove(); });
    }

    function bindCommentActions(comment) {
        var like = comment.querySelector('.comment__like');
        if (like) {
            like.addEventListener('click', function () {
                like.classList.toggle('is-liked');
                var n = like.querySelector('span');
                var v = parseInt(n.textContent, 10) || 0;
                n.textContent = like.classList.contains('is-liked') ? v + 1 : Math.max(0, v - 1);
            });
        }
        var reply = comment.querySelector('.comment__reply');
        if (reply) {
            reply.addEventListener('click', function () { openReplyForm(comment); });
        }
    }

    function initComments() {
        var form = document.getElementById('comment-form');
        if (!form) return;
        var list = document.getElementById('comment-list');
        var count = document.getElementById('comment-count');
        var msg = document.getElementById('comment-msg');

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var name = form.querySelector('[name="name"]').value.trim() || 'Гость';
            var text = form.querySelector('[name="text"]').value.trim();
            if (!text) return;

            var item = document.createElement('div');
            item.className = 'comment';
            item.innerHTML =
                '<div class="comment__avatar">' + escapeHtml(name.charAt(0).toUpperCase()) + '</div>' +
                '<div class="comment__body">' +
                '<div class="comment__head"><span class="comment__author">' + escapeHtml(name) + '</span><span class="comment__time">только что</span></div>' +
                '<div class="comment__text">' + escapeHtml(text) + '</div>' +
                '<div class="comment__actions">' +
                '<button class="comment__action comment__like" type="button">' + LIKE_ICON + '<span>0</span></button>' +
                '<button class="comment__action comment__reply" type="button">Ответить</button>' +
                '</div>' +
                '</div>';
            list.insertBefore(item, list.firstChild);
            form.reset();
            if (msg) msg.textContent = 'Комментарий добавлен. Спасибо!';
            if (count) count.textContent = list.querySelectorAll('.comment').length;
            bindCommentActions(item);
        });

        document.querySelectorAll('.comment').forEach(bindCommentActions);
    }

    /* ------------------------- Тема ------------------------- */
    function initTheme() {
        var toggle = document.querySelector('[data-theme-toggle]');
        if (!toggle) return;
        var KEY = 'obuchalka-theme';
        var saved = null;
        try { saved = localStorage.getItem(KEY); } catch (e) {}
        var preferred = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = saved || (preferred ? 'dark' : 'light');
        document.documentElement.setAttribute('data-theme', theme);
        toggle.addEventListener('click', function () {
            var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try { localStorage.setItem(KEY, next); } catch (e) {}
        });
    }

    /* ------------------------- Кнопка «Наверх» ------------------------- */
    function initToTop() {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'to-top';
        btn.setAttribute('aria-label', 'Наверх');
        btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>';
        document.body.appendChild(btn);
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var onScroll = function () {
            if (window.scrollY > 600) btn.classList.add('is-visible');
            else btn.classList.remove('is-visible');
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    /* ------------------------- Поиск (модальное окно) ------------------------- */
    function initSearch() {
        var openBtn = document.querySelector('[data-search-open]');
        if (!openBtn) return;

        var modal = document.createElement('div');
        modal.className = 'search-modal';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.innerHTML =
            '<div class="search-modal__panel">' +
            '<div class="search-modal__head"><strong>Поиск по статьям о Битрикс</strong><button class="search-modal__close" type="button" data-search-close aria-label="Закрыть поиск"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button></div>' +
            '<form class="search-modal__form" action="/search/" method="get">' +
            '<input name="q" type="search" placeholder="Например, CRM, D7 или события" autocomplete="off" required>' +
            '<button class="btn btn--primary" type="submit">Найти</button>' +
            '</form>' +
            '<p class="search-modal__hint">Enter — найти · Esc — закрыть · Ctrl+K — открыть поиск</p>' +
            '</div>';
        document.body.appendChild(modal);

        var input = modal.querySelector('input');
        function open() {
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            setTimeout(function () { input.focus(); }, 60);
        }
        function close() {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }
        openBtn.addEventListener('click', open);
        modal.querySelector('[data-search-close]').addEventListener('click', close);
        modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); open(); }
            if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
        });
    }

    /* ------------------------- Страница поиска ------------------------- */
    function initSearchPage() {
        var input = document.getElementById('search-input');
        var wrap = document.getElementById('search-results');
        if (!input || !wrap) return;
        var count = document.getElementById('search-count');
        var empty = document.getElementById('search-empty');
        var cards = Array.prototype.slice.call(wrap.querySelectorAll('[data-search]'));
        function run() {
            var q = (input.value || '').toLowerCase().trim();
            var shown = 0;
            cards.forEach(function (card) {
                var hay = (card.getAttribute('data-search') || '').toLowerCase();
                var match = !q || hay.indexOf(q) !== -1;
                card.style.display = match ? '' : 'none';
                if (match) shown++;
            });
            if (count) count.textContent = shown;
            if (empty) empty.style.display = shown ? 'none' : '';
        }
        var q = new URLSearchParams(window.location.search).get('q') || '';
        if (q) input.value = q;
        input.addEventListener('input', run);
        run();
    }

    /* ------------------------- Лайтбокс сертификатов ------------------------- */
    function initLightbox() {
        var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-open]'));
        if (!items.length) return;

        var lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML =
            '<div class="lightbox__figure">' +
            '<button class="lightbox__close" type="button" aria-label="Закрыть"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>' +
            '<button class="lightbox__nav lightbox__prev" type="button" aria-label="Предыдущий"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>' +
            '<img class="lightbox__img" src="" alt="">' +
            '<button class="lightbox__nav lightbox__next" type="button" aria-label="Следующий"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>' +
            '<div class="lightbox__bar">' +
            '<span class="lightbox__counter"></span>' +
            '<a class="btn btn--light btn--sm" href="#" target="_blank" rel="noopener">Открыть PDF</a>' +
            '</div>' +
            '</div>';
        document.body.appendChild(lightbox);

        var img = lightbox.querySelector('.lightbox__img');
        var counter = lightbox.querySelector('.lightbox__counter');
        var pdfLink = lightbox.querySelector('.lightbox__bar a');
        var current = 0;

        function show(i) {
            current = (i + items.length) % items.length;
            var el = items[current];
            img.src = el.getAttribute('data-full');
            img.alt = el.getAttribute('data-title') || '';
            pdfLink.href = el.getAttribute('data-pdf') || '#';
            counter.textContent = (current + 1) + ' / ' + items.length;
        }
        function open(i) {
            show(i);
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
        function close() {
            lightbox.classList.remove('is-open');
            document.body.style.overflow = '';
        }
        items.forEach(function (el, i) {
            el.addEventListener('click', function () { open(i); });
        });
        lightbox.querySelector('.lightbox__close').addEventListener('click', close);
        lightbox.querySelector('.lightbox__prev').addEventListener('click', function () { show(current - 1); });
        lightbox.querySelector('.lightbox__next').addEventListener('click', function () { show(current + 1); });
        lightbox.addEventListener('click', function (e) { if (e.target === lightbox) close(); });
        document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('is-open')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(current - 1);
            if (e.key === 'ArrowRight') show(current + 1);
        });
    }

    /* ------------------------- Инициализация ------------------------- */
    function init() {
        var h = document.getElementById('app-header');
        var f = document.getElementById('app-footer');
        if (h) h.innerHTML = headerHTML();
        if (f) f.innerHTML = footerHTML();

        var burger = document.querySelector('[data-burger]');
        var mobileNav = document.querySelector('[data-mobile-nav]');
        if (burger && mobileNav) {
            burger.addEventListener('click', function () {
                var open = mobileNav.classList.toggle('is-open');
                burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        document.querySelectorAll('.faq__q').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var item = btn.parentElement;
                var open = item.classList.contains('is-open');
                document.querySelectorAll('.faq__item.is-open').forEach(function (o) {
                    if (o !== item) {
                        o.classList.remove('is-open');
                        o.querySelector('.faq__a').style.maxHeight = null;
                    }
                });
                item.classList.toggle('is-open', !open);
                var a = item.querySelector('.faq__a');
                a.style.maxHeight = open ? null : a.scrollHeight + 'px';
            });
        });

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
        } else {
            document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
        }

        initCodeBlocks();
        initToc();
        initComments();
        initTheme();
        initToTop();
        initSearch();
        initSearchPage();
        initLightbox();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

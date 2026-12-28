(function () {
    'use strict';

    document.documentElement.classList.remove('no-js');
    document.documentElement.classList.add('js');

    var body = document.body;
    var header = document.querySelector('.ob-header');
    var progress = document.querySelector('.ob-scroll-progress');
    var menuButton = document.querySelector('.ob-menu-toggle');
    var mobileNav = document.getElementById('ob-mobile-nav');
    var searchDialog = document.getElementById('ob-search');
    var searchInput = searchDialog ? searchDialog.querySelector('input[name="q"]') : null;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function updateScrollUi() {
        var scrollTop = window.scrollY || document.documentElement.scrollTop;
        var scrollRange = document.documentElement.scrollHeight - window.innerHeight;
        if (header) {
            header.classList.toggle('is-scrolled', scrollTop > 12);
        }
        if (progress) {
            progress.style.width = (scrollRange > 0 ? Math.min(100, scrollTop / scrollRange * 100) : 0) + '%';
        }
    }

    updateScrollUi();
    window.addEventListener('scroll', updateScrollUi, { passive: true });
    window.addEventListener('resize', updateScrollUi);

    function closeMenu() {
        if (!menuButton || !mobileNav) return;
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Открыть меню');
        mobileNav.hidden = true;
        body.classList.remove('menu-open');
    }

    if (menuButton && mobileNav) {
        menuButton.addEventListener('click', function () {
            var willOpen = menuButton.getAttribute('aria-expanded') !== 'true';
            menuButton.setAttribute('aria-expanded', String(willOpen));
            menuButton.setAttribute('aria-label', willOpen ? 'Закрыть меню' : 'Открыть меню');
            mobileNav.hidden = !willOpen;
            body.classList.toggle('menu-open', willOpen);
        });
        mobileNav.addEventListener('click', function (event) {
            if (event.target.closest('a')) closeMenu();
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) closeMenu();
        });
    }

    function openSearch() {
        closeMenu();
        if (!searchDialog) return;
        if (typeof searchDialog.showModal === 'function') {
            if (!searchDialog.open) searchDialog.showModal();
        } else {
            searchDialog.setAttribute('open', '');
        }
        window.setTimeout(function () {
            if (searchInput) searchInput.focus();
        }, 50);
    }

    function closeSearch() {
        if (!searchDialog) return;
        if (typeof searchDialog.close === 'function') {
            searchDialog.close();
        } else {
            searchDialog.removeAttribute('open');
        }
    }

    document.querySelectorAll('[data-search-open]').forEach(function (button) {
        button.addEventListener('click', openSearch);
    });
    document.querySelectorAll('[data-search-close]').forEach(function (button) {
        button.addEventListener('click', closeSearch);
    });
    if (searchDialog) {
        searchDialog.addEventListener('click', function (event) {
            var rect = searchDialog.getBoundingClientRect();
            var outside = event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
            if (outside) closeSearch();
        });
    }
    document.addEventListener('keydown', function (event) {
        var target = event.target;
        var isTyping = target && (target.matches('input, textarea, select') || target.isContentEditable);
        if ((event.key === '/' && !isTyping) || ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k')) {
            event.preventDefault();
            openSearch();
        }
        if (event.key === 'Escape') closeMenu();
    });

    var cards = Array.prototype.slice.call(document.querySelectorAll('.ob-article-card'));
    var filterButtons = Array.prototype.slice.call(document.querySelectorAll('.ob-filter'));
    var articleSearch = document.getElementById('article-search');
    var emptyMessage = document.querySelector('.ob-article-empty');
    var activeFilter = 'all';

    function normalize(value) {
        return (value || '').toLocaleLowerCase('ru-RU').replace(/ё/g, 'е').trim();
    }

    function filterCards() {
        var query = normalize(articleSearch ? articleSearch.value : '');
        var visibleCount = 0;
        cards.forEach(function (card) {
            var tags = normalize(card.getAttribute('data-tags'));
            var searchText = normalize(card.getAttribute('data-search') || card.textContent);
            var matchesFilter = activeFilter === 'all' || tags.indexOf(normalize(activeFilter)) !== -1;
            var matchesQuery = !query || searchText.indexOf(query) !== -1;
            var visible = matchesFilter && matchesQuery;
            card.hidden = !visible;
            if (visible) visibleCount += 1;
        });
        if (emptyMessage) emptyMessage.hidden = visibleCount !== 0;
        var resultsCount = document.querySelector('[data-results-count]');
        if (resultsCount) resultsCount.textContent = 'Найдено материалов: ' + visibleCount;
    }

    function setActiveFilter(value) {
        activeFilter = value || 'all';
        filterButtons.forEach(function (item) {
            var selected = item.getAttribute('data-filter') === activeFilter;
            item.classList.toggle('is-active', selected);
            item.setAttribute('aria-pressed', String(selected));
        });
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            setActiveFilter(button.getAttribute('data-filter') || 'all');
            filterCards();
        });
    });
    if (articleSearch) articleSearch.addEventListener('input', filterCards);

    var pageParams = new URLSearchParams(window.location.search);
    if (articleSearch && pageParams.get('q')) {
        articleSearch.value = pageParams.get('q');
    }
    if (pageParams.get('filter')) {
        var requestedFilter = pageParams.get('filter');
        var filterExists = filterButtons.some(function (item) {
            return item.getAttribute('data-filter') === requestedFilter;
        });
        if (filterExists) setActiveFilter(requestedFilter);
    }
    if (articleSearch && (pageParams.get('q') || pageParams.get('filter'))) {
        filterCards();
    }

    var serviceSelect = document.querySelector('select[name="service"]');
    if (serviceSelect && pageParams.get('service')) {
        var requestedService = pageParams.get('service');
        var serviceExists = Array.prototype.some.call(serviceSelect.options, function (option) {
            return option.value === requestedService;
        });
        if (serviceExists) serviceSelect.value = requestedService;
    }

    var previewSearchForm = document.querySelector('[data-preview-search]');
    if (previewSearchForm) {
        previewSearchForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var value = previewSearchForm.querySelector('input[name="q"]').value;
            closeSearch();
            if (articleSearch) {
                articleSearch.value = value;
                setActiveFilter('all');
                filterCards();
                document.getElementById('articles').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
            } else {
                window.location.href = 'articles.html?q=' + encodeURIComponent(value);
            }
        });
    }

    document.querySelectorAll('[data-copy-target]').forEach(function (copyButton) {
        copyButton.addEventListener('click', function () {
            var source = document.getElementById(copyButton.getAttribute('data-copy-target'));
            if (!source) return;
            var cleanSource = source.cloneNode(true);
            cleanSource.querySelectorAll('.line-numbers-sizer').forEach(function (item) { item.remove(); });
            var codeText = cleanSource.textContent;
            var label = copyButton.querySelector('span');
            var original = label ? label.textContent : '';
            var resetLabel = function () {
                window.setTimeout(function () { if (label) label.textContent = original; }, 1800);
            };
            var copied = function () {
                if (label) label.textContent = 'Скопировано';
                copyButton.setAttribute('aria-live', 'polite');
                resetLabel();
            };
            var fallbackCopy = function () {
                var textarea = document.createElement('textarea');
                textarea.value = codeText;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    if (document.execCommand('copy')) copied();
                    else throw new Error('Copy command failed');
                } catch (error) {
                    if (label) label.textContent = 'Не удалось скопировать';
                    resetLabel();
                }
                textarea.remove();
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(codeText).then(copied).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        });
    });

    var commentForm = document.querySelector('[data-comment-form]');
    if (commentForm) {
        var commentList = document.querySelector('[data-comments-list]');
        var commentEmpty = document.querySelector('[data-comments-empty]');
        var commentCount = document.querySelector('[data-comments-count]');
        var commentHeader = document.querySelector('[data-comments-header]');
        var commentMessage = commentForm.querySelector('.js-comment-message');
        var storageKey = 'obuchalka-demo-comments:' + window.location.pathname;
        var comments = [];

        try {
            var savedComments = JSON.parse(window.localStorage.getItem(storageKey) || '[]');
            if (Array.isArray(savedComments)) {
                comments = savedComments.filter(function (item) {
                    return item && typeof item.name === 'string' && typeof item.text === 'string' && item.id;
                }).slice(0, 50);
            }
        } catch (error) {
            comments = [];
        }

        function commentPlural(count) {
            var mod10 = count % 10;
            var mod100 = count % 100;
            if (mod10 === 1 && mod100 !== 11) return 'комментарий';
            if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return 'комментария';
            return 'комментариев';
        }

        function saveComments() {
            try {
                window.localStorage.setItem(storageKey, JSON.stringify(comments));
                return true;
            } catch (error) {
                return false;
            }
        }

        function formatCommentDate(value) {
            var date = new Date(value);
            if (Number.isNaN(date.getTime())) return 'только что';
            return date.toLocaleString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }

        function renderComments() {
            commentList.textContent = '';
            comments.forEach(function (comment) {
                var item = document.createElement('li');
                item.className = 'ob-comment';

                var head = document.createElement('div');
                head.className = 'ob-comment__head';
                var avatar = document.createElement('span');
                avatar.className = 'ob-comment__avatar';
                avatar.setAttribute('aria-hidden', 'true');
                avatar.textContent = comment.name.trim().charAt(0).toLocaleUpperCase('ru-RU') || '?';

                var author = document.createElement('div');
                author.className = 'ob-comment__author';
                var name = document.createElement('strong');
                name.textContent = comment.name;
                var time = document.createElement('time');
                time.dateTime = comment.createdAt || '';
                time.textContent = formatCommentDate(comment.createdAt);
                author.append(name, time);

                var deleteButton = document.createElement('button');
                deleteButton.className = 'ob-comment__delete';
                deleteButton.type = 'button';
                deleteButton.setAttribute('data-delete-comment', String(comment.id));
                deleteButton.setAttribute('aria-label', 'Удалить локальный комментарий');
                deleteButton.textContent = 'Удалить';

                var text = document.createElement('p');
                text.className = 'ob-comment__text';
                text.textContent = comment.text;

                head.append(avatar, author, deleteButton);
                item.append(head, text);
                commentList.appendChild(item);
            });
            commentEmpty.hidden = comments.length > 0;
            commentCount.textContent = comments.length;
            commentHeader.textContent = comments.length + ' ' + commentPlural(comments.length);
        }

        commentList.addEventListener('click', function (event) {
            var button = event.target.closest('[data-delete-comment]');
            if (!button) return;
            if (!window.confirm('Удалить этот локальный демо-комментарий?')) return;
            var id = button.getAttribute('data-delete-comment');
            comments = comments.filter(function (comment) { return String(comment.id) !== id; });
            saveComments();
            renderComments();
            if (commentMessage) commentMessage.textContent = 'Локальный комментарий удалён.';
        });

        commentForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!commentForm.reportValidity()) return;
            var nameInput = commentForm.elements.name;
            var textInput = commentForm.elements.comment;
            var name = nameInput.value.trim();
            var text = textInput.value.trim();
            if (!name || !text) return;

            comments.unshift({
                id: Date.now(),
                name: name,
                text: text,
                createdAt: new Date().toISOString()
            });
            comments = comments.slice(0, 50);
            var persisted = saveComments();
            renderComments();
            commentForm.reset();
            if (commentMessage) {
                commentMessage.textContent = persisted
                    ? 'Демо: комментарий добавлен и сохранён только в этом браузере.'
                    : 'Демо: комментарий добавлен только до перезагрузки — локальное хранилище недоступно.';
            }
        });

        renderComments();
    }

    var revealItems = document.querySelectorAll('.ob-reveal');
    if ('IntersectionObserver' in window && !reduceMotion) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px' });
        revealItems.forEach(function (item) { observer.observe(item); });
    } else {
        revealItems.forEach(function (item) { item.classList.add('is-visible'); });
    }

    document.querySelectorAll('.js-demo-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!form.reportValidity()) return;
            var message = form.querySelector('.js-form-message');
            if (message) {
                message.textContent = form.classList.contains('js-subscribe-form')
                    ? 'Демо: адрес проверен, но не отправлялся. Подписка подключается при внедрении.'
                    : 'Демо: данные не отправлялись. Форма подключается к обработчику при внедрении.';
                message.setAttribute('role', 'status');
            }
        });
    });
})();

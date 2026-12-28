/* Отправка форм подписки (.js-subscribe-form) на /ajax/subscribe.php */
(function () {
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.classList || !form.classList.contains('js-subscribe-form')) {
            return;
        }
        e.preventDefault();

        var msg = form.querySelector('.js-subscribe-msg');
        var btn = form.querySelector('button[type="submit"]');
        var show = function (text, ok) {
            if (!msg) { return; }
            msg.textContent = text;
            msg.style.color = ok ? '#2e7d32' : '#c62828';
        };

        if (btn) { btn.disabled = true; }
        fetch(form.getAttribute('action') || '/ajax/subscribe.php', {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin'
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var ok = data && data.status === 'ok';
                show((data && data.msg) || (ok ? 'Спасибо за подписку!' : 'Не удалось оформить подписку.'), ok);
                if (ok) {
                    form.reset();
                    if (typeof window.ym === 'function') {
                        window.ym(53682412, 'reachGoal', 'subscribe');
                    }
                }
            })
            .catch(function () {
                show('Ошибка соединения, попробуйте позже.', false);
            })
            .then(function () {
                if (btn) { btn.disabled = false; }
            });
    });
})();

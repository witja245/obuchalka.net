<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$statsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'stats') : 0;
$factsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'facts') : 0;
$certsIblockId = function_exists('obuchalka_get_iblock_id') ? obuchalka_get_iblock_id('Content', 'certs') : 0;
?>
<section class="author-hero">
    <div class="author-hero__bg"></div>
    <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span class="sep">/</span><span>Об авторе</span></nav>
        <div class="author-hero__grid">
            <div>
                <span class="kicker">Веб-разработчик</span>
                <h1 class="author-name">Виктор</h1>
                <p class="author-title">1С-Битрикс / Битрикс24 · разработка и доработка</p>
                <p class="author-bio">Больше десяти лет дорабатываю платформу под реальные задачи бизнеса: модули, интеграции с 1С и мессенджерами, автоматизация заявок и CRM. Делюсь опытом в статьях — только о Битрикс.</p>
                <div class="author-cta">
                    <a class="btn btn--primary btn--lg" href="/contacts/">Обсудить задачу</a>
                    <a class="btn btn--ghost btn--lg" href="/blog/">Читать блог</a>
                </div>
            </div>
            <div class="author-avatar" aria-hidden="true">В<span class="author-avatar__status">Открыт к проектам</span></div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php if ($statsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "stats",
            array("IBLOCK_ID" => $statsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="stats">
            <div class="stat"><div class="stat__num">10<span>+</span></div><div class="stat__label">лет в разработке</div></div>
            <div class="stat"><div class="stat__num">100<span>+</span></div><div class="stat__label">доработанных проектов</div></div>
            <div class="stat"><div class="stat__num">300<span>+</span></div><div class="stat__label">статей о платформе</div></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="grid grid--2">
            <div>
                <span class="kicker">Обо мне</span>
                <h2 class="section-title" style="font-size: 32px;">Чем я занимаюсь</h2>
                <p style="color: var(--muted); margin-top: 16px;">Начинал с доработок типовых компонентов, со временем перешёл к собственным модулям, интеграциям с 1С и автоматизации бизнес-процессов. Сейчас специализируюсь на том, чего не хватает в стандартном функционале Битрикс.</p>
                <p style="color: var(--muted); margin-top: 12px;">В блоге делюсь тем, с чем сталкиваюсь в работе: D7 ORM, события ядра, безопасность, интеграции. Пишу только о платформе Битрикс — без воды и общих фраз.</p>
            </div>
            <div class="card" style="padding: 28px;">
                <h3 style="font-size: 18px; margin-bottom: 16px;">Как я работаю</h3>
                <?php if ($factsIblockId > 0): ?>
                <?$APPLICATION->IncludeComponent(
                    "obuchalka:content_list",
                    "facts",
                    array("IBLOCK_ID" => $factsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
                    false
                );?>
                <?php else: ?>
                <ul class="facts-list">
                    <li>Пишу по стандартам платформы: D7 ORM, а не устаревший SQL</li>
                    <li>Учитываю версию ядра и совместимость с обновлениями</li>
                    <li>Безопасность: права, CSRF, XSS-фильтрация</li>
                    <li>Передаю документацию и комментарии в коде</li>
                    <li>Фиксирую сроки и стоимость до старта работ</li>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="kicker">Сертификаты</span>
            <h2 class="section-title">Подтверждённая квалификация</h2>
        </div>
        <?php if ($certsIblockId > 0): ?>
        <?$APPLICATION->IncludeComponent(
            "obuchalka:content_list",
            "certs",
            array("IBLOCK_ID" => $certsIblockId, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC"),
            false
        );?>
        <?php else: ?>
        <div class="grid grid--2">
            <div class="cert-card">
                <button class="cert-card__media" type="button" data-lightbox-open data-full="<?= SITE_TEMPLATE_PATH ?>/assets/img/cert-bitrix.png" data-pdf="<?= SITE_TEMPLATE_PATH ?>/assets/files/razrabotchik-bitrix-framework.pdf" data-title="Разработчик Bitrix Framework">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/img/cert-bitrix.png" alt="Разработчик Bitrix Framework" />
                    <span class="cert-card__zoom"><span>Увеличить</span></span>
                </button>
                <div class="cert-card__body">
                    <div><h3>Разработчик Bitrix Framework</h3><span class="cert-card__badge">PDF</span></div>
                    <a class="btn btn--ghost btn--sm" href="<?= SITE_TEMPLATE_PATH ?>/assets/files/razrabotchik-bitrix-framework.pdf" target="_blank" rel="noopener">Открыть PDF</a>
                </div>
            </div>
            <div class="cert-card">
                <button class="cert-card__media" type="button" data-lightbox-open data-full="<?= SITE_TEMPLATE_PATH ?>/assets/img/cert-otus.png" data-pdf="<?= SITE_TEMPLATE_PATH ?>/assets/files/sertifikat-otus.pdf" data-title="Разработчик Битрикс24">
                    <img src="<?= SITE_TEMPLATE_PATH ?>/assets/img/cert-otus.png" alt="Разработчик Битрикс24" />
                    <span class="cert-card__zoom"><span>Увеличить</span></span>
                </button>
                <div class="cert-card__body">
                    <div><h3>Разработчик Битрикс24</h3><span class="cert-card__badge">PDF</span></div>
                    <a class="btn btn--ghost btn--sm" href="<?= SITE_TEMPLATE_PATH ?>/assets/files/sertifikat-otus.pdf" target="_blank" rel="noopener">Открыть PDF</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

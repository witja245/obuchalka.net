<?
include_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus('404 Not Found');
@define('ERROR_404', 'Y');

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Страница не найдена');
$APPLICATION->SetPageProperty('title', 'Страница не найдена (404)');
?>
<? if (SITE_TEMPLATE_ID === 'obuchalkaNew'): ?>
<section class="notfound">
    <div class="container">
        <div class="notfound__code">404</div>
        <h1>Страница не найдена</h1>
        <p>Возможно, страница была перемещена или удалена. Проверьте адрес или перейдите на главную, чтобы найти нужный материал.</p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a class="btn btn--primary" href="/">На главную</a>
            <a class="btn btn--ghost" href="/articles/bitriks/">В блог</a>
        </div>
    </div>
</section>
<? else: ?>
<section class="ob-page-hero ob-page-hero--dark"><div class="ob-container"><div class="ob-page-hero__frame">
    <ol class="ob-breadcrumbs"><li><a href="/">Главная</a></li><li aria-current="page">Ошибка 404</li></ol>
    <p class="ob-kicker ob-kicker--lime">Страница не найдена</p>
    <div class="ob-404__code" aria-hidden="true">404</div>
    <h1 class="ob-page-title">Такой страницы <span>нет.</span></h1>
    <p class="ob-page-hero__lead">Возможно, адрес изменился, страница была удалена или в ссылке опечатка. Начните с главной или загляните в блог — там практические статьи о 1С-Битрикс и Битрикс24.</p>
    <div class="ob-404__actions">
        <a class="ob-button" href="/">На главную →</a>
        <a class="ob-button ob-button--ghost" href="/articles/bitriks/">Блог о Битрикс</a>
    </div>
</div></div></section>
<section class="ob-section"><div class="ob-container"><div class="ob-404__links">
    <a class="ob-404__link" href="/articles/bitriks/"><span class="ob-404__tag">БЛОГ</span><h2>Статьи о Битрикс</h2><p>Готовые решения и разборы по 1С-Битрикс и Битрикс24.</p></a>
    <a class="ob-404__link" href="/services/"><span class="ob-404__tag">УСЛУГИ</span><h2>Разработка и доработка</h2><p>Модули, интеграции и доработка сайтов на Битрикс.</p></a>
    <a class="ob-404__link" href="/contacts/"><span class="ob-404__tag">КОНТАКТ</span><h2>Обсудить задачу</h2><p>Расскажите, что нужно сделать, — предложу решение.</p></a>
</div></div></section>
<? endif; ?>
<?require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');?>

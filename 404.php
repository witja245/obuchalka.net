<?
include_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus('404 Not Found');
@define('ERROR_404', 'Y');

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');

$APPLICATION->SetTitle('Страница не найдена');
$APPLICATION->SetPageProperty('title', 'Страница не найдена (404)');
?>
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
<?require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');?>

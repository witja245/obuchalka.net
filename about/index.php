<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Об авторе");
$APPLICATION->SetPageProperty("title", "Об авторе блога — веб-разработчик Виктор | obuchalka.net");
$APPLICATION->SetPageProperty("description", "Автор блога obuchalka.net — веб-разработчик Виктор: опыт разработки на 1С-Битрикс, интеграций REST API Битрикс24 и доработки сайтов на Битрикс.");
?>
<? if (SITE_TEMPLATE_ID === 'obuchalkaModern'): ?>
<? $APPLICATION->SetPageProperty('title', 'О разработчике Викторе — 1С-Битрикс и Битрикс24 | obuchalka.net'); ?>
<? $APPLICATION->SetPageProperty('description', 'Виктор — веб-разработчик: модули и интеграции Битрикс24, доработка 1С-Битрикс, D7 ORM, события и производительность.'); ?>
<? require dirname(__DIR__) . '/local/templates/obuchalkaModern/pages/about.php'; ?>
<? elseif (SITE_TEMPLATE_ID === 'obuchalkaNew'): ?>
<? $APPLICATION->SetTitle('Об авторе'); ?>
<? require dirname(__DIR__) . '/local/templates/obuchalkaNew/pages/about.php'; ?>
<? else: ?>
<section class="pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto">
                <h1 class="mb-30">Об авторе</h1>
                <p>Меня зовут Виктор, я веб-разработчик. Сайт obuchalka.net — мой рабочий дневник: здесь я разбираю
                    задачи, с которыми сталкиваюсь в реальных проектах, и записываю проверенные решения.</p>

                <h2 class="mt-40 mb-20">Чем я занимаюсь</h2>
                <ul>
                    <li>разработка и доработка сайтов на <a href="/articles/bitriks/">1С-Битрикс</a>: кастомные
                        компоненты, события, агенты, D7 ORM, производительность;</li>
                    <li>интеграции с <a href="/articles/bitriks/">REST API Битрикс24</a> — обмен данными с CRM,
                        складами, мессенджерами;</li>
                    <li>доработка и развитие сайтов на <a href="/articles/bitriks/">1С-Битрикс</a> и PHP (процедурный и ООП);</li>
                    <li>фронтенд — <a href="/articles/javascript-jquery/">JavaScript/jQuery</a>,
                        <a href="/articles/html-css/">HTML/CSS</a>.</li>
                </ul>

                <h2 class="mt-40 mb-20">Почему этот блог</h2>
                <p>Каждая статья здесь — не пересказ документации, а рабочий пример: код, который я использовал,
                    объяснение, где его разместить, и список подводных камней. Материалы пишутся в первую очередь для
                    себя — как заметки, — но, надеюсь, они сэкономят время и вам.</p>

                <h2 class="mt-40 mb-20">Связаться со мной</h2>
                <p>Если у вас есть вопрос по статьям, предложение по теме для разбора или потребность в доработке
                    вашего сайта — напишите через форму на странице <a href="/contacts/">контактов</a>. Задачам
                    на 1С-Битрикс и Битрикс24 уделяю внимание в приоритетном порядке.</p>
            </div>
        </div>
    </div>
</section>
<? endif; ?>
<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
?>
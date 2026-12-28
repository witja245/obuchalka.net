<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */


if(CModule::IncludeModule('iblock')) {
    // Получаем список элементов
    $res = CIBlockElement::GetList(
        array("SHOW_COUNTER"=>"DESC"), // сортировка по количеству просмотров (по убыванию)
        array(
            "IBLOCK_ID"=>10, // ID инфоблока
            "ACTIVE"=>"Y",   // только активные элементы

        ),
        false,
        array(
            "nTopCount"=>4 // выводим только 5 элементов
        ),
        array(
            "NAME", // название новости
            "PREVIEW_PICTURE", // превью картинка
            "DETAIL_PAGE_URL", // ссылка на детальный просмотр
            "ACTIVE_FROM" // ссылка на детальный просмотр
        )
    );

    // Создаем массив с данными
    while($ar = $res->GetNext()) {
        $popularNews[] = $ar;
    }
}
?>

<!--archive header-->
<div class="archive-header pt-50">
    <div class="container">
        <h2 class="font-weight-900">Результаты поиска</h2>
        <div class="breadcrumb" id="small_search">
            Нашли <strong><?php echo $arResult['NAV_RESULT']->SelectedRowsCount()?></strong> статьи по ключевому слову <strong>"<?= $arResult['REQUEST']['~QUERY'] ?>" </strong>
        </div>
        <div class="bt-1 border-color-1 mt-30 mb-50"></div>
    </div>
</div>
<div class="pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="post-module-3">
                    <div class="loop-list loop-list-style-1">
                        <?php foreach ($arResult['SEARCH'] as $arItem): ?>
                        <?php
                            $element = CIBlockElement::GetByID($arItem['ITEM_ID'])->GetNext();

                            $db_props = CIBlockElement::GetProperty(
                                10, // ID инфоблока
                                $arItem['ITEM_ID'], // ID элемента
                                array("sort" => "asc"),
                                array("CODE" => "AUTHOR")
                            );
                            $author = $db_props->GetNext();

                            if (!empty($element['PREVIEW_PICTURE'])) {
                                $previevPicture = CFile::GetPath($element['PREVIEW_PICTURE']);
                            } else {
                                $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                            }

                            ?>
                            <article class="hover-up-2 transition-normal wow fadeInUp animated">
                                <div class="row mb-40 list-style-2">
                                    <div class="col-md-4">
                                        <div class="post-thumb position-relative border-radius-5">
                                            <div class="img-hover-slide border-radius-5 position-relative"
                                                 style="background-image: url(<?=$previevPicture?>)">
                                                <a class="img-link" href="<?php echo $arItem['URL'] ?>"></a>
                                            </div>
                                            <ul class="social-share">
                                                <li><a href="#"><i class="elegant-icon social_share"></i></a></li>
                                                <li><a class="fb" href="#" title="Share on Facebook" target="_blank"><i
                                                                class="elegant-icon social_facebook"></i></a></li>
                                                <li><a class="tw" href="#" target="_blank" title="Tweet now"><i
                                                                class="elegant-icon social_twitter"></i></a></li>
                                                <li><a class="pt" href="#" target="_blank" title="Pin it"><i
                                                                class="elegant-icon social_pinterest"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-8 align-self-center">
                                        <div class="post-content">
                                            <div class="entry-meta meta-0 font-small mb-10">
                                                <?php foreach ($arItem['TAGS'] as $key => $tags):
                                                    if($key == 0){
                                                        $class = 'primary';
                                                    }
                                                    if($key == 1){
                                                        $class = 'success';
                                                    }
                                                    ?>
                                                    <a href="<?=$tags['URL']?>"><span class="post-cat text-<?=$class?>"><?=$tags['TAG_NAME']?></span></a>
                                                <?php endforeach; ?>

                                            </div>
                                            <h5 class="post-title font-weight-900 mb-20">
                                                <a href="<?php echo $arItem['URL'] ?>"><?php echo $arItem['TITLE_FORMATED'] ?></a>
                                            </h5>
                                            <p><?=$arItem['BODY_FORMATED']?></p>
                                            <div class="entry-meta meta-1 float-left font-x-small text-uppercase " >
                                                <span class="post-on"><?=FormatDate("j F Y", MakeTimeStamp($arItem['DATE_CHANGE']))?></span>
                                                <span class="time-reading has-dot">Автор: <?php

                                                    if (!empty($author['VALUE'])){
                                                        echo $author['VALUE'];
                                                    }else{
                                                        echo 'Неизвестен';
                                                    }
                                                    ?> </span>
                                                <span class="post-by has-dot"><?=$element['SHOW_COUNTER']?> просмотров</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php echo ($arParams['DISPLAY_BOTTOM_PAGER'] != 'N') ? $arResult['NAV_STRING'] : ''; ?>
            </div>
            <div class="col-lg-4">
                <div class="widget-area">

                    <div class="sidebar-widget widget-latest-posts mb-50 wow fadeInUp animated">
                        <div class="widget-header-1 position-relative mb-30">
                            <h5 class="mt-5 mb-30">популярные статьи</h5>
                        </div>
                        <div class="post-block-list post-module-1">
                            <ul class="list-post">
                                <?php foreach ($popularNews as $news): ?>
                                    <?php

                                    if (!empty($news['PREVIEW_PICTURE'])) {
                                        $previevPicture = CFile::GetPath( $news['PREVIEW_PICTURE']);
                                    } else {
                                        $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                                    }
                                    ?>
                                    <li class="mb-30 wow fadeInUp animated">
                                        <div class="d-flex bg-white has-border p-25 hover-up transition-normal border-radius-5">
                                            <div class="post-content media-body">
                                                <h6 class="post-title mb-15 text-limit-2-row font-medium"><a href="<?=$news['DETAIL_PAGE_URL']?>"><?=$news['NAME']?></a></h6>
                                                <div class="entry-meta meta-1 float-left font-x-small text-uppercase">
                                                    <span class="post-on"><?=$news['ACTIVE_FROM']?></span>
                                                    <span class="post-by has-dot">
                                                    <?=shortNumber($news['SHOW_COUNTER'])?>
                                                </span>
                                                </div>
                                            </div>
                                            <div class="post-thumb post-thumb-80 d-flex ml-15 border-radius-5 img-hover-scale overflow-hidden">
                                                <a class="color-white" href="<?=$news['DETAIL_PAGE_URL']?>">
                                                    <img src="<?=$previevPicture?>" alt="<?=$news['NAME']?>">
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>

                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


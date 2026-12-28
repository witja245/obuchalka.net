<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
$this->setFrameMode(true);
//unset($arResult['ITEMS']['0']['FIELDS']['DETAIL_TEXT']);
//unset($arResult['ITEMS']['0']['DETAIL_TEXT']);
//unset($arResult['ITEMS']['0']['~DETAIL_TEXT']);


?>
<div class="container">
    <div class="hot-tags pt-30 pb-30 font-small align-self-center">
        <div class="widget-header-3">
            <div class="row align-self-center">
                <div class="col-md-4 align-self-center">
                    <h5 class="widget-title">Популярные посты</h5>
                </div>
                <div class="col-md-8 text-md-right font-small align-self-center">
                    <?$APPLICATION->IncludeComponent(
                        "bitrix:search.tags.cloud",
                        "news_main_tags",
                        Array(
                            "CACHE_TIME" => "3600",
                            "CACHE_TYPE" => "A",
                            "CHECK_DATES" => "Y",
                            "COLOR_NEW" => "3E74E6",
                            "COLOR_OLD" => "C0C0C0",
                            "COLOR_TYPE" => "Y",
                            "FILTER_NAME" => "",
                            "FONT_MAX" => "50",
                            "FONT_MIN" => "10",
                            "PAGE_ELEMENTS" => "4",
                            "PERIOD" => "",
                            "PERIOD_NEW_TAGS" => "",
                            "SHOW_CHAIN" => "Y",
                            "SORT" => "NAME",
                            "TAGS_INHERIT" => "Y",
                            "URL_SEARCH" => "/search/index.php",
                            "WIDTH" => "100%",
                            "arrFILTER" => array()
                        )
                    );?>
                </div>
            </div>
        </div>
    </div>
    <div class="loop-grid mb-30">
        <div class="row">
            <div class="col-lg-8 mb-30">
                <div class="carausel-post-1 hover-up border-radius-10 overflow-hidden transition-normal position-relative wow fadeInUp animated">
                    <div class="arrow-cover"></div>
                    <div class="slide-fade">
                        <?php for ($n = 0; $n <= 2; $n++) { ?>
                            <?php
                            $this->AddEditAction($arResult["ITEMS"][$n]['ID'], $arResult["ITEMS"][$n]['EDIT_LINK'], CIBlock::GetArrayByID($arResult["ITEMS"][$n]["IBLOCK_ID"], "ELEMENT_EDIT"));
                            $this->AddDeleteAction($arResult["ITEMS"][$n]['ID'], $arResult["ITEMS"][$n]['DELETE_LINK'], CIBlock::GetArrayByID($arResult["ITEMS"][$n]["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                            if (!empty($arResult["ITEMS"][$n]['PREVIEW_PICTURE'])) {
                                $previevPicture = $arResult["ITEMS"][$n]['PREVIEW_PICTURE']['SRC'];
                            } else {
                                $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                            }

                            $tags = explode(",", $arResult["ITEMS"][$n]['TAGS']);

                            $res = CIBlockElement::GetByID($arResult["ITEMS"][$n]['ID']);
                            if ($count_views = $res->GetNext())

                                ?>
                                <div class="position-relative post-thumb"
                                id="<?= $this->GetEditAreaId($arResult["ITEMS"][$n]['ID']); ?>">
                            <div class="thumb-overlay img-hover-slide position-relative"
                                 style="background-image: url(<?= $previevPicture ?>)">
                                <a class="img-link" href="<?= $arResult["ITEMS"][$n]['DETAIL_PAGE_URL'] ?>"></a>
                                <span class="top-left-icon"><img class="rounded" src="<?=CFile::GetPath($arResult["ITEMS"][$n]['PROPERTIES']['ICONS_ATT']['VALUE'])?>"/> </span>
                                <div class="post-content-overlay text-white ml-30 mr-30 pb-30">
                                    <div class="entry-meta meta-0 font-small mb-20">
                                        <?php foreach ($tags as $key => $tag): ?>
                                            <span class="post-cat <?php if ($key == 0) echo 'text-info'; else echo 'text-success'; ?> text-uppercase"><?= $tag ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <h3 class="post-title font-weight-900 mb-20">
                                        <a class="text-white"
                                           href="<?= $arResult["ITEMS"][$n]['DETAIL_PAGE_URL'] ?>"><?= $arResult["ITEMS"][$n]['NAME'] ?></a>
                                    </h3>
                                    <div class="entry-meta meta-1 font-small text-white mt-10 pr-5 pl-5">
                                        <span class="post-on">Добавлена: <?php echo $arResult["ITEMS"][$n]["DISPLAY_ACTIVE_FROM"]?>г.</span>
                                        <span class="hit-count has-dot"><?= $count_views['SHOW_COUNTER'] ?> Просмотров</span>
                                    </div>
                                </div>
                            </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php for ($n = 3; $n <= 6; $n++) { ?>
                <?php
                $this->AddEditAction($arResult["ITEMS"][$n]['ID'], $arResult["ITEMS"][$n]['EDIT_LINK'], CIBlock::GetArrayByID($arResult["ITEMS"][$n]["IBLOCK_ID"], "ELEMENT_EDIT"));
                $this->AddDeleteAction($arResult["ITEMS"][$n]['ID'], $arResult["ITEMS"][$n]['DELETE_LINK'], CIBlock::GetArrayByID($arResult["ITEMS"][$n]["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                if (!empty($arResult["ITEMS"][$n]['PREVIEW_PICTURE'])) {
                    $previevPicture = $arResult["ITEMS"][$n]['PREVIEW_PICTURE']['SRC'];
                } else {
                    $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                }
                $tags = explode(",", $arResult["ITEMS"][$n]['TAGS']);
                $res = CIBlockElement::GetByID($arResult["ITEMS"][$n]['ID']);
                if ($count_views = $res->GetNext())

                    ?>
                    <article class="col-lg-4 col-md-6 mb-30 wow fadeInUp animated" data-wow-delay="0.2s" id="<?= $this->GetEditAreaId($arResult["ITEMS"][$n]['ID']); ?>">
                <div class="post-card-1 border-radius-10 hover-up">
                    <div class="post-thumb thumb-overlay img-hover-slide position-relative"
                         style="background-image: url(<?= $previevPicture ?>)">
                        <a class="img-link" href="<?= $arResult["ITEMS"][$n]['DETAIL_PAGE_URL'] ?>"></a>
                        <span class="top-right-icon "><img class="rounded" src="<?=CFile::GetPath($arResult["ITEMS"][$n]['PROPERTIES']['ICONS_ATT']['VALUE'])?>"/></span>
                    </div>
                    <div class="post-content p-30">
                        <div class="entry-meta meta-0 font-small mb-10">
                            <?php foreach ($tags as $key => $tag):  ?>
                                <span class="post-cat <?php if ($key == 0) echo 'text-info'; else echo 'text-success'; ?>"><?= $tag ?></span>
                            <?php endforeach; ?>

                        </div>
                        <div class="d-flex post-card-content">
                            <h5 class="post-title mb-20 font-weight-900">
                                <a href="<?= $arResult["ITEMS"][$n]['DETAIL_PAGE_URL'] ?>"><?= $arResult["ITEMS"][$n]['NAME'] ?></a>
                            </h5>
                            <div class="entry-meta meta-1 float-left font-x-small text-uppercase">
                                <span class="post-on">Добавлена: <?php echo $arResult["ITEMS"][$n]["DISPLAY_ACTIVE_FROM"]?> </span>
                                <span class="post-by has-dot"><?= $count_views['SHOW_COUNTER'] ?> Просмотров</span>
                            </div>
                        </div>
                    </div>
                </div>
                </article>
            <?php } ?>

        </div>
    </div>
</div>






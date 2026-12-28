<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<? if (count($arResult["ITEMS"]) > 0): ?>
    <div class="post-module-3">
        <div class="loop-list loop-list-style-1">
            <?php foreach ($arResult["ITEMS"] as $arItem): ?>
                <?php
//            unset($arItem['DETAIL_TEXT']);
//            unset($arItem['~DETAIL_TEXT']);
//            unset($arItem['~PREVIEW_TEXT']);
//            unset($arItem['PREVIEW_TEXT']);
//                p($arItem['PREVIEW_PICTURE']);
//                p($arItem['NAME']);
                if (!empty($arItem['PREVIEW_PICTURE'])) {
                    $previevPicture = $arItem['PREVIEW_PICTURE']['SRC'];
                } else {
                    $previevPicture = DEFAULT_TEMPLATE_MAIN_PATH . '/assets/imgs/no_foto.png';
                }

                ?>
                <article class="hover-up-2 transition-normal wow fadeInUp animated">
                    <div class="row mb-40 list-style-2">
                        <div class="col-md-4">
                            <div class="post-thumb position-relative border-radius-5">
                                <div class="img-hover-slide border-radius-5 position-relative"
                                     style="background-image: url(<?= $previevPicture ?>)">
                                    <a class="img-link" href="<?=$arItem['DETAIL_PAGE_URL']?>"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 align-self-center">
                            <div class="post-content">
                                <h5 class="post-title font-weight-900 mb-20">
                                    <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                                </h5>
                                <p><?=$arItem['PREVIEW_TEXT']?></p>
                                <div class="entry-meta meta-1 float-left font-x-small text-uppercase">
                                    <span class="post-on"><?=$arItem['DISPLAY_ACTIVE_FROM']?></span>
                                    <span class="time-reading has-dot">Автор:
                                        <?php   if (!empty($arItem['PROPERTIES']['AUTHOR']['VALUE'])){
                                            echo $arItem['PROPERTIES']['AUTHOR']['VALUE'];
                                        }else{
                                            echo 'неизвестен';
                                        }?>
                                    </span>
                                    <span class="post-by has-dot"><?=$arItem['SHOW_COUNTER']?> просмотров</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <? endforeach; ?>
        </div>
    </div>
    <?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
        <br /><?=$arResult["NAV_STRING"]?>
    <?endif;?>

<? endif ?>


<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $item
 * @var array $actualItem
 * @var array $minOffer
 * @var array $itemIds
 * @var array $price
 * @var array $measureRatio
 * @var bool $haveOffers
 * @var bool $showSubscribe
 * @var array $morePhoto
 * @var bool $showSlider
 * @var bool $itemHasDetailUrl
 * @var string $imgTitle
 * @var string $productTitle
 * @var string $buttonSizeClass
 * @var CatalogSectionComponent $component
 */
?>


    <div class="products">

        <div class="product">
            <div class="product-image">
                <div class="image">

                    <a href="<?=$item['DETAIL_PAGE_URL']?>"><img src="/local/templates/.default/assets/images/blank.gif"
                                    data-echo="<?=$item['PREVIEW_PICTURE']['SRC']?>" alt=""></a>
                </div><!-- /.image -->

<!--                <div class="tag new"><span>new</span></div>-->
            </div><!-- /.product-image -->


            <div class="product-info text-left">
                <div class="name-title">
                    <h3 class="name"><a href="<?=$item['DETAIL_PAGE_URL']?>"><?=$productTitle?></a></h3>
                </div>

                <div class="rating rateit-small"></div>
                <div class="description"></div>

                <div class="product-price">
<!--				<span class="price">-->
<!--					$650.99				</span>-->
<!--                    <span class="price-before-discount">$ 800</span>-->
                </div><!-- /.product-price -->

            </div><!-- /.product-info -->
            <div class="cart clearfix animate-effect">
                <div class="action">
                    <ul class="list-unstyled">
                        <li class="add-cart-button btn-group">
                            <button class="btn btn-primary icon" data-toggle="dropdown"
                                    type="button">
                                <i class="fa fa-share"></i>
                            </button>
                            <button  href="<?=$item['DETAIL_PAGE_URL']?>" class="btn btn-primary" type="button">Подробнее..</button>

                        </li>

                    </ul>
                </div><!-- /.action -->
            </div><!-- /.cart -->
        </div><!-- /.product -->

    </div><!-- /.products -->



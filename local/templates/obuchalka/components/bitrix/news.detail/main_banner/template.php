<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
?>

<section class="shock-section has-overlay">
    <div class="banner">
        <div class="content-wrapper">
            <!-- Intro -->
            <div class="basic-intro max-w-75 text-center">
                <h1 class="title white">
                    <span class="text-1 d-block text-style-2">Дневник</span>
                    <span class="text-2 d-block text-style-4 text-italic"><mark class="animated-underline primary active">web-разработчика</mark>.</span>
                </h1>
                <div class="description text-style-12 gray">
                    <p>Заметки программиста, мысли и полезные ссылки.</p>
                </div>
                <!-- Button -->
                <div class="button-wrapper">
<!--                    <a href="#your-link" class="button shadow rounded primary white-hover button-collision">-->
<!--                        <span class="button-text white black-hover">Lorem ipsum</span>-->
<!--                        <i class="fa-solid fa-arrow-right button-icon white black-hover"></i>-->
<!--                    </a>-->
<!--                    <a href="#your-link" class="button outline rounded primary-50 white-hover">-->
<!--                        <span class="button-text white black-hover">Lorem ipsum</span>-->
<!--                    </a>-->
                </div>
            </div>
        </div>
        <!-- Image -->
        <div class="image-wrapper">
            <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" class="image vh-100 fit-cover" alt="">
        </div>
        <!-- Overlay -->
        <div class="overlay black-75"></div>
    </div>
</section>
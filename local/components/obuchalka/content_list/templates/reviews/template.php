<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="reviews-slider" data-reviews-slider>
    <div class="reviews-slider__track" data-reviews-track>
        <?php foreach ($arResult["ITEMS"] as $arItem): ?>
            <?php
            $position = (string)($arItem["PROPERTIES"]["POSITION"]["VALUE"] ?? '');
            $rating = (int)($arItem["PROPERTIES"]["RATING"]["VALUE"] ?? 5);
            $rating = max(1, min(5, $rating));
            $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
            $initial = mb_strtoupper(mb_substr((string)$arItem["NAME"], 0, 1, 'UTF-8'), 'UTF-8');
            ?>
            <div class="reviews-card">
                <div class="reviews-card__rating"><?= $stars ?></div>
                <p class="reviews-card__text"><?= nl2br(htmlspecialcharsbx((string)$arItem["PREVIEW_TEXT"])) ?></p>
                <div class="reviews-card__author">
                    <div class="reviews-card__avatar"><?= htmlspecialcharsbx($initial) ?></div>
                    <div>
                        <div class="reviews-card__name"><?= htmlspecialcharsbx($arItem["NAME"]) ?></div>
                        <?php if ($position !== ''): ?><div class="reviews-card__pos"><?= htmlspecialcharsbx($position) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="reviews-slider__nav">
        <button class="reviews-slider__btn" type="button" data-reviews-prev aria-label="Назад">←</button>
        <button class="reviews-slider__btn" type="button" data-reviews-next aria-label="Вперёд">→</button>
    </div>
</div>
<script>
(function () {
    var slider = document.querySelector('[data-reviews-slider]');
    if (!slider) return;
    var track = slider.querySelector('[data-reviews-track]');
    var prev = slider.querySelector('[data-reviews-prev]');
    var next = slider.querySelector('[data-reviews-next]');
    if (!track) return;
    function step() {
        var card = track.querySelector('.reviews-card');
        return card ? card.offsetWidth + 20 : 340;
    }
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
})();
</script>

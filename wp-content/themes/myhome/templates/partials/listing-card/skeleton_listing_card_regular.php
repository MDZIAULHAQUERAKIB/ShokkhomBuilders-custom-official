<div
        class="myhome-skeleton-listing-card"
        v-for="n in 6"
>
    <div class="myhome-skeleton-listing-card__gallery">
        <img
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                alt="skeleton"
        >
    </div>

    <div class="myhome-skeleton-listing-card__content">
        <div class="myhome-skeleton-listing-card__line myhome-skeleton-listing-card__line--no-margin myhome-skeleton-listing-card__line--first"></div>

        <div class="myhome-skeleton-listing-card__line myhome-skeleton-listing-card__line--second"></div>

        <div class="myhome-skeleton-listing-card__line myhome-skeleton-listing-card__line--third"></div>
    </div>

    <?php if (tdf_settings()->showUserOnCard() || tdf_settings()->isCompareModelsEnabled()): ?>
        <div class="myhome-skeleton-listing-card__bottom">
            <div class="myhome-skeleton-listing-card__bottom-right">
                <div class="myhome-skeleton-listing-card__circle myhome-skeleton-listing-card__circle--margin-right"></div>
            </div>
        </div>
    <?php endif; ?>
</div>

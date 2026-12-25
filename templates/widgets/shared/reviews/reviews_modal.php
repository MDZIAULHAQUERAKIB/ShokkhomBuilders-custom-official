<?php
/* @var \Tangibledesign\MyHome\Widgets\Listing\ListingReviewsWidget $mhCurrentWidget */
global $mhCurrentWidget;
$mhReviewSubject = $mhCurrentWidget->getReviewSubject();
?>
<mh-reviews
        class="myhome-reviews__button-wrapper"
        request-url="<?php echo esc_url(tdf_action_url('myhome/reviews/load')); ?>"
        v-bind:model-id="<?php echo esc_attr($mhReviewSubject->getId()); ?>"
        review-type="<?php echo esc_attr($mhCurrentWidget->getReviewType()); ?>"
        v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getReviewsLimit()); ?>"
        td-nonce="<?php echo esc_attr(wp_create_nonce('myhome/reviews/load')); ?>"
        reviews-container-wrapper-selector=".myhome-reviews-modal__list-wrapper"
        reviews-container-class="myhome-reviews-modal__list"
        v-bind:initial-total-pages="<?php echo esc_attr(ceil($mhReviewSubject->getReviewNumber() / $mhCurrentWidget->getReviewsLimit())); ?>"
>
    <div slot-scope="reviewsProps" class="myhome-reviews__button-wrapper">
        <button
                class="myhome-reviews__button myhome-button-primary-1-selector"
                v-on:click.prevent.stop="reviewsProps.onShowAllReviews"
                type="button"
        >
            <?php echo esc_html(tdf_string('show_all_reviews')); ?>
            <span><?php echo esc_html($mhReviewSubject->getReviewNumber()); ?></span>
        </button>

        <template>
            <portal v-if="reviewsProps.showModal" to="footer">
                <div class="myhome-reviews-modal">
                    <div
                            class="myhome-reviews-modal__background"
                            v-on:click="reviewsProps.onCloseModal"
                    ></div>

                    <div class="myhome-reviews-modal__content">
                        <div class="myhome-reviews-modal__inner">
                            <div class="myhome-reviews-modal__main">
                                <div class="myhome-reviews-modal__head">
                                    <div class="myhome-reviews-modal__label">
                                        <?php echo esc_html(tdf_string('reviews')); ?>

                                        <span><?php echo esc_html($mhReviewSubject->getReviewNumber()); ?></span>
                                    </div>

                                    <?php $mhRating = $mhReviewSubject->getRating(); ?>

                                    <div class="myhome-reviews-modal__right">
                                        <?php get_template_part('templates/widgets/shared/rating', args: [
                                            'size' => 'medium',
                                            'style' => 'light',
                                        ]); ?>

                                        <button
                                                type="button"
                                                class="myhome-reviews-modal__close myhome-modal-close myhome-modal-close--on-light"
                                                aria-label="<?php echo esc_attr(tdf_string('close')); ?>"
                                                v-on:click="reviewsProps.onCloseModal"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                                <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="myhome-reviews-modal__filters">
                                    <div class="myhome-reviews-modal__filter">
                                        <div class="myhome-reviews-modal__filter-label">
                                            <?php echo esc_html(tdf_string('sort_by')); ?>
                                        </div>

                                        <div class="myhome-reviews-modal__filter-select-wrapper">
                                            <mh-select
                                                    class="myhome-select myhome-select--small myhome-select--width-auto"
                                                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getReviewsSortByOptions())); ?>"
                                                    v-on:input="reviewsProps.setSortBy"
                                                    v-bind:is-selected="reviewsProps.isSortBy"
                                                    active-text-class="myhome-select__option--highlight-text"
                                                    highlight-option-class="myhome-select__option--highlight"
                                                    order-type="none"
                                            >
                                                <div
                                                        slot-scope="select"
                                                        v-on:focusin="select.focusIn"
                                                        v-on:focusout="select.focusOut"
                                                        v-on:keyup.esc="select.onClose"
                                                        v-on:keyup.up="select.decreaseOptionIndex"
                                                        v-on:keyup.down="select.increaseOptionIndex"
                                                        v-on:keyup.enter="select.setOptionByIndex"
                                                        tabindex="0"
                                                        v-on:click="select.onOpen"
                                                        class="myhome-select myhome-select--small myhome-select--width-auto"
                                                        v-bind:class="{
                                                            'myhome-select--open': select.open
                                                        }"
                                                >
                                                    <div
                                                            class="myhome-select__placeholder"
                                                            v-html="select.getOptionById(reviewsProps.sortBy).name"
                                                    ></div>

                                                    <div class="myhome-select__arrow">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                             viewBox="0 0 7 5" fill="none">
                                                            <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                                  fill="#2A3946"/>
                                                        </svg>
                                                    </div>

                                                    <template>
                                                        <div
                                                                v-if="select.open"
                                                                class="myhome-select__dropdown myhome-select__dropdown--auto-width"
                                                        >
                                                            <div
                                                                    v-for="(option, index) in select.options"
                                                                    v-bind:key="option.id"
                                                                    v-on:click="select.setOption(option)"
                                                                    class="myhome-select__option"
                                                                    v-bind:class="{
                                                                        'myhome-select__option--active': option.selected,
                                                                        'myhome-select__option--highlight': index === select.optionIndex,
                                                                        'myhome-select__option--disabled': option.disabled && !option.selected,
                                                                    }"
                                                            >
                                                                <div
                                                                        class="myhome-select__value"
                                                                        v-html="option.label"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </mh-select>
                                        </div>
                                    </div>

                                    <div class="myhome-reviews-modal__filter">
                                        <div class="myhome-reviews-modal__filter-label">
                                            <?php echo esc_html(tdf_string('filter_by_rating')); ?>
                                        </div>

                                        <div class="myhome-reviews-modal__filter-select-wrapper">
                                            <mh-select
                                                    class="myhome-select myhome-select--small myhome-select--width-auto"
                                                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getFilterRatingOptions($mhReviewSubject))); ?>"
                                                    v-on:input="reviewsProps.setFilterRating"
                                                    v-bind:is-selected="reviewsProps.isFilterRating"
                                                    active-text-class="myhome-select__option--highlight-text"
                                                    highlight-option-class="myhome-select__option--highlight"
                                                    order-type="none"
                                            >
                                                <div
                                                        slot-scope="select"
                                                        v-on:focusin="select.focusIn"
                                                        v-on:focusout="select.focusOut"
                                                        v-on:keyup.esc="select.onClose"
                                                        v-on:keyup.up="select.decreaseOptionIndex"
                                                        v-on:keyup.down="select.increaseOptionIndex"
                                                        v-on:keyup.enter="select.setOptionByIndex"
                                                        tabindex="0"
                                                        v-on:click="select.onOpen"
                                                        class="myhome-select myhome-select--small myhome-select--width-auto"
                                                        v-bind:class="{
                                                            'myhome-select--open': select.open
                                                        }"
                                                >
                                                    <div
                                                            class="myhome-select__placeholder"
                                                            v-html="select.getOptionById(reviewsProps.filterRating).name"
                                                    ></div>

                                                    <div class="myhome-select__arrow">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                             viewBox="0 0 7 5" fill="none">
                                                            <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                                  fill="#2A3946"/>
                                                        </svg>
                                                    </div>

                                                    <template>
                                                        <div
                                                                v-if="select.open"
                                                                class="myhome-select__dropdown myhome-select__dropdown--auto-width"
                                                        >
                                                            <div
                                                                    v-for="(option, index) in select.options"
                                                                    v-bind:key="option.id"
                                                                    v-on:click="select.setOption(option)"
                                                                    class="myhome-select__option"
                                                                    v-bind:class="{
                                                                        'myhome-select__option--active': option.selected,
                                                                        'myhome-select__option--highlight': index === select.optionIndex,
                                                                        'myhome-select__option--disabled': option.disabled && !option.selected,
                                                                    }"
                                                            >
                                                                <div
                                                                        class="myhome-select__value"
                                                                        v-html="option.label"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </mh-select>
                                        </div>
                                    </div>
                                </div>

                                <div class="myhome-reviews-modal__inner-container">
                                    <div class="myhome-reviews-modal__list-wrapper">
                                        <div class="myhome-reviews-modal__list"></div>
                                    </div>

                                    <template>
                                        <div
                                                class="myhome-reviews-modal__load-more-button-wrapper"
                                                v-if="reviewsProps.totalPages > reviewsProps.currentPage"
                                        >
                                            <button
                                                    class="myhome-reviews-modal__load-more-button myhome-button-primary-1-selector"
                                                    v-on:click="reviewsProps.onLoadMoreReviews"
                                                    type="button"
                                            >
                                                <?php echo esc_html(tdf_string('load_more')); ?>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </portal>
        </template>
    </div>
</mh-reviews>
